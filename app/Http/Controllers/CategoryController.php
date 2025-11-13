<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::orderBy('id', 'desc')->get();
        return view('admin.category.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'image' => 'required|image',
                'subtitle' => 'required|string',
                'title' => 'required|string',
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/category', $filename, 'public');
                $validate['image'] = $path;
            }

            // fungsi insert data
            Category::create($validate);

            return redirect()->route('category.index');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'Eror nih' . $th->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $edit = Category::find($id);
        return view('admin.category.edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $category = Category::find($id);
            $data = $request->validate([
                'image' => 'nullable|image',
                'subtitle' => 'required|string',
                'title' => 'required|string',
            ]);

            if ($request->hasFile('image')) {
                // fungsi delete foto jika ada foto
                if ($category->image && Storage::disk('public')->exists($category->image)) {
                    Storage::disk('public')->delete($category->image);
                }
                // upload foto baru
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/category', $filename, 'public');
                $data['image'] = $path;
            } else {
                // jika tidak perlu diganti fotonya
                $data['image'] = $category->image;
            }

            $category->update($data);
            return redirect()->to('category');
        } catch (\Exception $th) {
            return back()->withErrors(['errors' => 'Terjadi Kesalahan' . $th->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Category::find($id);
        if (!$data) {
            return redirect()->to('category')->with('error', 'Data tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($data->image && File::exists(public_path('storage/' . $data->image))) {
            File::delete(public_path('storage/' . $data->image));
        }

        $data->delete();

        return redirect()->to('category');
    }
}
