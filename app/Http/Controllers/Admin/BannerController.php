<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::latest()->paginate(5);

        return view('admin.banner.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',

            'sub_title' => 'required',

            'description' => 'required',

             

            'image' => 'required',

            'sort_order' => 'required|integer',

            'status' => 'required',

        ]);

        $banner = new Banner();

        $banner->title = $request->title;

        $banner->sub_title = $request->sub_title;

        $banner->description = strip_tags($request->description);

        

        $banner->sort_order = $request->sort_order;

        $banner->status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | IMAGE UPLOAD
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $image = time().'.'.$request->image->extension();

            $request->image->move(public_path('uploads/banner'), $image);

            $banner->image = 'uploads/banner/'.$image;
        }

        $banner->save();

        return redirect()
        ->route('admin.banner.index')
        ->with('success', 'Banner Added Successfully');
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
        $banner = Banner::findOrFail($id);

        return view('admin.banner.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([

            'title' => 'required',

            'sub_title' => 'required',

            'description' => 'required',

             

            'image' => 'nullable',

            'sort_order' => 'required|integer',

            'status' => 'required',

        ]);

        $banner->title = $request->title;

        $banner->sub_title = $request->sub_title;

        $banner->description = strip_tags($request->description);

        

        $banner->sort_order = $request->sort_order;

        $banner->status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | IMAGE UPDATE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $image = time().'.'.$request->image->extension();

            $request->image->move(public_path('uploads/banner'), $image);

            $banner->image = 'uploads/banner/'.$image;
        }

        $banner->save();

        return redirect()
        ->route('admin.banner.index')
        ->with('success', 'Banner Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);

        $banner->delete();

        return back()->with('success', 'Banner Deleted Successfully');
    }
}