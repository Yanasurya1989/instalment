@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Tambah Pinjaman Baru</h3>

        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Peminjam</label>
                <input type="text" name="borrower_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Total Pinjaman</label>
                <input type="number" name="total_loan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tenor (bulan)</label>
                <input type="number" name="tenor_months" class="form-control" required>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
