@extends('Component.NavigationBar')

@section('doc_title', 'Home Page')

@section('home', 'active')

@section('body')

<div class="d-flex justify-content-center flex-wrap p-4">
    @foreach ($products as $product)

    <div class="card m-2" style="width: 18rem;">
        <a id="shopHeader" href="/tokojedia/{{$userid}}/shop/{{$product->ShopID}}" class="card-header bg-green d-flex justify-content-start align-items-center">
            <img src="{{$product->shop->ShopImageUrl !== null ? url('/storage/'.$product->shop->ShopImageUrl) : asset('assets/default_logo.png')}}" class="logo-frame" height="50px" alt="...">
            <div class="main-font mx-4 white-color">{{$product->shop->ShopName}}</div>
        </a>
        <a href="/tokojedia/{{$userid}}/product/{{$product->ProductID}}">
            <img src="{{url('/storage/'.$product->ProductImageUrl)}}" class="card-img-top bg-light p-3" alt="...">
        </a>
        <div class="card-footer d-flex flex-column bg-light" style="height: 100%">
            <h5 class="card-title fw-bold main-font">{{$product->ProductName}}</h5>
            <h5 class="card-title primary-color main-font">Rp. {{$product->ProductPrice}},-</h5>
            <p class="card-text main-font">{{$product->ProductDescription}}</p>
        </div>
    </div>

    @endforeach

</div>
<div class="d-flex justify-content-center pagination">
    {{$products->links()}}
</div>

@endsection
