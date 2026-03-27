<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Seller;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyEmail;


class SellerController extends Controller
{

    public function index(){
        $category_list= Category::all();
        $category= Category::all()->count();
        $product= Product::all()->count();
        $order= Order::all()->count();
            return view('seller/seller_dashboard', [
                'category' => $category,
                'product' => $product,
                'order' => $order,
                'category_list'=> $category_list
            ]);

        }
    public function register(Request $request){
        $seller= new Seller();
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:sellers'],
            'password' => ['required', 'min:8'],
        ]);

        $seller->name= $request->name;
        $seller->email = $request->email;
        $seller->password= Hash::make($request->password);
        $seller->save();
        
            $verificationUrl = URL::temporarySignedRoute(
                'verification.verify_seller',
                now()->addMinutes(60), // or Carbon::now()->addMinutes(60)
                [
                    'id' => $seller->id,
                    'hash' => sha1($seller->email),
                ]
            );
            
                        // Send verification email
            Mail::to($seller->email)->send(new VerifyEmail($seller->name, $verificationUrl));
    

            if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Registered successfully. Please verify your email address.',
                    ]);
                }

         return redirect()->back()->with('status', 'Registration successful. Please verify your email.');
         
    }

        public function login(Request $request){
            $credentials = $request->only('email', 'password');
        
            if (Auth::guard('seller')->attempt($credentials)) {
                $user = Auth::guard('seller')->user();
        
                if (is_null($user->email_verified_at)) {
                    Auth::guard('seller')->logout();
        
                    return redirect('/seller/login')->withErrors([
                        'email' => 'You must verify your email address before logging in.',
                    ]);
                }
        
                return redirect('/seller/dashboard');
            }
        
            return redirect()->back()->withErrors([
                'email' => 'Invalid login credentials.',
            ]);
        }

    

    public function logout(){
        Auth::guard('seller')->logout();
        return redirect('/seller/login');
    }


    public function create(Request $request)
    {
        //
        // $request->validate([
        //     'product_image'=> ['required',
        //                         'image',
        //                         'mimes:png, jpg',
        //                         'dimensions:min_width=300,min_height=300,max_width=500,max_height=500',
        //                         'max:2048'], 
        //                     ]);

        $prod= new Product();
        $prod->product_category= $request->product_category;
        $prod->product_name= $request->product_name;
        $prod->product_price= $request->product_price;
        // $prod->product_currency= $request->product_currency;
        $prod->product_description= $request->product_description;
        $prod->seller_id = $request->seller_id;
        
            if($request->hasFile("product_image")){
                $fileName = time(). '.' . $request->file("product_image")->extension();
                $request->file('product_image')->move('images', $fileName);
                $prod->product_image = '/images/'.$fileName ;
            
        }

        $prod->save();
        return redirect()->back()->with("message", "Product Created successfully");
        
    }



        public function product()
        {
            $cat = Category::all();
            //  $product= Product::all();
            $product= Product::where('seller_id', Auth::guard('seller')->user()->id)->get();
            return view('seller/seller_product', ['product' => $product, 'cat' => $cat]);
        }

        public function order(){
            $order= Order::orderBy('created_at', 'DESC')->get();
            return view('seller/seller_order', ['order' => $order]);
        }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create(Request $request)
    // {
    //     //
    //     $prod= new Product();
    //     $prod->product_category= $request->product_category;
    //     $prod->product_name= $request->product_name;
    //     $prod->product_price= $request->product_price;
    //     $prod->product_currency= $request->product_currency;
    //     $prod->product_description= $request->product_description;
        
    //         if($request->hasFile("product_image")){
    //             $fileName = time(). '.' . $request->file("product_image")->extension();
    //             $request->file('product_image')->move('images', $fileName);
    //             $prod->product_image = '/images/'.$fileName ;
            
    //     }

    //     $prod->save();
    //     return redirect()->back()->with("message", "Product Created successfully");
        
    // }

    // public function search(Request $request)
    // {
    //     $product= Product::where('product_name', $request->product)->orWhere('product_category', $request->product)->get();
        
    //     return view('product/product-search', ['product' => $product]);
    // }


    // public function destroy($id)
    // {
    //     //
    //     $delete= Product::find($id)->delete();
    //     return redirect()->back();
    // }

    // public function category($cat){
    //     $cat= Product::where('product_category', $cat)->get();

    //     return view('product/product', ['cat' => $cat]);
    // }
       
}