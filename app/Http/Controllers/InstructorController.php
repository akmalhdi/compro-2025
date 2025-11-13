<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instructor = Instructor::orderBy('id', 'desc')->get();
        return view('admin.instructor.index', compact('instructor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.instructor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'image' => 'required|image',
                'sosmed' => 'required|string',
                'sosmed_urls' => 'required|string',
                'name' => 'required|string',
                'major' => 'required|string',
            ]);

            if($request->hasFile('image')){
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/instructor', $filename, 'public');
                $validate['image'] = $path;
            }

            $sosmed = [];
            if($request->sosmed){
                $sosmed = array_map('trim', explode(',', $request->sosmed));
            }
            $validate['sosmed'] = $sosmed;

            $sosmed_urls = [];
            if($request->sosmed_urls){
                $sosmed_urls = array_map('trim', explode(',', $request->sosmed_urls));
            }
            $validate['sosmed_urls'] = $sosmed_urls;

            Instructor::create($validate);
            return redirect()->to('instructor');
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
        $edit = Instructor::find($id);
        return view('admin.instructor.edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $instructor = Instructor::find($id);
            $validate = $request->validate([
                'image' => 'nullable|image',
                'sosmed' => 'required|string',
                'sosmed_urls' => 'required|string',
                'name' => 'required|string',
                'major' => 'required|string',
            ]);

            if ($request->hasFile('image')) {
                // fungsi delete foto jika ada foto
                if ($instructor->image && Storage::disk('public')->exists($instructor->image)) {
                    Storage::disk('public')->delete($instructor->image);
                }
                // upload foto baru
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/about', $filename, 'public');
                $validate['image'] = $path;
            } else {
                // jika tidak perlu diganti fotonya
                $validate['image'] = $instructor->image;
            }

            $sosmed = [];
            if ($request->sosmed) {
                $sosmed = array_map('trim', explode(',', $request->sosmed));
            }
            $validate['sosmed'] = $sosmed;

            $sosmed_urls = [];
            if ($request->sosmed_urls) {
                $sosmed_urls = array_map('trim', explode(',', $request->sosmed_urls));
            }
            $validate['sosmed_urls'] = $sosmed_urls;

            $instructor->update($validate);
            return redirect()->to('instructor');
        } catch (\Exception $th) {
            return back()->withErrors(['error' => 'Something error on- ' . $th->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Instructor::find($id);
        if (!$data) {
            return redirect()->to('instructor')->with('error', 'Data tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($data->image && File::exists(public_path('storage/' . $data->image))) {
            File::delete(public_path('storage/' . $data->image));
        }

        $data->delete();

        return redirect()->to('instructor');
    }
}
