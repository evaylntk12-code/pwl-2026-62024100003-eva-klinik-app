@extends('layouts.app')

@section('title', 'Daftarkan Pasien')

@section('content')

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header"><h3 class="card-title">Form Pendaftaran Pasien</h3></div>

    <form method="POST" action="{{ route('pendaftaran.store') }}">
        @csrf

        <div class="card-body">

            <div class="mb-3">
                <label for="patient_id" class="form-label">Pasien</label>
                <select id="patient_id" name="patient_id"
                        class="form-select @error('patient_id') is-invalid @enderror">
                    <option value="">-- Pilih Pasien --</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                            {{ $patient->medical_record_number }} - {{ $patient->name }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="doctor_id" class="form-label">Dokter (hanya yang aktif)</label>
                <select id="doctor_id" name="doctor_id"
                        class="form-select @error('doctor_id') is-invalid @enderror">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                            {{ $doctor->name }} - {{ $doctor->specialization }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="complaint" class="form-label">Keluhan</label>
                <textarea id="complaint" name="complaint" rows="3"
                          class="form-control @error('complaint') is-invalid @enderror">{{ old('complaint') }}</textarea>
                @error('complaint')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info mb-0">
                Nomor antrean dibuat otomatis oleh sistem, tidak perlu diisi.
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Daftarkan</button>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection