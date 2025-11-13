<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::orderBy('id', 'desc')->get();
        return view('admin.about.index', compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'image' => 'required|image',
                'title' => 'required|string',
                'description' => 'required|string',
                'features' => 'required|string',
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/about', $filename, 'public');
                $validate['image'] = $path;
            }

            $features = [];
            if ($request->features) {
                $features = array_map('trim', explode(',', $request->features));
            }
            $validate['features'] = $features;

            About::create($validate);
            return redirect()->to('about-admin');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'Something error on- ' . $th->getMessage()]);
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
        $edit = About::find($id);
        return view('admin.about.edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $about = About::find($id);
            $validate = $request->validate([
                'image' => 'nullable|image',
                'title' => 'required|string',
                'description' => 'required|string',
                'features' => 'required|string',
            ]);

            if ($request->hasFile('image')) {
                // fungsi delete foto jika ada foto
                if ($about->image && Storage::disk('public')->exists($about->image)) {
                    Storage::disk('public')->delete($about->image);
                }
                // upload foto baru
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/about', $filename, 'public');
                $validate['image'] = $path;
            } else {
                // jika tidak perlu diganti fotonya
                $validate['image'] = $about->image;
            }

            $features = [];
            if ($request->features) {
                $features = array_map('trim', explode(',', $request->features));
            }
            $validate['features'] = $features;

            $about->update($validate);
            return redirect()->to('about-admin');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'Something error on- ' . $th->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = About::find($id);
        if (!$data) {
            return redirect()->to('about-admin')->with('error', 'Data tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($data->image && File::exists(public_path('storage/' . $data->image))) {
            File::delete(public_path('storage/' . $data->image));
        }

        $data->delete();

        return redirect()->to('about-admin');
    }
}
