@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-center">✈️ Daftar Penerbangan</h2>

    {{-- Filter Kota Asal & Tujuan --}}
    <form method="GET" action="{{ url('/flights') }}" class="row mb-4">
        <div class="col-md-5">
            <select name="from" class="form-select">
                <option value="">Pilih Kota Asal</option>
                @foreach ($departureCities as $city)
                    <option value="{{ $city }}" {{ request('from') == $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <select name="to" class="form-select">
                <option value="">Pilih Kota Tujuan</option>
                @foreach ($arrivalCities as $city)
                    <option value="{{ $city }}" {{ request('to') == $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
        </div>
    </form>

    {{-- Daftar Penerbangan --}}
    <div class="row">
        @forelse ($flights as $flight)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $flight->airline }}</h5>
                    <p class="card-text">
                        <strong>{{ $flight->departure_city }}</strong> → <strong>{{ $flight->arrival_city }}</strong><br>
                        Berangkat: {{ \Carbon\Carbon::parse($flight->departure_time)->format('d M Y H:i') }}<br>
                        Tiba: {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d M Y H:i') }}<br>
                        <span class="badge bg-success mt-2">Rp{{ number_format($flight->price, 0, ',', '.') }}</span>
                    </p>
                    <a href="{{ route('book.create', $flight->id) }}" class="btn btn-primary w-100">Pesan Tiket</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                Belum ada jadwal penerbangan tersedia.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection