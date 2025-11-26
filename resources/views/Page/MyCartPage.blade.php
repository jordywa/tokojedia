@extends('Component.NavigationBar')

@section('doc_title', 'Profile Page')

@section('mycart', 'active')

@section('body')


    @if ($cartDetails[0] === null)
    <div class="p-4">
        <div class="card align-items-center justify-content-center bg-light" style="width: 100%" >
            <div class="card-body main-font grey-color">
                no item yet..
            </div>
        </div>
    </div>

    @else
    <form method="POST" action="/tokojedia/{{$userid}}/order"  >
    @csrf

    <div class="detail-container p-4 d-flex flex-wrap align-items-center">
        @foreach ($cartDetails as $cartDetail)
            <div style="width: 50%;">
                <div class="card m-3" >
                    <div class="row g-0">
                    <div class="col-1 d-flex align-items-center justify-content-center">
                        <input type="checkbox" checked="true" class="form-check-input" name="{{"selectedProduct_".$loop->index}}">
                    </div>
                    <div class="col-4 border-start border-end d-flex align-items-center justify-content-center" >
                        <img src="{{url('/storage/'.$cartDetail->product->ProductImageUrl)}}" class="rounded-start" style="max-height: 100px">
                    </div>
                    <div class="col-7">
                        <div class="card-body">
                            <div class="row g-0">
                                <div class="col-9">
                                    <p class="card-title fw-bold main-font fs-6">{{$cartDetail->product->ProductName}}</p>
                                </div>
                                <div class="col-2 align-self-start">
                                    <input type="hidden" value="{{$cartDetail->ProductID}}" name="deleteid">

                                    <Button formmethod="POST" formaction="{{route('logicTransaction.removeCart', ['productid' => $cartDetail->ProductID, 'userid' => $userid])}}" class="btn btn-danger main-font mx-2" style="font-size: 12px; padding: 4px;" type="submit">Remove</Button>
                                </div>
                            </div>
                            <p class="card-title main-font fw-bold fs-6 primary-color">Rp. {{$cartDetail->product->ProductPrice}},-</p>
                            <div class="card-title main-font fw-bold fs-6 text-primary">{{$cartDetail->product->ProductStock}} Left</div>
                        </div>

                        <div class="card-footer bg-light d-flex">
                            <label for="inputQuantity" class="main-font primary-color fw-bold fs-6">Quantity: </label>
                            <input class="form-control mx-2" type="number" name="{{"inputQuantity_".$loop->index}}" id="inputQuantity" style="width: 30%; height: 25px; font-size: 12px" value="{{$cartDetail->Quantity}}">
                        </div>
                    </div>
                    </div>
                    <input type="hidden" name="{{"productID_".$loop->index}}" value="{{$cartDetail->ProductID}}">
                    <input type="hidden" name="productsId[]" value="{{$cartDetail->ProductID}}">
                </div>
            </div>
        @endforeach

    </div>

    @if ($errors->any())
        <div class="d-flex justify-content-center mb-4">
            <div class="text-danger main-font">{{$errors->first()}}</div>
        </div>

    @else
        <br>
        <br>
    @endif

    <div class="d-flex align-items-center justify-content-center">
        {{$cartDetails->links()}}
    </div>

    <div class="d-flex align-items-center justify-content-center">
        <Button type="submit" class="btn btn-success" style="width: 200px">Order</Button>
    </div>

    </form>
    @endif

@endsection
