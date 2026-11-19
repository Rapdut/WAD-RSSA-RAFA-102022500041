<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    // Menampilkan daftar rekening/bank
    public function index()
    {
        $bankAccounts = BankAccount::all();
        return view('bank.index', compact('bankAccounts'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('bank.create');
    }

    // Menyimpan data baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        BankAccount::create($request->all());

        return redirect()->route('bank.index')->with('success', 'Data rekening berhasil ditambahkan.');
    }

    // Menampilkan form edit data
    public function edit(BankAccount $bank)
    {
        return view('bank.edit', compact('bank'));
    }

    // Mengupdate data di database
    public function update(Request $request, BankAccount $bank)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $bank->update($request->all());

        return redirect()->route('bank.index')->with('success', 'Data rekening berhasil diupdate.');
    }

    // Menghapus data
    public function destroy(BankAccount $bank)
    {
        $bank->delete();
        return redirect()->route('bank.index')->with('success', 'Data rekening berhasil dihapus.');
    }
}