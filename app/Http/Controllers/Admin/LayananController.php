<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::orderBy('urutan')->get();
        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.form', ['layanan' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'icon'   => 'nullable|string|max:10',
            'nama'   => 'required|string|max:255',
            'desc'   => 'nullable|string',
            'harga'  => 'nullable|string|max:100',
            'urutan' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $data['status'] = $request->has('status');
        $data['urutan'] = $data['urutan'] ?? (Layanan::max('urutan') + 1);

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')
                         ->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'icon'   => 'nullable|string|max:10',
            'nama'   => 'required|string|max:255',
            'desc'   => 'nullable|string',
            'harga'  => 'nullable|string|max:100',
            'urutan' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $data['status'] = $request->has('status');

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')
                         ->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.layanan.index')
                         ->with('success', 'Layanan berhasil dihapus!');
    }
}
