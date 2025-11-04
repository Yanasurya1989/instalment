@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Tambah Cicilan untuk: {{ $loan->borrower_name }}</h3>

        <p><strong>Total Pinjaman:</strong> Rp {{ number_format($loan->total_loan, 0, ',', '.') }}</p>
        <p><strong>Sisa Pinjaman:</strong> Rp {{ number_format($loan->remaining_loan, 0, ',', '.') }}</p>

        <hr>

        <form action="{{ route('installments.store', $loan->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Jumlah Cicilan</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Pembayaran</label>
                <input type="date" name="payment_date" class="form-control" required>
            </div>
            <button class="btn btn-success">Simpan Pembayaran</button>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
