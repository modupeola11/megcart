<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Cart;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Models\Order;
use App\Models\Wallet;
use App\Models\Saved;
use Auth;


class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = Cart::all();
        return view(['admin/admin_cart', 'seller/seller_cart'], ['cart' => $cart]);
    }

    public function seller_index()
    {
        $cart = Cart::all();
        return view('seller/seller_cart', ['cart' => $cart]);
    }

    public function display()
    {
        $cart= Cart::all();
        return view('product/cart', ['cart' => $cart]);
    }



    public function add_to_cart(Request $request){
            $cart= new Cart();
            $cart->user_id= $request->user_id;
            $cart->seller_id= $request->seller_id;
            $cart->product_id= $request->product_id;
            $cart->product_category= $request->product_category;
            $cart->product_name= $request->product_name;
            $cart->product_price= $request->product_price;
            $cart->product_quantity= $request->product_quantity;
            $cart->product_image= $request->product_image;

            $cart->save();
            return redirect()->back();


       }


    /**
     * Display the specified resource.
     */
    public function order(Request $request)
    {
        
        $cart= Cart::where('user_id', Auth::guard('user')->user()->id)->get();
        $wallet= Wallet::where('user_id', Auth::guard('user')->user()->id)->first();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'bus_stop' => 'required|string',
        ]);

        
        if($wallet->balance >= $request->grand_total){
            foreach($cart as $carts){
            $order= new Order();
            $order->product_id = $carts->product_id;
            $order->user_id = $carts->user_id;
            $order->seller_id= $carts->seller_id;
            $order->product_category  = $carts->product_category;
            $order->product_name  = $carts->product_name;
            $order->product_price  = $carts->product_price;
            $order->product_quantity= $carts->product_quantity;
            $order->product_image  = $carts->product_image;
            $order->name= $request->name;
            $order->email = $request->email;
            $order->phone = $request->phone;
            $order->country = $request->country;
            $order->contact = $request->contact;
            $order->state = $request->state;
            $order->city = $request->city;
            $order->bus_stop = $request->bus_stop;
            $order->payment_status = 'paid';
            $order->delivery_status = 'processing';

            $order->save();
        }
            $wallet->balance -= $request->grand_total;
            $wallet->save();
            Cart::where('user_id', Auth::guard('user')->user()->id)->delete();
            // session()->forget('key');
            return view('product/success');
        
        }else{
            return redirect()->back()->with("error", "You have insufficient balance. Please, top up your balance");
        }
        
        
       

    }

    /**
     * Remove the specified resource from storage.
     */
    public function remove($id)
    {
        Cart::where('id', $id)->delete();
        return redirect()->back();
    }
    


}
