@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Order #{{ $order->id }}</h2>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <p class="text-muted">Placed on {{ $order->created_at->format('Y-m-d H:i') }}</p>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? '(deleted product)' }}</td>
                    <td>${{ $item->price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ $item->price * $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th>${{ $order->total }}</th>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('products.index') }}" class="btn btn-primary">Continue shopping</a>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">All orders</a>
@endsection