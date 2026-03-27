<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Wallet;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyEmail;
use Carbon\Carbon;
use App\Models\Saved;


class UserController extends Controller
{

    public function index()
    {

        return view('user/home');
    }

     public function register(Request $request){
            $user= new User();
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'min:8'],
            ]);
    
            $user->name= $request->name;
            $user->email = $request->email;
            $user->password= Hash::make($request->password);
            $user->save();

            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0
            ]);
            
                $verificationUrl = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60), // or Carbon::now()->addMinutes(60)
                [
                    'id' => $user->id,
                    'hash' => sha1($user->email),
                ]
            );

            // Send verification email
            Mail::to($user->email)->send(new VerifyEmail($user->name, $verificationUrl));
    
    

            if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Registered successfully. Please verify your email address.',
                    ]);
                }

         return redirect()->back()->with('status', 'Registration successful. Please verify your email.');
            
            // return redirect('/user/login');
    
        }
    
            public function login(Request $request){
                $credentials = $request->only('email', 'password');
            
                if (Auth::guard('user')->attempt($credentials)) {
                    $user = Auth::guard('user')->user();
            
                    if (is_null($user->email_verified_at)) {
                        Auth::guard('user')->logout();
            
                        return redirect('/user/login')->withErrors([
                            'email' => 'You must verify your email address before logging in.',
                        ]);
                    }
            
                    return redirect('/');
                }
            
                return redirect()->back()->withErrors([
                    'email' => 'Invalid login credentials.',
                ]);
            }

    
        public function logout(){
            Auth::guard('user')->logout();
            return redirect('/user/login');
        }
         
        public function top_up(){
            return view('user/wallet');
        }

        public function confirm(){
            return view('user/confirm_payment');
        }
        
        public function saved_item(){
            return view('user/saved');
        }
        
        public function add_to_saved(Request $request){
            $item= new Saved();
            $item->user_id= $request->user_id;
            $item->seller_id= $request->seller_id;
            $item->product_id= $request->product_id;
            $item->product_category= $request->product_category;
            $item->product_name= $request->product_name;
            $item->product_price= $request->product_price;
            $item->product_quantity = $request->product_quantity;
            $item->product_image= $request->product_image;
    
            $item->save();
            return redirect()->back();


       }
       
        public function remove($id)
            {
                Saved::where('id', $id)->delete();
                return redirect()->back();
            }
    
       
        public function track_item(){
            $items = Order::where('user_id', Auth::guard('user')->user()->id)->orderBy('created_at', 'DESC')->get();
            
            return view('user/track', ['items' => $items]);
        }
        
        public function track_detail($id){
            $items = Order::where('id', $id)->first();
            
            return view('user/track_detail', ['items' => $items]);
        }
        
    }