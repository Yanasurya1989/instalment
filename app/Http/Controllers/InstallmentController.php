<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Loan;
use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    public function store(Request $request, $loan_id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
        ]);

        $loan = Loan::findOrFail($loan_id);

        // Hitung sisa pinjaman baru
        $newRemaining = $loan->remaining_loan - $request->amount;
        if ($newRemaining < 0) {
            $newRemaining = 0; // hindari nilai negatif
        }

        // Simpan cicilan baru
        Installment::create([
            'loan_id' => $loan_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
        ]);

        // Update sisa pinjaman
        $loan->update(['remaining_loan' => $newRemaining]);

        return back()->with('success', 'Cicilan berhasil ditambahkan dan sisa pinjaman diperbarui.');
    }

    public function create($loan_id)
    {
        $loan = Loan::findOrFail($loan_id);
        return view('installments.create', compact('loan'));
    }

    public function edit(Installment $installment)
    {
        $loan = $installment->loan;
        return view('installments.edit', compact('installment', 'loan'));
    }

    public function update(Request $request, Installment $installment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
        ]);

        $loan = $installment->loan;

        // Kembalikan dulu jumlah lama ke sisa pinjaman
        $loan->remaining_loan += $installment->amount;

        // Hitung ulang berdasarkan jumlah baru
        $newRemaining = $loan->remaining_loan - $request->amount;
        if ($newRemaining < 0) {
            $newRemaining = 0;
        }

        // Update cicilan
        $installment->update([
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
        ]);

        // Simpan perubahan pinjaman
        $loan->update(['remaining_loan' => $newRemaining]);

        return redirect()->route('loans.show', $loan->id)->with('success', 'Cicilan berhasil diperbarui dan sisa pinjaman disesuaikan.');
    }

    public function destroy(Installment $installment)
    {
        $loan = $installment->loan;

        // Kembalikan jumlah cicilan yang dihapus ke sisa pinjaman
        $loan->remaining_loan += $installment->amount;
        if ($loan->remaining_loan > $loan->total_loan) {
            $loan->remaining_loan = $loan->total_loan; // jaga batas atas
        }
        $loan->save();

        // Hapus data cicilan
        $installment->delete();

        return redirect()->route('loans.show', $loan->id)->with('success', 'Cicilan berhasil dihapus dan sisa pinjaman diperbarui.');
    }
}
