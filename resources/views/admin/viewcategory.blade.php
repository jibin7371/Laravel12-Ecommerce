@extends('admin.maindesign')

@section('view_category')

@if(session('category_msg'))
    <div class="alert alert-success">
        {{ session('category_msg') }}
    </div>
@endif

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="h4">Category List</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category Name</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->category }}</td>
                                    <td>{{ $category->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><a class="text-decartion-none text-white" href="{{ route('admin.editcategory', $category->id) }}">
                                            <i class="fa fa-edit"></i> Edit
                                        </a></button>
                                        <button class="btn btn-sm btn-danger"><a class="text-decaration-none text-white" href="{{ route('admin.deletecategory', $category->id) }}"
                                        onclick="return confirm('Are you sure you want to delete this category?')"
                                        >
                                            <i class="fa fa-trash"></i> Delete
                                        </a></button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No categories found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection