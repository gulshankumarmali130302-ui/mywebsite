<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(5);

        return view('admin.product.index', compact('products'));
    }



    public function create()
    {
        return view('admin.product.create');
    }



    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',
            'slug' => 'required',

            'category' => 'required',

            'image' => 'required',
            'short_discription' => 'required|string',

            'description' => 'required',
            'sort_order' => 'required',
            'status' => 'required',

        ]);



        $imageName = time().'.'.$request->image->extension();

        $request->image->move(public_path('uploads/product'), $imageName);



        Product::create([

            'title' => $request->title,
            'slug' => $request->slug,

            'category' => $request->category,

            'image' => 'uploads/product/'.$imageName,

            'description' => $request->description,
           'short_discription' => $request->short_discription,

            'sort_order' => $request->sort_order ?? 0,

            'status' => $request->status ?? 1,

        ]);



        return redirect()->route('admin.product.index')
        ->with('success','Product Added Successfully');
    }



    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.product.edit', compact('product'));
    }



    public function update(Request $request, $id)
    {

         $request->validate([

            'title' => 'required',
            'slug' => 'required',

            'category' => 'required',

            'image' => 'nullable',

            'description' => 'required',
            'short_discription' => 'required',
            'sort_order' => 'required',
            'status' => 'required',

        ]);

        $product = Product::findOrFail($id);



        if($request->hasFile('image')){

            if(file_exists(public_path($product->image))){

                unlink(public_path($product->image));
            }

            $imageName = time().'.'.$request->image->extension();

            $request->image->move(public_path('uploads/product'), $imageName);

            $product->image = 'uploads/product/'.$imageName;
        }



        $product->title = $request->title;
        $product->slug = $request->slug;

        $product->category = $request->category;

        $product->description = $request->description;
       $product->short_discription = $request->short_discription;
        

        $product->sort_order = $request->sort_order ?? 0;

        $product->status = $request->status ?? 1;

        $product->save();

 
        return redirect()->route('admin.product.index')
        ->with('success','Product Updated Successfully');
    }



    public function destroy($id)
    {
        $product = Product::findOrFail($id);



        if(file_exists(public_path($product->image))){

            unlink(public_path($product->image));
        }



        $product->delete();



        return redirect()->back()
        ->with('success','Product Deleted Successfully');
    }
}