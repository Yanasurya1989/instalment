<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::all();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name' => 'required|string|max:255',
            'total_loan' => 'required|numeric|min:1',
            'tenor_months' => 'required|integer|min:1',
        ]);

        Loan::create([
            'borrower_name' => $request->borrower_name,
            'total_loan' => $request->total_loan,
            'tenor_months' => $request->tenor_months,
            'remaining_loan' => $request->total_loan,
        ]);

        return redirect()->route('loans.index')->with('success', 'Pinjaman berhasil ditambahkan');
    }

    public function edit(Loan $loan)
    {
        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'borrower_name' => 'required|string|max:255',
            'tenor_months' => 'required|integer|min:1',
        ]);

        $loan->update($request->only('borrower_name', 'tenor_months'));
        return redirect()->route('loans.index')->with('success', 'Data pinjaman berhasil diperbarui');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Pinjaman berhasil dihapus');
    }

    public function show(Loan $loan)
    {
        $installments = $loan->installments()->latest()->get();
        return view('loans.show', compact('loan', 'installments'));
    }
}
