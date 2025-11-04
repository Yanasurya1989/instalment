@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Edit Cicilan</h3>

        <p><strong>Peminjam:</strong> {{ $loan->borrower_name }}</p>
        <p><strong>Sisa Pinjaman Saat Ini:</strong> Rp {{ number_format($loan->remaining_loan, 0, ',', '.') }}</p>

        <hr>

        <form action="{{ route('installments.update', $installment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Jumlah Cicilan</label>
                <input type="number" name="amount" value="{{ $installment->amount }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Pembayaran</label>
                <input type="date" name="payment_date" value="{{ $installment->payment_date }}" class="form-control"
                    required>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('loans.show', $loan->id) }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
