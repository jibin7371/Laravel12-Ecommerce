@extends('admin.maindesign')
@section('add_product')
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
    <form method="post" action="{{ route('admin.postaddproduct') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <input type="text" name="product_title" placeholder=" enter product title" class="form-control"><br>
            <textarea name="product_description" placeholder=" enter description" class="form-control">

            </textarea><br>
                <select name="product_category" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->category }}">{{ $category->category }}</option>
                    @endforeach
            </select><br>
            <input type="file" name="product_image" placeholder=" enter product image" class="form-control"><br>
            <input type="number" name="product_price" placeholder=" enter product price" class="form-control"><br>
            <input type="number" name="product_quantity" placeholder=" enter product quantity" class="form-control"><br>
            <input type="submit" name="add_product" value="Add Product">
        </div>
    </form>

</div>
@endsection