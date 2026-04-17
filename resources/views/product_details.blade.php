@extends('homedesign')
<base href="/public">
@section('product_details')

@if(session('cart_msg'))
<div class="alert alert-success">
    {{ session('cart_msg') }}
</div>
@endif


<!-- product details section -->
<section class="product_details_section layout_padding">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6">
                <div class="product_image_box">
                    <img src="{{ $product->product_image ? asset('products/' . $product->product_image) : asset('frond_end/images/p1.png') }}" 
                         alt="{{ $product->product_title }}" 
                         class="img-fluid rounded shadow">
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-md-6">
                <div class="product_info">
                    <h2 class="product_title">{{ $product->product_title }}</h2>
                    
                    <div class="product_price mb-3">
                        <h3 class="text-primary">${{ number_format($product->product_price, 2) }}</h3>
                    </div>
                    
                    <div class="product_category mb-3">
                        <span class="badge badge-info">{{ $product->product_category }}</span>
                    </div>
                    
                    <div class="product_quantity mb-3">
                        <label class="font-weight-bold">Available Quantity:</label>
                        <span class="ml-2">{{ $product->product_quantity }} units</span>
                    </div>
                    
                    <div class="product_description mb-4">
                        <h5>Description</h5>
                        <p class="text-muted">{{ $product->product_description }}</p>
                    </div>
                    
                    <div class="product_actions">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <button class="btn btn-primary btn-block add-to-cart">
                                    <a class="text-white text-decoration-none" href="{{ route('add_to_cart', $product->id) }}">
                                        <i class="fa fa-shopping-cart mr-2"></i>Add to Cart
                                    </a>
                                </button>
                            </div>
                            <div class="col-md-6 mb-2">
                                <button class="btn btn-outline-danger btn-block wishlist">
                                    <a class="text-decoration-none" href="{{ route('stripe', $product->product_price) }}">
                                        <i class="fa fa-heart mr-2"></i>Pay Now
                                    </a>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product_meta mt-4">
                        <hr>
                        <small class="text-muted">
                            <i class="fa fa-calendar mr-1"></i>
                            Added on: {{ $product->created_at->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Information -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Product ID:</strong></td>
                                        <td>{{ $product->id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Category:</strong></td>
                                        <td>{{ $product->product_category }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Availability:</strong></td>
                                        <td>
                                            @if($product->product_quantity > 0)
                                                <span class="text-success">In Stock</span>
                                            @else
                                                <span class="text-danger">Out of Stock</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Last Updated:</strong></td>
                                        <td>{{ $product->updated_at->format('M d, Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Back to Shop Button -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left mr-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.product_details_section {
    padding: 80px 0;
}

.product_image_box {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
}

.product_image_box img {
    transition: transform 0.3s ease;
    width: 100%;
    height: auto;
    object-fit: cover;
}

.product_image_box:hover img {
    transform: scale(1.05);
}

.product_info {
    padding: 20px;
}

.product_title {
    font-size: 2.5rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 20px;
}

.product_price h3 {
    font-size: 2rem;
    font-weight: bold;
}

.product_category .badge {
    font-size: 1rem;
    padding: 8px 15px;
}

.product_description h5 {
    color: #2c3e50;
    font-weight: bold;
    margin-bottom: 15px;
}

.product_description p {
    font-size: 1.1rem;
    line-height: 1.6;
}

.add-to-cart {
    background: linear-gradient(45deg, #007bff, #0056b3);
    border: none;
    padding: 12px 20px;
    font-weight: bold;
    transition: all 0.3s ease;
}

.add-to-cart:hover {
    background: linear-gradient(45deg, #0056b3, #004085);
    transform: translateY(-2px);
}

.wishlist {
    border: 2px solid #dc3545;
    color: #dc3545;
    padding: 12px 20px;
    font-weight: bold;
    transition: all 0.3s ease;
}

.wishlist:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.card {
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.card-header {
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    border-bottom: 2px solid #dee2e6;
    border-radius: 10px 10px 0 0 !important;
}

.table td {
    padding: 12px 15px;
    border: none;
}

.text-success {
    color: #28a745 !important;
    font-weight: bold;
}

.text-danger {
    color: #dc3545 !important;
    font-weight: bold;
}
</style>
@endsection