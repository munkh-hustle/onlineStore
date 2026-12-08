<?php

use Illuminate\Support\Facades\Route;

$products = [
    ['id' => 1, 'name' => 'TV', 'price' => 500, 'image' => 'https://via.placeholder.com/300x200?text=TV', 'description' => 'A modern smart TV.'],
    ['id' => 2, 'name' => 'iPhone', 'price' => 999, 'image' => 'https://via.placeholder.com/300x200?text=iPhone', 'description' => 'Latest iPhone model.'],
    ['id' => 3, 'name' => 'Chromecast', 'price' => 30, 'image' => 'https://via.placeholder.com/300x200?text=Chromecast', 'description' => 'Stream content from your device to the largest screen in the room with Google Chromecast. It plugs into any television with an HDMI port, making it easy to cast images and audio to a format everyone can enjoy. Google Chromecast works with a variety of laptops.'],
    ['id' => 4, 'name' => 'Glasses', 'price' => 100, 'image' => 'https://via.placeholder.com/300x200?text=Glasses', 'description' => 'Stylish eyewear.'],
];

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () use ($products) {
    return view('products.index', ['products' => $products]);
})->name('products.index');

Route::get('/products/{id}', function ($id) use ($products) {
    $product = collect($products)->firstWhere('id', (int) $id);
    abort_if(!$product, 404);
    return view('products.show', ['product' => $product]);
})->name('products.show');
