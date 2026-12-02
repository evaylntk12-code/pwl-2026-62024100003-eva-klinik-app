<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // Daftar pendaftaran beserta pasien, dokter, nomor antrean, dan status
    public function index()
    {
        // with(): eager loading supaya tidak terjadi N+1 query
        $registrations = Registration::with(['patient', 'doctor', 'queue'])
            ->orderByDesc('registration_date')
            ->orderByDesc('id')
            ->get();

        return view('pendaftaran.index', compact('registrations'));
    }

    // Form pendaftaran
    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        // Hanya dokter aktif yang boleh dipilih
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();

        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    // Simpan pendaftaran + antrean dalam satu transaction
    public function store(Request $request)
    {
        // 1) VALIDATION: bentuk dan kewajaran input
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id'  => ['required', 'exists:doctors,id'],
            'complaint'  => ['nullable', 'string', 'max:500'],
        ], [
            'required' => ':attribute wajib diisi.',
            'exists'   => ':attribute tidak ditemukan.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute maksimal :max karakter.',
        ], [
            'patient_id' => 'Pasien',
            'doctor_id'  => 'Dokter',
            'complaint'  => 'Keluhan',
        ]);

        // 2) BUSINESS RULE: dokter harus aktif
        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if (! $doctor->is_active) {
            return back()
                ->withErrors(['doctor_id' => 'Dokter sedang tidak aktif.'])
                ->withInput();
        }

        // 3) BUSINESS RULE: pasien tidak boleh punya pendaftaran yang masih berjalan hari ini
        $masihAktif = Registration::where('patient_id', $validated['patient_id'])
            ->whereDate('registration_date', today())
            ->whereIn('status', ['waiting', 'in_progress'])
            ->exists();

        if ($masihAktif) {
            return back()
                ->withErrors(['patient_id' => 'Pasien ini masih memiliki pendaftaran yang belum selesai hari ini.'])
                ->withInput();
        }

        // 4) TRANSACTION: Registration dan Queue berhasil bersama atau batal bersama
        try {
            DB::transaction(function () use ($validated) {

                $registration = Registration::create([
                    'patient_id'        => $validated['patient_id'],
                    'doctor_id'         => $validated['doctor_id'],
                    'registration_date' => today()->toDateString(),
                    'complaint'         => $validated['complaint'] ?? null,
                    'status'            => 'waiting',
                ]);

                // >>> SIMULASI KEGAGALAN (Praktik Terbimbing 4): aktifkan baris di bawah
                // >>> saat pengujian, lalu HAPUS lagi setelahnya.
                // throw new \Exception('Simulasi kegagalan pembuatan antrean');

                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_date'      => today()->toDateString(),
                    'queue_number'    => $this->nextQueueNumber(),
                    'status'          => 'waiting',
                ]);
            });

            return redirect()
                ->route('pendaftaran.index')
                ->with('success', 'Pendaftaran berhasil dibuat.');

        } catch (\Throwable $e) {
            // Detail teknis dicatat di log, pengguna cukup melihat pesan wajar
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses. Silakan coba lagi.')
                ->withInput();
        }
    }

    // Aksi: waiting -> in_progress
    public function mulai(Registration $registration)
    {
        // Validasi transisi status di SERVER
        if ($registration->status !== 'waiting') {
            abort(422, 'Pendaftaran tidak dapat mulai diperiksa.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);
            $registration->queue?->update(['status' => 'in_progress']);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan dimulai.');
    }

    // Aksi: in_progress -> completed
    public function selesai(Registration $registration)
    {
        if ($registration->status !== 'in_progress') {
            abort(422, 'Pendaftaran tidak dapat diselesaikan.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'completed']);
            $registration->queue?->update(['status' => 'completed']);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan selesai.');
    }

    // Nomor antrean ditentukan aplikasi: nomor terbesar hari ini + 1
    private function nextQueueNumber(): int
    {
        $last = Queue::where('queue_date', today()->toDateString())->max('queue_number');

        return ($last ?? 0) + 1;
    }
}