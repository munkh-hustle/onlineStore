@extends('layouts.app')

@section('content')
    <h2 class="text-center mb-4">Shopping Cart</h2>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (empty($cart))
        <div class="alert alert-info">Your cart is empty. <a href="{{ route('products.index') }}">Browse products</a>.</div>
    @else
        <div class="card">
            <div class="card-header">Products in Cart</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($cart as $item)
                            @php $total += $item['price'] * $item['quantity']; @endphp
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td>${{ $item['price'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
                <strong>Total to pay: ${{ $total }}</strong>
                <div>
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger">Remove all products from Cart</button>
                    </form>

                    @auth
                        <form action="{{ route('orders.store') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-success">Pay</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-success">Pay (log in first)</a>
                    @endauth
                </div>
            </div>
        </div>
    @endif
@endsection