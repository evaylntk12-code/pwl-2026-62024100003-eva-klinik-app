@extends('layouts.app')

@section('title', 'Pendaftaran')

@section('content')

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@php
    $badge = [
        'waiting'     => 'warning',
        'in_progress' => 'info',
        'completed'   => 'success',
        'cancelled'   => 'secondary',
    ];
    $label = [
        'waiting'     => 'Menunggu',
        'in_progress' => 'Sedang Diperiksa',
        'completed'   => 'Selesai',
        'cancelled'   => 'Dibatalkan',
    ];
@endphp

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Pendaftaran</h3>

        @if (Auth::user()->hasRole('admin', 'registration'))
            <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary btn-sm">
                + Daftarkan Pasien
            </a>
        @endif
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>No. Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($registration->registration_date)->format('d-m-Y') }}</td>
                        <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                        <td>{{ $registration->patient?->name ?? '-' }}</td>
                        <td>{{ $registration->doctor?->name ?? '-' }}</td>
                        <td>{{ $registration->complaint ?: '-' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $badge[$registration->status] ?? 'secondary' }}">
                                {{ $label[$registration->status] ?? $registration->status }}
                            </span>
                        </td>
                        <td>
                            @if (Auth::user()->hasRole('admin', 'doctor'))

                                @if ($registration->status === 'waiting')
                                    <form method="POST"
                                          action="{{ route('pendaftaran.mulai', $registration) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-info">
                                            Mulai Pemeriksaan
                                        </button>
                                    </form>
                                @endif

                                @if ($registration->status === 'in_progress')
                                    <form method="POST"
                                          action="{{ route('pendaftaran.selesai', $registration) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            Selesaikan
                                        </button>
                                    </form>
                                @endif

                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection