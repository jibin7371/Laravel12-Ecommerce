@extends('admin.maindesign')

@section('view_product')

@if(session('product_msg'))
<div class="alert alert-success">
    {{ session('product_msg') }}
</div>
@endif
<div class="search-panel d-flex justify-content-end">
    <form id="searchForm" action="{{ route('admin.searchproduct') }}" method="post">
        @csrf
        <div class="form-group d-flex align-items-center">
            <input type="search" class="border border-danger border-2 p-2" name="search" placeholder="searching for...">
            <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Search</button>
        </div>
    </form>
</div>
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
                                    <th>Product Description</th>
                                    <th>Product Quantity</th>
                                    <th>Product Category</th>
                                    <th>Product Image</th>
                                    <th>Product Price</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->product_title }}</td>
                                    <td>{{ Str::limit($product->product_description, 50) }}</td> <!-- limit the description to 50 characters -->
                                    <td>{{ $product->product_quantity }}</td>
                                    <td>{{ $product->product_category }}</td>
                                    <td><img src="{{ asset('products/' . $product->product_image) }}" alt="{{ $product->product_title }}" style="width: 100px; height: 80px;"></td>
                                    <td>{{ $product->product_price }}</td>
                                    <td>{{ $product->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><a class="text-decartion-none text-white" href="{{route('admin.updateproduct', $product->id)}}">
                                                <i class="fa fa-edit"></i> Edit
                                            </a></button>
                                        <button class="btn btn-sm btn-danger"><a class="text-decaration-none text-white"
                                                onclick="return confirm('Are you sure you want to delete this product?')" href="{{route('admin.deleteproduct', $product->id)}}">
                                                <i class="fa fa-trash"></i> Delete
                                            </a></button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No products found</td>
                                </tr>
                                @endforelse

                                {{ $products->links() }}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection