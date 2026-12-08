@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h1>Welcome to Online Store</h1>
        <p>Your one-stop shop for electronics.</p>
        <a href="{{ route('products.index') }}" class="btn btn-success">Browse Products</a>
    </div>
@endsection
