@extends('homedesign')

@section('viewCart_products')
@if(session('cart_msg'))
<div class="alert alert-success">
    {{ session('cart_msg') }}
</div>
@endif
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="h4">Product List</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                            <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Product Image</th>
                                    <th>Product Price</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $price = 0;
                                @endphp
                                @forelse($cartproducts as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->product->product_title }}</td>
                                    <td><img src="{{ asset('products/' . $product->product->product_image) }}" alt="{{ $product->product->product_title }}" style="width: 100px; height: 80px;"></td>
                                    <td>{{ $product->product->product_price }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><a class="text-decartion-none text-white" href="{{ route('admin.deleteproduct', $product->id) }}">
                                                <i class="fa fa-trash"></i> Remove
                                            </a></button>
                                    </td>
                                </tr>
                                @php
                                    $price += $product->product->product_price;
                                @endphp
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No products found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-3 p-3 bg-secondary">
                            <h4 >Total Price: ${{ $price }}</h4>
                        </div>
                        <form method="post" class="form-row mt-5" action="{{ route('confirm_order') }}">
                            @csrf
                            <div class="form-group col-md-12">
                                <label for="receiver_address">Address</label>
                                <textarea class="form-control" id="receiver_address" name="receiver_address"></textarea>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="receiver_phone">Phone</label>
                                <input type="text" class="form-control" id="receiver_phone" name="receiver_phone">
                            </div>
                            <button type="submit" class="btn btn-primary mb-2">Submit</button>
                        </form>
                         <button class="btn btn-outline-danger btn-block wishlist">
                                    <a class="text-decoration-none" href="{{ route('stripe', $price) }}">
                                        <i class="fa fa-heart mr-2"></i>Pay Now
                                    </a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection