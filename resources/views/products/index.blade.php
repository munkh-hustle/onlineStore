@extends('layouts.app')

@section('content')
    <h2 class="text-center mb-4">List of products</h2>
    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $product['image'] && !str_starts_with($product['image'], 'http') ? asset('storage/' . $product['image']) : $product['image'] }}" class="card-img-top" alt="{{ $product['name'] }}">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $product['name'] }}</h5>
                        <a href="{{ route('products.show', $product['id']) }}" class="btn btn-success btn-sm">
                            {{ $product['name'] }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection