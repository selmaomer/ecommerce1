@extends('front.app')
@section('content')
    <div class="container">
        <div class="row">
            <h2>Products Page</h2>
            @foreach($products as $product)
                <div class="col-4 mb-4">
                    <div class="card" style="width: 18rem;">
                        <img class="card-img-top" src="{{ $product->image }}" alt="..">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text">{{ \Str::limit($product->description, 20) }}</p>
                            <a href="{{ url('products/' . $product->id) }}" class="btn btn-primary">View Product</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
