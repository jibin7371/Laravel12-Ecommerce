<?php

use App\Http\Controllers\AdminController ;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/',[UserController::class, 'home'])->name('index');
Route::get('/product_details/{id}',[UserController::class, 'productDetails'])->name('product_details');
Route::get('/view_all_products',[UserController::class, 'viewAllProducts'])->name('view_all_products');

Route::get('/dashboard',[UserController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/add_to_cart/{id}',[UserController::class, 'addToCart'])->middleware(['auth', 'verified'])->name('add_to_cart');
Route::get('/cart_products',[UserController::class, 'cartProducts'])->middleware(['auth', 'verified'])->name('cart_products');
Route::get('/remove_from_cart/{id}',[UserController::class, 'removeFromCart'])->middleware(['auth', 'verified'])->name('remove_from_cart');
Route::post('/confirm_order',[UserController::class, 'confirmOrder'])->middleware(['auth', 'verified'])->name('confirm_order');
Route::get('/my_orders',[UserController::class, 'myOrders'])->middleware(['auth', 'verified'])->name('my_orders');

Route::controller(UserController::class)->middleware(['auth', 'verified'])->group(function(){
    Route::get('stripe/{price}', 'stripe')->name('stripe');
    Route::post('stripe', 'stripePost')->name('stripe.post');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/add_category', [AdminController::class, 'addCategory'])->name('admin.addcategory');
    Route::post('/post_addcategory', [AdminController::class, 'postAddCategory'])->name('admin.postaddcategory');
    Route::get('/view_category', [AdminController::class, 'viewCategory'])->name('admin.viewcategory');
    Route::get('/delete_category/{id}', [AdminController::class, 'deleteCategory'])->name('admin.deletecategory');
    Route::get('/edit_category/{id}', [AdminController::class, 'editCategory'])->name('admin.editcategory');
    Route::post('/post_updatecategory/{id}', [AdminController::class, 'postUpdateCategory'])->name('admin.postupdatecategory');
    Route::get('/add_product', [AdminController::class, 'addProduct'])->name('admin.addproduct');
    Route::post('/post_addproduct', [AdminController::class, 'postAddProduct'])->name('admin.postaddproduct');
    Route::get('/view_product', [AdminController::class, 'viewProduct'])->name('admin.viewproduct');
    Route::get('/delete_product/{id}', [AdminController::class, 'deleteProduct'])->name('admin.deleteproduct');
    Route::get('/update_product/{id}', [AdminController::class, 'updateProduct'])->name('admin.updateproduct');
    Route::post('/post_updateproduct/{id}', [AdminController::class, 'postUpdateProduct'])->name('admin.postupdateproduct');
    Route::any('/search_product', [AdminController::class, 'searchProduct'])->name('admin.searchproduct');
    Route::get('/view_orders', [AdminController::class, 'viewOrders'])->name('admin.vieworders');
    Route::post('/change_order_status/{id}', [AdminController::class, 'changeOrderStatus'])->name('admin.change_order_status');
   Route::get('/download_pdf/{id}',[AdminController::class,'DownloadPDF'])->name('admin.downloadpdf');
});

require __DIR__.'/auth.php';
