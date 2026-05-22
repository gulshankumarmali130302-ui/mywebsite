<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Product;

use Illuminate\Http\Request;

class FrontendController  extends Controller
{

    public function home()
    {
        return view('frontend.dashboard');
    }

    public function gallery()
    {
        $galleries = Gallery::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('frontend.gallery', compact('galleries'));
    }

    public function product()
    {
        $products = Product::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('frontend.product', compact('products'));

    }

    public function productDetails($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();

    return view('frontend.product-details', compact('product'));
}

    public function about()
    {
         

        return view('frontend.about');
    }

    public function manufacturingProcess()
{
    

    return view('frontend.manufacturing-process');
}

public function oemManufacturing()
{
    

    return view('frontend.oem-manufacturing');
}
public function exportMarkets()
{
    

    return view('frontend.export-markets');
}

}