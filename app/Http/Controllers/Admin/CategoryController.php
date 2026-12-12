<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('nama')->get();

        $totalKategori = $categories->count();
        $totalAktif = $categories->where('is_active', true)->count();
        $totalNonaktif = $categories->where('is_active', false)->count();

        $guruCategoryIds = DB::table('guru_category_access')
            ->pluck('category_id')
            ->toArray();

        $totalKategoriGuru = count($guruCategoryIds);

        return view('admin.kategori-survei', compact(
            'categories',
            'totalKategori',
            'totalAktif',
            'totalNonaktif',
            'guruCategoryIds',
            'totalKategoriGuru'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                'unique:categories,nama',
            ],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Kategori tersebut sudah tersedia.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        Category::create([
            'nama' => $data['nama'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.kategori-survei')
            ->with('ok', 'Kategori berhasil ditambahkan.');
    }

    // Memasukkan kategori ke daftar Guru.
    public function addToGuru(Category $category)
    {
        if (! $category->is_active) {
            return redirect()->route('admin.kategori-survei')
                ->with('error', 'Aktifkan kategori terlebih dahulu sebelum menambahkannya ke Guru.');
        }

        $sudahAda = DB::table('guru_category_access')
            ->where('category_id', $category->id)
            ->exists();

        if ($sudahAda) {
            return redirect()->route('admin.kategori-survei')
                ->with('error', 'Kategori tersebut sudah tersedia untuk Guru.');
        }

        DB::table('guru_category_access')->insert([
            'category_id' => $category->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kategori-survei')
            ->with('ok', 'Kategori ' . $category->nama . ' berhasil ditambahkan ke daftar Guru.');
    }

    // Mengeluarkan kategori dari daftar Guru tanpa menghapus kategori aslinya.
    public function removeFromGuru(Category $category)
    {
        $dihapus = DB::table('guru_category_access')
            ->where('category_id', $category->id)
            ->delete();

        if (! $dihapus) {
            return redirect()->route('admin.kategori-survei')
                ->with('error', 'Kategori tersebut tidak ditemukan dalam daftar Guru.');
        }

        return redirect()->route('admin.kategori-survei')
            ->with('ok', 'Kategori ' . $category->nama . ' berhasil dikeluarkan dari daftar Guru.');
    }

    public function toggleStatus(Category $category)
    {
        $category->is_active = ! $category->is_active;
        $category->save();

        $status = $category->is_active ? 'Aktif' : 'Tidak Aktif';

        return redirect()->route('admin.kategori-survei')
            ->with('ok', 'Kategori ' . $category->nama . ' sekarang ' . $status . '.');
    }

    public function destroy(Category $category)
    {
        $masihDigunakan = Survey::where('kategori', $category->nama)->exists();

        if ($masihDigunakan) {
            return redirect()->route('admin.kategori-survei')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh survei.');
        }

        $category->delete();

        return redirect()->route('admin.kategori-survei')
            ->with('ok', 'Kategori berhasil dipindahkan ke Pemulihan Data.');
    }

    public function restore($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);

        $namaSudahAda = Category::where('nama', $category->nama)->exists();

        if ($namaSudahAda) {
            return redirect()->route('surveys.trash', ['tab' => 'categories'])
                ->with('error', 'Kategori tidak dapat dipulihkan karena nama tersebut sudah digunakan.');
        }

        $category->restore();

        return redirect()->route('surveys.trash', ['tab' => 'categories'])
            ->with('ok', 'Kategori ' . $category->nama . ' berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);

        $masihDigunakan = Survey::where('kategori', $category->nama)->exists();

        if ($masihDigunakan) {
            return redirect()->route('surveys.trash', ['tab' => 'categories'])
                ->with('error', 'Kategori tidak dapat dihapus permanen karena masih digunakan oleh survei.');
        }

        $nama = $category->nama;
        $category->forceDelete();

        return redirect()->route('surveys.trash', ['tab' => 'categories'])
            ->with('ok', 'Kategori ' . $nama . ' berhasil dihapus permanen.');
    }
}