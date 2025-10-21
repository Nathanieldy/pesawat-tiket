@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-4">
                <h2 class="fw-bold">🛫 Booking Tiket</h2>
                <p class="text-muted">Maskapai: <strong>{{ $flight->airline }}</strong></p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('book.store', $flight->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Penumpang</label>
                            <input type="text" name="passenger_name" class="form-control" placeholder="Contoh: Nathan Pratama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Penumpang</label>
                            <input type="email" name="passenger_email" class="form-control" placeholder="Contoh: nathan@email.com" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kota Asal</label>
                                <input type="text" class="form-control" value="{{ $flight->departure_city }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kota Tujuan</label>
                                <input type="text" class="form-control" value="{{ $flight->arrival_city }}" disabled>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga Tiket</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control" value="{{ number_format($flight->price, 0, ',', '.') }}" disabled>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            ✅ Konfirmasi Booking
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('flights.index') }}" class="text-decoration-none text-muted">
                    ← Kembali ke daftar penerbangan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection