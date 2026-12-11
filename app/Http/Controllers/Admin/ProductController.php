<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ImageUploader;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules(bool $isCreate): array
    {
        return [
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0|gte:harga_beli',
            'stok'        => 'required|integer|min:0',
            'gambar'      => ($isCreate ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'integer'       => ':attribute harus berupa angka.',
            'min'           => ':attribute tidak boleh kurang dari :min.',
            'max'           => ':attribute terlalu besar/panjang (maks :max).',
            'harga_jual.gte' => 'Harga jual tidak boleh lebih rendah dari harga beli.',
            'image'         => ':attribute harus berupa gambar.',
            'mimes'         => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    public function index(Request $request)
    {
        $products = Product::when($request->q, fn ($q, $s) => $q->where('nama_barang', 'like', "%{$s}%")
                ->orWhere('kategori', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = ImageUploader::store($request->file('gambar'), 'products');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            ImageUploader::delete($product->gambar);
            $data['gambar'] = ImageUploader::store($request->file('gambar'), 'products');
        } else {
            unset($data['gambar']);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        ImageUploader::delete($product->gambar);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    /** Report PDF data produk */
    public function report()
    {
        $products = Product::orderBy('kategori')->orderBy('nama_barang')->get();

        $pdf = Pdf::loadView('admin.products.report', [
            'products' => $products,
            'tanggal'  => now()->translatedFormat('d F Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-' . now()->format('Ymd') . '.pdf');
    }
}
