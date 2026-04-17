<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;    
use Stripe;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->user_type == 'user') { //users table 's user_type column
            return view('dashboard');
        } elseif (Auth::check() && Auth::user()->user_type === 'admin') {
            return view('admin.dashboard');
        }
        return redirect()->back();
    }

    public function home()
    {
        $products = Product::latest()->take(2)->get();
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        return view('index', compact('products', 'count'));
    }

    public function productDetails($id)
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $product = Product::findOrFail($id);
        return view('product_details', compact('product', 'count'));
    }

    public function viewAllProducts()
    {
        $products = Product::all();
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        return view('view_all_products', compact('products', 'count'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $productCart = new ProductCart;
        $productCart->user_id = Auth::id();
        $productCart->product_id = $product->id;
        $productCart->save();
        return redirect()->back()->with('cart_msg', 'Product added to cart successfully!');
    }

    public function cartProducts()
    {
        if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
            $cartproducts = ProductCart::where('user_id', Auth::id())->get();
            return view('view_cart_products', compact('cartproducts', 'count'));
        } else {
            $count = '';
        }
        return redirect()->back();
    }

    public function removeFromCart($id)
    {
        $product = ProductCart::findOrFail($id);
        $product->delete();
        return redirect()->back()->with('cart_msg', 'Product removed from cart successfully!');
    }

    public function confirmOrder(Request $request)
    {
        $request->validate([
            'receiver_address' => 'required',
            'receiver_phone' => 'required',
        ]);
        $cart_user_products = ProductCart::where('user_id', Auth::id())->get();
        $address = $request->receiver_address;
        $phone = $request->receiver_phone;
        foreach ($cart_user_products as $cart_user_product) {
            $orders = new Order;
            $orders->user_id = Auth::id();
            $orders->product_id = $cart_user_product->product_id;
            $orders->receiver_address = $address;
            $orders->receiver_phone = $phone;
            $orders->save();
        }
        foreach ($cart_user_products as $cart_user_product) {
            $cart_user_product->delete();
        }

        return redirect()->back()->with('cart_msg', 'Order confirmed successfully!');
    }


    // user orders
    public function myOrders()
    {
        $myorders = Order::where('user_id', Auth::id())->get();
        return view('my_orders', compact('myorders'));
    }


        /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe($price): View
    {
        $count = ProductCart::where('user_id', Auth::id())->count();
        $totalPrice = $price;
        return view('stripe', compact('count', 'totalPrice'));
    }


     /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripePost(Request $request): RedirectResponse
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
      
        Stripe\Charge::create ([
                "amount" => 10 * 100,
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Test payment from itsolutionstuff.com." 
        ]);


                $request->validate([
            'receiver_address' => 'required',
            'receiver_phone' => 'required',
        ]);
        $cart_user_products = ProductCart::where('user_id', Auth::id())->get();
        $address = $request->receiver_address;
        $phone = $request->receiver_phone;
        foreach ($cart_user_products as $cart_user_product) {
            $orders = new Order;
            $orders->user_id = Auth::id();
            $orders->product_id = $cart_user_product->product_id;
            $orders->receiver_address = $address;
            $orders->receiver_phone = $phone;
            $orders->payment_mode = 'paid';
            $orders->save();
        }
        foreach ($cart_user_products as $cart_user_product) {
            $cart_user_product->delete();
        }

                
        return back()
                ->with('success', 'Payment successful!');
    }
}
