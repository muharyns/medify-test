<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('kode')) {
            $query->where('kode', $request->kode);
        }

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $categories = $query->orderBy('id')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.form', [
            'method' => 'create',
            'category' => new Category()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:categories,kode',
            'nama' => 'required'
        ]);

        Category::create($request->only('kode', 'nama'));

        return redirect('categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);

        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        return view('categories.form', [
            'method' => 'edit',
            'category' => Category::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|unique:categories,kode,' . $id,
            'nama' => 'required'
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->only('kode', 'nama'));

        return redirect('categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect('categories')->with('success', 'Kategori berhasil dihapus');
    }

    public function print($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);

        $printedAt = Carbon::now()->format('d-m-Y H:i:s');

        $pdf = Pdf::loadView('categories.print', [
            'category'   => $category,
            'printedAt'  => $printedAt
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'Kategori_' . $category->kode . '.pdf'
        );
    }
}
