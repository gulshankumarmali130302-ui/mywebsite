<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GalleryController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
       $galleries = Gallery::latest()->paginate(3);

        return view('admin.gallery.index', compact('galleries'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.gallery.create');
    }

    /**
     * Store data
     */
    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'image' => 'required',
            'category' => 'required',
            'description' => 'required',
            'status' => 'required',
            'sort_order' => 'required|integer',

        ]);

        $imageName = time().'.'.$request->image->extension();

        $request->image->move(public_path('uploads/gallery'), $imageName);

        Gallery::create([

            'title' => $request->title,
            'image' => 'uploads/gallery/'.$imageName,
            'category' => $request->category,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? 1,

        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery Added Successfully');
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.gallery.edit', compact('gallery'));
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([

            'title' => 'required',
            'image' => 'nullable',
            'category' => 'required',
            'description' => 'required',
            'status' => 'required',
            'sort_order' => 'required|integer',

        ]);

        if($request->hasFile('image')){

            if(file_exists(public_path($gallery->image))){

                unlink(public_path($gallery->image));

            }

            $imageName = time().'.'.$request->image->extension();

            $request->image->move(public_path('uploads/gallery'), $imageName);

            $gallery->image = 'uploads/gallery/'.$imageName;
        }

        $gallery->title = $request->title;
        $gallery->category = $request->category;
        $gallery->description = $request->description;
        $gallery->sort_order = $request->sort_order;
        $gallery->status = $request->status ?? 1;

        $gallery->save();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery Updated Successfully');
    }

    /**
     * Delete
     */
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if(file_exists(public_path($gallery->image))){

            unlink(public_path($gallery->image));

        }

        $gallery->delete();

        return redirect()->back()
            ->with('success', 'Gallery Deleted Successfully');
    }
}