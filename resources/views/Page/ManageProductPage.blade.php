@extends('Component.HeaderManageProduct')

@section('btnBack')
    <a href="/tokojedia/{{$userid}}/profile" class=" btn btn-outline-success align-self-center mx-4 my-4 fs-6">Back to Profile</a>
@endsection

@section('btnCreate')
    <a href="/tokojedia/{{$userid}}/createProduct/{{$shop->ShopID}}" class=" btn btn-success align-self-center mx-4 my-4 fs-6">Create Product</a>

@endsection

@section('content')
<div class="d-flex justify-content-center flex-wrap p-4">
    @foreach ($products as $product)

    <div class="card m-2" style="width: 18rem;">
        <img src="{{url('/storage/'.$product->ProductImageUrl)}}" class="card-header bg-light p-3" alt="...">
        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold main-font">{{$product->ProductName}}</h5>
            <h5 class="card-title primary-color main-font">Rp. {{$product->ProductPrice}},-</h5>
            <p class="card-text">{{$product->ProductDescription}}</p>
        </div>
        <div class="card-footer bg-light d-flex justify-content-end">
            <a href="/tokojedia/{{$userid}}/updateProduct/{{$product->ShopID}}/{{$product->ProductID}}" class="btn btn-primary me-2">Update</a>
            <form method="POST" action="{{route('logicProduct.delete', ['productid' => $product->ProductID])}}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger me-2">Delete</button>
            </form>
        </div>
    </div>

    @endforeach

</div>
<div class="d-flex justify-content-center pagination">
    {{$products->links()}}
</div>

@endsection


