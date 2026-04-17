<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Symfony\Component\HttpFoundation\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
   public function addCategory(){
    return view('admin.addcategory');
   }

   public function postAddCategory(Request $request){
      $request->validate([
         'category' => 'required'
      ]);
    $category = new  Category();
    $category->category = $request->category;
    $category->save();
    
    return redirect()->back()->with('category_msg','Category Added Successfully');
   }

   public function viewCategory(){
    $categories = Category::all();
    return view('admin.viewcategory',compact('categories'));
   }

   public function deleteCategory($id){
      $category = Category::findorFail($id);
      $category->delete();
      return redirect()->back()->with('category_msg','Category Deleted Successfully');
   }


   public function editCategory($id){
      $category = Category::findOrFail($id);
      return view('admin.updatecategory',compact('category'));
   }

   public function postUpdateCategory (Request $request, $id){
    $category = Category::findorFail($id);
    $category->category = $request->category;
    $category->save();
   return redirect()->back()->with('category_msg','Category updated Successfully');
   }


   // product functions starts here
   public function addProduct(){
      $categories = Category::all();
      return view('admin.addproduct',compact('categories'));
   }

   public function postAddProduct(Request $request){
      $request->validate([
         'product_title' => 'required',
         'product_description' => 'required',
         'product_category' => 'required',
         'product_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
         'product_price' => 'required',
         'product_quantity' => 'required'
      ]);

      $image = $request->product_image;
      $image_name = null;
      if($image){
        $image_name = time().'.'.$image->getClientOriginalExtension();
      }

      $product = new Product();
      $product->product_title = $request->product_title;
      $product->product_description = $request->product_description;
      $product->product_category = $request->product_category;
      $product->product_image = $image_name;
      $product->product_price = $request->product_price;
      $product->product_quantity = $request->product_quantity;
      $product->save();

      if($image && $product->save()){
        $image->move(public_path('products'),$image_name);
      }
      
      return redirect()->back()->with('product_msg','Product Added Successfully');
   }

   public function viewProduct(){
      $products = Product::paginate(2);
      return view('admin.viewproduct',compact('products'));
   }


   public function deleteProduct($id){
      $product = Product::findorFail($id);
      $image_path = public_path('products/' . $product->product_image);
      if(file_exists($image_path)){
         unlink($image_path);
      }
      $product->delete();
      return redirect()->back()->with('product_msg','Product Deleted Successfully');
   }


   public function updateProduct($id){
      $product = Product::findOrFail($id);
      $categories = Category::all();
      return view('admin.updateproduct',compact('product','categories'));
   }

   public function postUpdateProduct(Request $request, $id){

      $image = $request->product_image;
      $image_name = null;

      $product = Product::findorFail($id);
      $product->product_title = $request->product_title;
      $product->product_description = $request->product_description;
      $product->product_category = $request->product_category;
      $product->product_price = $request->product_price;
      $product->product_quantity = $request->product_quantity;
      if($image){
        $image_name = time().'.'.$image->getClientOriginalExtension();
        $product->product_image = $image_name;
      }
      $product->save();
      
      if($image && $product->save()){
        $image->move(public_path('products'),$image_name);
      }
      
      return redirect()->back()->with('product_msg','Product updated Successfully');
   }

   public function searchProduct(Request $request){
      $search = $request->search;
      $products = Product::where('product_title','like','%'.$search.'%')
                        ->orWhere('product_description','like','%'.$search.'%')
                        ->orWhere('product_category','like','%'.$search.'%')
                        ->paginate(2);
      return view('admin.viewproduct',compact('products'));
   }

   public function viewOrders(){
      $orders = Order::all();
      return view('admin.view_orders',compact('orders'));
   }

   public function changeOrderStatus(Request $request, $id){
      $order = Order::findorFail($id);
      $order->status = $request->order_status;
      $order->save();
      return redirect()->back()->with('order_msg','Order Status Updated Successfully');
   }

   public function DownloadPDF($id){
      $data = Order::findorFail($id);
     $pdf = Pdf::loadView('admin.invoice',compact('data')); // blade file name
    return $pdf->download('customer_order.pdf'); // pdf name
   }
}
