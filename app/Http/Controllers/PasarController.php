<?php

namespace App\Http\Controllers;

use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PasarController extends Controller
{
    public function index()
    {
        $pasar = Pasar::orderBy('created_at', 'desc')->get();
        return view('pasar.index', compact('pasar'));
    }

    public function post(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama'              => 'required|string|max:255',
                'gambar'            => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'alamat'            => 'required|string',
                'jenis_pasar'       => 'required|string|max:255',
                'No_pasar'          => 'required|string|max:255',
                'nama_produk'       => 'required|string|max:255',
                'luas'              => 'required|string|max:255',
                'tgl_data'          => 'required|date',
            ]);

            if ($request->hasFile('gambar')) {
                $validated['gambar'] = $request->file('gambar')->store('pasar', 'public');
            }

            Pasar::create($validated);
            
            return redirect()->back()->with('success', 'Data pasar berhasil ditambahkan');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menambahkan data pasar. Silakan coba lagi.', $th);
        }
    }

    public function put(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nama'         => 'required|string|max:255',
                'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'alamat'       => 'required|string',
                'jenis_pasar'  => 'required|string|max:255',
                'No_pasar'     => 'required|string|max:255',
                'nama_produk'  => 'required|string|max:255',
                'luas'         => 'required|string|max:255',
                'tgl_data'     => 'required|date',
            ]);

            $pasar = Pasar::findOrFail($id);

            if ($request->hasFile('gambar')) {
                // Hapus gambar lama jika ada
                if ($pasar->gambar && Storage::disk('public')->exists($pasar->gambar)) {
                    Storage::disk('public')->delete($pasar->gambar);
                }

                $validated['gambar'] = $request->file('gambar')->store('pasar', 'public');
            }

            $pasar->update($validated);

            return redirect()->back()->with('success', 'Data pasar berhasil diperbarui');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data pasar. Silakan coba lagi.');
        }
    }

    public function delete($id)
    {
        try {
            $pasar = Pasar::findOrFail($id);
            
            // Hapus gambar jika ada
            if ($pasar->gambar && Storage::disk('public')->exists($pasar->gambar)) {
                Storage::disk('public')->delete($pasar->gambar);
            }
            
            $pasar->delete();

            return redirect()->back()->with('success', 'Data pasar berhasil dihapus');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data pasar. Silakan coba lagi.');
        }
    }
}