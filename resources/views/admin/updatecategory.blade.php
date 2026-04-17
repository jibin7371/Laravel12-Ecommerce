@extends('admin.maindesign')
<base href="/public">
@section('update_category')
<div class="container-fluid">
    @if(session()->has('category_msg'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle mr-2"></i>
        {{ session('category_msg') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&​times;</span>
        </button>
    </div>
    @endif
    <form method="post" action="{{ route('admin.postupdatecategory', ['id' => $category->id]) }}">
        @csrf
        <div class="form-group">
            <label for="category">Category Name</label>
            <input type="text" name="category" id="category" value="{{ $category->category }}" placeholder=" enter category" class="form-control">
            <input type="submit" value="Update Category">
        </div>
    </form>

</div>
@endsection