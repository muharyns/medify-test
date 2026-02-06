<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Category;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
   
public function index(Request $request)
{
    $query = MasterItem::query();

    if ($request->kode) {
        $query->where('kode', 'like', '%' . $request->kode . '%');
    }

    if ($request->nama) {
        $query->where('nama', 'like', '%' . $request->nama . '%');
    }

    if ($request->harga_min !== null && $request->harga_min !== '') {
        $query->where('harga_beli', '>=', $request->harga_min);
    }

    if ($request->harga_max !== null && $request->harga_max !== '') {
        $query->where('harga_beli', '<=', $request->harga_max);
    }

     $items = $query->select('id', 'kode', 'nama', 'harga_beli', 'supplier', 'foto')->paginate(10);


    // jika pakai AJAX, return partial
    if ($request->ajax()) {
        return view('master_items.index.table', compact('items'))->render();
    }

    return view('master_items.index.index', compact('items'));
}

   public function search(Request $request)
{
    $kode      = $request->kode;
    $nama      = $request->nama;
    $hargamin  = $request->hargamin;
    $hargamax  = $request->hargamax;

    $data_search = MasterItem::query();

    if ($kode !== null && $kode !== '') {
        $data_search->where('kode', $kode);
    }

    if ($nama !== null && $nama !== '') {
        $data_search->where('nama', 'LIKE', '%' . $nama . '%');
    }

    // ✅ FIX FILTER HARGA
    if ($hargamin !== null && $hargamin !== '') {
        $data_search->where('harga_beli', '>=', (int)$hargamin);
    }

    if ($hargamax !== null && $hargamax !== '') {
        $data_search->where('harga_beli', '<=', (int)$hargamax);
    }

    $data_search = $data_search
        ->select('id','kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
        ->orderBy('id')
        ->get();

    return response()->json([
        'status' => 200,
        'data'   => $data_search
    ]);
}

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem;
            $selectedCategories = [];
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
            $selectedCategories = $item->categories->pluck('id')->toArray();
        }

        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = Category::orderBy('nama')->get();
        $data['selectedCategories'] = $selectedCategories;

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('categories')
            ->where('kode', $kode)
            ->firstOrFail();

        return view('master_items.single.index', $data);
    }

  public function formSubmit(Request $request, $method, $id = 0)
{
    if ($method == 'new') {
        $data_item = new MasterItem;

        // Generate kode otomatis
        $kode = MasterItem::count('id') + 1;
        $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

        sleep(3); // Simulasi delay
    } else {
        $data_item = MasterItem::findOrFail($id);
        $kode = $data_item->kode;
    }

    $data_item->nama = $request->nama;
    $data_item->harga_beli = $request->harga_beli;
    $data_item->laba = $request->laba;
    $data_item->kode = $kode;
    $data_item->supplier = $request->supplier;
    $data_item->jenis = $request->jenis;


    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/items', $filename);

        // Hapus foto lama jika ada
        if ($method == 'edit' && $data_item->foto) {
            \Storage::delete('public/items/' . $data_item->foto);
        }

        $data_item->foto = $filename;
    }

    $data_item->save();

    // 🔹 SIMPAN RELASI KATEGORI (many to many)
    if ($request->has('categories')) {
        $data_item->categories()->sync($request->categories);
    } else {
        $data_item->categories()->detach();
    }

    return redirect('master-items')->with('success', 'Item berhasil disimpan.');
}

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);
        $item->categories()->detach();
        $item->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();

        foreach ($data as $item) {
            $kode = str_pad($item->id, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        return $array[array_rand($array)];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        return $array[array_rand($array)];
    }
}
