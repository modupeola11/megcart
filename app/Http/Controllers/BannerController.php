<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function create(){
        $banner= Banner::all();
        return view('admin/admin_banner', ['banner' => $banner]);
    }

    public  function load_banner(Request $request){

        $prod= new Banner();

        $request->validate([
            'image1' => ['required',
                            'image',
                            'mimes:png,jpg',
                            'dimensions:min_width=1200,min_height=300,max_width=2220,max_height=1000',
                            'max:2048'], 
        ]);

        if($file = $request->hasFile('image1')) {
            $file = $request->file('image1') ;
            $fileName = $file->getClientOriginalName() ;
            $destinationPath = public_path().'/banner/images/' ;
            $file->move($destinationPath,$fileName);
            $prod->image1 = '/banner/images/'.$fileName ;
        }

        $prod->save();
        return redirect()->back()->with("message", "Banner Created successfully");

    }
}
