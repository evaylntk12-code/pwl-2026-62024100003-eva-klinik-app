<?php

namespace Database\Seeders;

use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class QueueSeeder extends Seeder
{
    public function run(): void
    {
        $nomorPerTanggal = [];

        Registration::orderBy('registration_date')
            ->orderBy('id')
            ->get()
            ->each(function ($registration) use (&$nomorPerTanggal) {
                $tanggal = Carbon::parse($registration->registration_date)->toDateString();

                // Nomor antrean urut per tanggal, mulai dari 1
                $nomorPerTanggal[$tanggal] = ($nomorPerTanggal[$tanggal] ?? 0) + 1;

                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_date'      => $tanggal,
                    'queue_number'    => $nomorPerTanggal[$tanggal],
                    'status'          => $registration->status,
                ]);
            });
    }
}