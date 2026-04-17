@extends('admin.maindesign')
@section('add_category')
<div class="container-fluid">
    @if(session()->has('category_msg'))
    <div class="alert alert-success">
        {{ session('category_msg') }}
    </div>
    @endif
    <form method="post" action="{{ route('admin.postaddcategory') }}">
        @csrf
        <div class="form-group">
            <label for="name">Category Name</label>
            <input type="text" name="category" placeholder=" enter category" class="form-control">
            <input type="submit" value="Add Category">
        </div>
    </form>

</div>
@endsection