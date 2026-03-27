<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class HomeController extends Controller
{

    public function home(){
        $cat1 = Category::first()->product_category;
        $cat2 = Category::get()->skip(1)->first()->product_category;
        $cat3 = Category::get()->skip(2)->first()->product_category;
        $cat4 = Category::get()->skip(3)->first()->product_category;
        $cat5 = Category::get()->skip(4)->first()->product_category;
        // $cat6 = Category::get()->skip(5)->first()->product_category;

        $product= Product::inRandomOrder()->limit(3)->get();
        $new_arrival= Product::limit(4)->get();
        $one= Product::where('product_category', $cat1)->orderBy('created_at', 'DESC')->limit(3)->get();
        $two= Product::where('product_category', $cat2)->orderBy('created_at', 'DESC')->limit(6)->get();
        $three= Product::where('product_category', $cat3)->limit(4)->get();
        $four= Product::where('product_category', $cat4)->limit(6)->get();
        $five= Product::where('product_category', $cat5)->limit(6)->get();

        $banner1=Banner::take(1)->first();
        $banner2=Banner::skip(1)->take(1)->first();
        $banner3=Banner::skip(2)->take(1)->first();
        $banner4=Banner::skip(3)->take(1)->first();
        $banner5=Banner::skip(4)->take(1)->first();
        $banner6=Banner::skip(5)->take(1)->first();
        $banner7=Banner::skip(6)->take(1)->first();
        return view('welcome', 
                         ['product' => $product,
                         'new_arrival' => $new_arrival,
                         'one' => $one,
                         'two' => $two,
                         'three' => $three,
                         'four' => $four,
                         'five' => $five,
                         'banner1' => $banner1, 
                         'banner2' => $banner2,
                         'banner3' => $banner3,
                         'banner4' => $banner4,
                         'banner5' => $banner5,
                         'banner6' => $banner6,
                         'banner7' => $banner7
                         ]
        );
    }

    public function all(){
         $all_product= Product::inRandomOrder()->paginate(20);

         return view('all_product', ['all_product'=> $all_product]);
    }
}



