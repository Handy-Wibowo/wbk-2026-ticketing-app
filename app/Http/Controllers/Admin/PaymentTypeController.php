<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = TipePembayaran::all();
        return view('admin.payment-type.index', compact('paymentTypes'));
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama',
        ], [
            'nama.required' => 'Nama tipe pembayaran wajib diisi.',
            'nama.unique' => 'Nama tipe pembayaran sudah terdaftar.',
        ]);

        TipePembayaran::create([
            'nama' => $payload['nama'],
        ]);

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $paymentType = TipePembayaran::findOrFail($id);

        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama,' . $paymentType->id,
        ], [
            'nama.required' => 'Nama tipe pembayaran wajib diisi.',
            'nama.unique' => 'Nama tipe pembayaran sudah terdaftar.',
        ]);

        $paymentType->nama = $payload['nama'];
        $paymentType->save();

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $paymentType = TipePembayaran::findOrFail($id);

        if ($paymentType->orders()->exists()) {
            return redirect()->route('admin.payment-types.index')
                ->with('error', 'Tipe pembayaran masih digunakan oleh transaksi dan tidak dapat dihapus.');
        }

        $paymentType->delete();

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
