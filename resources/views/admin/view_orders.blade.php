@extends('admin.maindesign')

@section('view_orders')

@if(session('order_msg'))
    <div class="alert alert-success">
        {{ session('order_msg') }}
    </div>
@endif

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="h4">Order List</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>product Name</th>
                                    <th>product Price</th>
                                    <th>product Image</th>
                                    <th>Customer Name</th>
                                    <th>Order Address</th>
                                    <th>Order Phone</th>
                                    <th>Order Status</th>
                                    <th>Actions</th>
                                    <th>PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->product->product_title }}</td>
                                    <td>{{ $order->product->product_price }}</td>
                                    <td><img src="{{ asset('products/' . $order->product->product_image) }}" alt="{{ $order->product->product_title }}" style="width: 100px; height: 80px;"></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->receiver_address }}</td>
                                    <td>{{ $order->receiver_phone }}</td>
                                    <td>{{ $order->status }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.change_order_status', $order->id) }}" class="d-flex align-items-center gap-2">
                                            @csrf
                                            <div class="form-group mb-0">
                                                <select name="order_status" class="form-select form-select-sm" style="min-width: 140px;">
                                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                        Pending
                                                    </option>
                                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                        Processing
                                                    </option>
                                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                        Shipped
                                                    </option>
                                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                        Delivered
                                                    </option>
                                            </select>
                                            <input  onclick="return confirm('Are you sure you want to update this order status?')" type="submit" value="Update" class="btn btn-sm btn-primary">
                                        </form>
                                    </td>
                                    <td>  <a href="{{ route('admin.downloadpdf',$order->id)}}" class="btn btn-primary" >Download</a>  </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No Orders found</td>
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