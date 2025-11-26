@extends('Component.NavigationBar')

@section('doc_title', 'Product Detail')

@section('body')

    <div class="main-container d-flex" >

        <div class="card border-green bw-3 m-4 align-items-center justify-content-center shadow-sm p-4" style="width: 500px; height:500px">
            <img  style="max-width: 400px; max-height: 350px" src="{{url('/storage/'.$product->ProductImageUrl)}}" alt="">
        </div>

        <div class="card border-green bw-3 my-4 mx-2 shadow-sm">
            <div class="card-header border-green bg-light p-2">
                <p class="card-title fw-bold main-font fs-1">{{$product->ProductName}}</p>
                <p class="card-title main-font fw-bold fs-1 primary-color">Rp. {{$product->ProductPrice}},-</p>
            </div>

            <div class="card-body p-2" style="width: 400px">
                <p class="card-text fs-4 fw-semibold main-font">Description</p>
                <p class="card-text main-font">{{$product->ProductDescription}}</p>
            </div>
        </div>

        <div class="card border-green bw-3 m-4" style="height: 280px">

            <form method="POST" class="card-body">
                @csrf
                <div class="d-flex align-items-center">
                    <label for="inputQuantity" class="main-font primary-color fw-bold fs-4">Quantity: </label>
                    <input class="form-control mx-2" type="number" name="inputQuantity" id="inputQuantity">
                </div>

                <div class="mt-3 d-flex justify-content-end me-2">
                    <p class="main-font text-primary">Total Stock: {{$product->ProductStock}} left</p>
                </div>


                <div class="mt-2">
                    <button formaction="{{route('logicTransaction.addCart', ['productid' => $product->ProductID, 'userid' => $userid])}}"  type="submit" class="btn btn-outline-success w-100 my-2 main-font">Add to Cart</button>
                    <input type="hidden" name="productid" value="{{$product->ProductID}}">
                    <button formaction="/tokojedia/{{$userid}}/order" class="btn btn-success w-100 my-2 main-font">Order Now</button>
                </div>

                @if ($errors->any())
                    <div class="d-flex justify-content-center mt-2">
                        <div class="text-danger main-font">{{$errors->first()}}</div>
                    </div>
                @else
                    <br>
                @endif

            </form>
        </div>

    </div>

@endsection
