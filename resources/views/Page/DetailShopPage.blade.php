@extends('Component.HeaderManageProduct')

@section('btnBack')
    <a href="/tokojedia/{{$userid}}/home" class=" btn btn-outline-success align-self-center mx-4 my-4 fs-6">Back to Home</a>
@endsection

@section('content')
<div class="d-flex justify-content-center flex-wrap p-4">
    @foreach ($products as $product)

    <div class="card m-2" style="width: 18rem;">
        <a href="/tokojedia/{{$userid}}/product/{{$product->ProductID}}">
            <img src="{{url('/storage/'.$product->ProductImageUrl)}}" class="card-img-top bg-light p-3" alt="...">
        </a>
        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold main-font">{{$product->ProductName}}</h5>
            <h5 class="card-title primary-color main-font">Rp. {{$product->ProductPrice}},-</h5>
            <p class="card-text">{{$product->ProductDescription}}</p>
        </div>
    </div>

    @endforeach

</div>
<div class="d-flex justify-content-center pagination">
    {{$products->links()}}
</div>

@endsection


