@extends('Component.NavigationBar')

@section('doc_title', 'Order Page')

@section('body')

    <form enctype="multipart/form-data" method="POST" action="{{route('logicTransaction.createTransaction', ['userid'=>$userid])}}">
    <div class="main-container d-flex">


        <div class="products-container" style="width: 50%;">

        @if ($product !== null)
            <div class="card m-3" >
                <div class="row g-0">
                    <div class="col-3 border-start border-end d-flex align-items-center justify-content-center" >
                        <img src="{{url('/storage/'.$product->ProductImageUrl)}}" class="rounded-start" style="max-height: 100px">
                    </div>
                    <div class="col-9">
                        <div class="card-body">
                            <p class="card-title fw-bold main-font fs-5">{{$product->ProductName}}</p>
                            <p class="card-title main-font fw-semibold fs-6 primary-color">Rp. {{$product->ProductPrice}},-</p>
                        </div>

                        <div class="card-footer bg-light d-flex">
                            <div class="card-title main-font fw-semibold fs-6 primary-color">Quantity: {{$quantity}} item(s)</div>
                        </div>
                    </div>
                </div>
            </div>


        @else


        @foreach ($cartDetails as $cartDetail)
            <div class="card m-3" >
                <div class="row g-0">
                    <div class="col-3 border-start border-end d-flex align-items-center justify-content-center" >
                        <img src="{{url('/storage/'.$cartDetail->product->ProductImageUrl)}}" class="rounded-start" style="max-height: 100px">
                    </div>
                    <div class="col-9">
                        <div class="card-body">
                            <p class="card-title fw-bold main-font fs-5">{{$cartDetail->product->ProductName}}</p>
                            <p class="card-title main-font fw-semibold fs-6 primary-color">Rp. {{$cartDetail->product->ProductPrice}},-</p>
                        </div>

                        <div class="card-footer bg-light d-flex">
                            <div class="card-title main-font fw-semibold fs-6 primary-color">Quantity: {{$cartDetail->Quantity}} item(s)</div>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" value="{{$cartDetail->ProductID}}" name="{{"productID_".$loop->index}}">
        @endforeach

        @endif

        </div>

        <div class="order-container card m-3 position-sticky" style="height: 320px; width: 45%; top:100px">
                <div class="card-header bg-light">
                    <div class="main-font fs-4 fw-bold primary-color">Total Price: Rp. {{$totalPrice}},-</div>
                </div>

                <div class="card-body">
                    @csrf
                    <div class="input-group d-flex flex-column">
                        <label for="inputOrderAddress" class="main-font fw-bold fs-6 mb-2">Order Address: </label>
                        <div class="w-100">
                            <textarea name="inputOrderAddress" class="form-control grey-color fst-italic" id="inputOrderAddress" style="height: 100px">{{$user->UserHomeAddress != null ? $user->UserHomeAddress : ""}}</textarea>
                        </div>
                    </div>
                </div>

                @if ($product !== null)

                    <input type="hidden" name="productid" value="{{$product->ProductID}}">
                    <input type="hidden" name="quantity" value="{{$quantity}}">
                @endif

                <div class="d-flex justify-content-center mb-3 ">
                    <div class="text-danger main-font">{{$errorMsg}}</div>
                </div>

                <div class="card-footer" style="background: transparent">
                    <div class="d-flex justify-content-center align-items-center">
                        <button type="submit" class="btn btn-success my-1 main-font" style="width: 200px">Order</button>
                    </div>
                </div>


            </div>

        </div>
    </form>

@endsection
