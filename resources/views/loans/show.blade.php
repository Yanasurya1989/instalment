@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Poppins', sans-serif;
        }

        .bri-topbar {
            background: linear-gradient(90deg, #003399 0%, #002366 100%);
            color: white;
            padding: 15px 0;
            border-bottom: 5px solid #F58220;
            margin-bottom: 40px;
        }

        .bri-topbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bri-topbar img {
            height: 48px;
        }

        .card-bri {
            background-color: #fff;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }

        .bri-header h3 {
            color: #003399;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .table thead {
            background-color: #003399;
            color: white;
        }

        .btn-bri-warning {
            background-color: #F58220;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
        }

        .btn-bri-danger {
            background-color: #d9534f;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
        }

        .btn-bri-warning:hover {
            background-color: #d96c14;
        }

        .btn-bri-danger:hover {
            background-color: #b52b27;
        }

        .alert-success {
            background-color: #e8f5e9;
            border-left: 4px solid #28a745;
            color: #155724;
        }

        .loan-summary-table th {
            width: 160px;
            color: #003399;
            font-weight: 600;
        }

        .loan-summary-table td {
            color: #333;
        }
    </style>

    {{-- ====== HEADER BRI ====== --}}
    <div class="bri-topbar">
        <div class="container">
            <div class="d-flex align-items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5b/Logo_Bank_Rakyat_Indonesia.svg/2046px-Logo_Bank_Rakyat_Indonesia.svg.png"
                    alt="BRI Logo">
                <h4>BRI Finance Center</h4>
            </div>
            <div>
                <small>Solusi Pinjaman Aman & Terpercaya</small>
            </div>
        </div>
    </div>

    {{-- ====== DETAIL PINJAMAN ====== --}}
    <div class="container">
        <div class="card-bri">
            <div class="bri-header">
                <h3>Detail Pinjaman</h3>
            </div>

            @php
                $cicilanKe = $installments->count(); // total cicilan sudah dibayar
            @endphp

            <table class="table table-borderless loan-summary-table mb-4">
                <tr>
                    <th>Nasabah</th>
                    <td>{{ $loan->borrower_name }}</td>
                </tr>
                <tr>
                    <th>Plafon</th>
                    <td>Rp {{ number_format($loan->plafon, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Cicilan</th>
                    <td>Rp {{ number_format($loan->total_loan / $loan->tenor_months, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Tenor</th>
                    <td>{{ $loan->tenor_months }} bulan</td>
                </tr>
                <tr>
                    <th>Total Pinjaman</th>
                    <td>Rp {{ number_format($loan->total_loan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Cicilan ke</th>
                    <td>{{ $installments->count() }}</td>
                </tr>
                <tr>
                    <th>Sisa Pinjaman</th>
                    <td>Rp {{ number_format($loan->remaining_loan, 0, ',', '.') }}</td>
                </tr>
            </table>


            <hr>

            <h5 class="mb-3 text-primary">Riwayat Cicilan</h5>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        {{-- <th class="text-center">Aksi</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse($installments as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->payment_date)->format('d M Y') }}</td>
                            <td>Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                            {{-- <td class="text-center">
                                <a href="{{ route('installments.edit', $item->id) }}" class="btn btn-bri-warning btn-sm">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('installments.destroy', $item->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-bri-danger btn-sm"
                                        onclick="return confirm('Hapus cicilan ini?')">🗑 Hapus</button>
                                </form>
                            </td> --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada cicilan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
