<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // public function index()
    // {
    //     $result = Produk::all();

    //     return view('produk.list', compact('result'));
    // }

    // public function create()
    // {
    //     return view('produk.form');
    // }

        public function create()
    {
        $kategori = Kategori::all();

        return view('produk.form', compact('kategori'));
    }

    public function store(Request $request, Produk $produk = null)
    {
        $rules = [
            'id_kategori_produk' => 'required|exists:kategori,id',
            'nama_produk'        => 'required|string|min:2|max:50',
            'stok'               => 'required|integer|min:0|max:250',
            'harga_produk'       => 'required|numeric|min:1000',
            'foto_produk'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $messages = [
            'required' => ':attribute wajib diisi',
            'max'      => ':attribute terlalu panjang / besar',
            'mimes'    => 'Foto harus berformat jpg, jpeg, atau png',
            'image'    => 'File yang diupload harus berupa gambar',
        ];

        $request->validate($rules, $messages);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {

            $fileName = time() . '_' . $request->foto_produk->getClientOriginalName();

            $request->foto_produk->storeAs('produk', $fileName,'public');

            $input['foto_produk'] = $fileName;
        }

        Produk::create($input);

        return redirect()
                ->route('produk.index')
                ->with(
                    'success',
                    'Data berhasil disimpan'
                );
    }

    // public function edit(Produk $produk)
    // {
    //     return view('produk.form', compact('produk'));
    // }

    public function edit(Produk $produk)
{
    $kategori = Kategori::all();

    return view('produk.form', compact('produk', 'kategori'));
}

    public function update(Request $request, Produk $produk)
    {
        $rules = [
            'id_kategori_produk' => 'required|exists:kategori,id',
            'nama_produk'     => 'required|string|min:2|max:50',
            'stok'            => 'required|integer|min:0|max:250',
            'harga_produk'    => 'required|numeric|min:1000',
            'foto_produk'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $messages = [
            'required' => ':attribute wajib diisi',
            'max'      => ':attribute terlalu panjang / besar',
            'mimes'    => 'Foto harus berformat jpg, jpeg, atau png',
            'image'    => 'File yang diupload harus berupa gambar',
        ];

        $request->validate($rules, $messages);

        $input = $request->all();

            if ($request->hasFile('foto_produk')) {
            $foto_produk = $request->file('foto_produk');
            $nama_foto = time() . '.' . $foto_produk->extension();

            $foto_produk->storeAs('produk', $nama_foto);

            $produk->foto_produk = $nama_foto;
        }

        $produk->update($input);

        return redirect()
                ->route('produk.index')
                ->with(
                    'success',
                    'Data berhasil diubah'
                );
    }

    public function show(Produk $produk)
    {
        $kategori_produk = $produk->kategori->nama_kategori ?? '-';
        $nama_produk = $produk->nama_produk;
        $stok = $produk->stok;
        $harga_produk = $produk->harga_produk;

        return view('produk.show', compact('kategori_produk', 'nama_produk', 'stok', 'harga_produk'));
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()
                ->route('produk.index')
                ->with(
                    'success',
                    'Data berhasil dihapus'
                );
    }

          public function index(Request $request)
{
    $q = $request->get('q');

    $data['result'] = Produk::where(function ($query) use ($q) {
        $query->whereAny(
            ['nama_produk', 'stok', 'harga_produk'],
            'LIKE',
            '%' . $q . '%'
        );

        $query->orWhereHas('kategori', function ($queryKategori) use ($q) {
            $queryKategori->where('nama_kategori', 'LIKE', '%' . $q . '%');
        });
    })->get();

    $data['q'] = $q;

    return view('produk.list', $data);
}
}