@extends('homedesign')
<base href="/public">
@section('stripe_view')


<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card mt-5">
                <h3 class="card-header p-3">Laravel 12 Stripe Payment Gateway Integration Example </h3>
                <div class="card-body">

                    @session('success')
                        <div class="alert alert-success" role="alert"> 
                            {{ $value }}
                        </div>
                    @endsession
          
                    <form id='checkout-form' method='post' action="{{ route('stripe.post') }}">   
                        @csrf    
                        <strong>Name:</strong>
                        <input type="input" class="form-control" name="name" placeholder="Enter Name" required>

                        <strong>Address:</strong>
                        <textarea class="form-control" id="receiver_address" name="receiver_address" required></textarea>

                        <strong>Contact NO:</strong>
                        <input type="text" class="form-control" id="receiver_phone" name="receiver_phone" required>

                        <input type='hidden' name='stripeToken' id='stripe-token-id'>                              
                        <br>
                        <div id="card-element" class="form-control" ></div>
                        <button 
                            id='pay-btn'
                            class="btn btn-success mt-3"
                            type="button"
                            style="margin-top: 20px; width: 100%;padding: 7px;"
                            onclick="createToken()">$ {{$totalPrice}}
                        </button>
                    <form>
                </div>
            </div>
        </div>
    </div> 
</div>


@endsection
      
     


