@extends('admin.maindesign')
@section('update_product')
<div class="container-fluid">
    @if(session()->has('product_msg'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle mr-2"></i>
        {{ session('product_msg') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&​times;</span>
        </button>
    </div>
    @endif
    <form method="post" action="{{ route('admin.postupdateproduct', ['id' => $product->id]) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <input type="text" name="product_title" value="{{ $product->product_title }}" placeholder=" enter product title" class="form-control"><br>
            <textarea name="product_description" placeholder=" enter description" class="form-control">
                {{ $product->product_description }}
            </textarea><br>
                <select name="product_category" class="form-control">
                    <option value="{{ $product->product_category }}">{{ $product->product_category }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->category }}">{{ $category->category }}</option>
                    @endforeach
            </select><br>
            <label for="product_image">Current Image:</label>
            <br>
            <img src="{{ asset('products/' . $product->product_image) }}" alt="{{ $product->product_title }}" style="width: 100px; height: 100px;">
            <br>
            <label for="product_image">New Image:</label>
            <br>
            <input type="file" name="product_image" value="{{ $product->product_image }}" placeholder=" enter product image" class="form-control"><br>
            <input type="number" name="product_price" value="{{ $product->product_price }}" placeholder=" enter product price" class="form-control"><br>
            <input type="number" name="product_quantity" value="{{ $product->product_quantity }}" placeholder=" enter product quantity" class="form-control"><br>
            <input type="submit" name="update_product" value="Update Product">
        </div>
    </form>

</div>
@endsection