<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Page;
use App\Models\GalleryItem;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::take(4)->get();
        $featured_products = Product::where('status', true)->latest()->take(6)->get();
        return view('frontend.home', compact('categories', 'featured_products'));
    }

    public function about()
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        return view('frontend.about', compact('page'));
    }

    public function products(Request $request)
    {
        $query = Product::where('status', true);

        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->with('category')->latest()->paginate(12);
        $categories = Category::all();

        return view('frontend.products', compact('products', 'categories'));
    }

    public function productDetails($slug)
    {
        $product = Product::with(['category', 'productImages'])->where('slug', $slug)->firstOrFail();
        $related_products = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('frontend.product-details', compact('product', 'related_products'));
    }

    public function gallery()
    {
        $items = GalleryItem::latest()->paginate(16);
        return view('frontend.gallery', compact('items'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}
