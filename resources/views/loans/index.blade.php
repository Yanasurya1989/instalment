@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>Daftar Pinjaman</h3>
        <a href="{{ route('loans.create') }}" class="btn btn-success mb-3">+ Tambah Pinjaman</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Total Pinjaman</th>
                    <th>Sisa Pinjaman</th>
                    <th>Tenor (bulan)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loans as $loan)
                    <tr>
                        <td>{{ $loan->borrower_name }}</td>
                        <td>Rp {{ number_format($loan->total_loan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($loan->remaining_loan, 0, ',', '.') }}</td>
                        <td>{{ $loan->tenor_months }}</td>
                        <td>
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning btn-sm">Edit</a>
                            <a href="{{ route('installments.create', $loan->id) }}" class="btn btn-success btn-sm">Bayar
                                Cicilan</a>
                            <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus pinjaman ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
