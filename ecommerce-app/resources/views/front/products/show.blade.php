@extends('front.app')

@section('content')
    <div class="container mt-5">
        
        <div class="row">
               <div class="col-8 mx-auto">
                <div class="card mb-5" style="max-width:100%;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ $product->image }}" class="img-fluid rounded-start w-100" alt="..">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->title }}</h5>
                                <p class="card-text">{{ $product->description }}</p>
                                <p class="card-text">
                                        Last updated {{ $product->created_at->diffForHumans() }}
                                </p>
                              </div>
                             </div>
                    </div>
                </div>
            </div>
        </div>
    
    <div class="row">
            <h1>Releated Products</h1>
            @foreach($products as $product)
                <div class="col-4 mb-4">
                    <div class="card" style="width: 18rem;">
                        <img class="card-img-top" src="{{ $product->image }}" alt="Product image">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text">{{\Str::limit( $product->description,40)}}</p>
                            <a href="{{ url('products/' . $product->id) }}" class="btn btn-primary">View Product</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
@endsection


