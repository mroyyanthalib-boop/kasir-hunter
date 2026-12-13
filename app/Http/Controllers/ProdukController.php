<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::orderBy('nama_produk');

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('kode_produk', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        $produks = $query->get();

        return view('produks.index', compact('produks'));
    }

    public function create()
    {
        return view('produks.create');
    }

    public function store(Request $request)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $validated = $request->validate([
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produks,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori'    => ['nullable', 'string', 'max:100'],
            'satuan'      => ['nullable', 'string', 'max:50'],
            'harga_modal' => ['nullable', 'integer', 'min:0'],
            'harga_jual'  => ['required', 'integer', 'min:0'],
            'stok'        => ['integer', 'min:0'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $fotoFilename = null;
        if ($request->hasFile('foto')) {
            $dir = public_path('images/produk');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fotoFilename = Str::slug($validated['nama_produk']) . '-' . time() . '.' . $ext;
            $file->move($dir, $fotoFilename);
        }

        $isOwner = auth()->user()?->role === 'owner';

        Produk::create([
            'kode_produk' => $validated['kode_produk'],
            'nama_produk' => $validated['nama_produk'],
            'kategori'    => $validated['kategori'] ?? null,
            'satuan'      => $validated['satuan'] ?? 'pcs',
            'harga_modal' => $isOwner ? (int) ($validated['harga_modal'] ?? 0) : 0,
            'harga_jual'  => (int) $validated['harga_jual'],
            'stok'        => (int) $validated['stok'],
            'foto'        => $fotoFilename,
        ]);

        return redirect()->route('produks.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return view('produks.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        return view('produks.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        foreach (['harga_jual', 'harga_modal', 'stok', 'stok_minimum'] as $numField) {
            if (request()->has($numField) && request($numField) !== null) {
                request()->merge([$numField => preg_replace('/[^0-9]/', '', (string) request($numField))]);
            }
        }
        $validated = $request->validate([
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori'    => ['nullable', 'string', 'max:100'],
            'satuan'      => ['nullable', 'string', 'max:50'],
            'harga_modal' => ['nullable', 'integer', 'min:0'],
            'harga_jual'  => ['required', 'integer', 'min:0'],
            'stok'        => ['integer', 'min:0'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $fotoFilename = $produk->foto;
        if ($request->hasFile('foto')) {
            $dir = public_path('images/produk');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            if (!empty($produk->foto)) {
                $oldPath = $dir . DIRECTORY_SEPARATOR . basename((string) $produk->foto);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fotoFilename = Str::slug($validated['nama_produk']) . '-' . time() . '.' . $ext;
            $file->move($dir, $fotoFilename);
        }

        $isOwner = auth()->user()?->role === 'owner';

        $produk->update([
            'kode_produk' => $validated['kode_produk'],
            'nama_produk' => $validated['nama_produk'],
            'kategori'    => $validated['kategori'] ?? null,
            'satuan'      => $validated['satuan'] ?? ($produk->satuan ?: 'pcs'),
            'harga_modal' => $isOwner ? (int) ($validated['harga_modal'] ?? $produk->harga_modal) : $produk->harga_modal,
            'harga_jual'  => (int) $validated['harga_jual'],
            'stok'        => (int) $validated['stok'],
            'foto'        => $fotoFilename,
        ]);

        return redirect()->route('produks.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if (auth()->user()?->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat menghapus data produk.');
        }

        if (!empty($produk->foto)) {
            $oldPath = public_path('images/produk/' . basename((string) $produk->foto));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }
        $produk->delete();

        return redirect()->route('produks.index')->with('success', 'Produk berhasil dihapus.');
    }
}