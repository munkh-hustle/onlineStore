@extends('layouts.app')

@section('content')
    <h2 class="text-center mb-4">{{ $product['name'] }} - Product information</h2>
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $product['image'] }}" class="img-fluid" alt="{{ $product['name'] }}">
        </div>
        <div class="col-md-8">
            <h4>{{ $product['name'] }} (${{ $product['price'] }})</h4>
            <p>{{ $product['description'] }}</p>
            <div class="d-flex">
                <input type="number" class="form-control me-2" value="1" style="width: 100px;">
                <button class="btn btn-success">Add to cart</button>
            </div>
        </div>
    </div>
@endsection
