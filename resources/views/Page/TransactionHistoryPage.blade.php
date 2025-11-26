@extends('Component.NavigationBar')

@section('doc_title', 'Profile Page')

@section('transHistory', 'active')

@section('body')

    <div class="main-container">

        <div class="d-flex align-items-center justify-content-start mt-4 ms-4 ps-2">
            {{$transactions->links()}}
        </div>

        <div class="d-flex p-4">

            @foreach ($transactions as $transaction)

                <div class="card w-50 mx-2">
                    <div class="card-header bg-green">
                        <div class="d-flex justify-content-between" >
                            <div class="main-font fs-2 white-color">{{$transaction->TransactionDate}}</div>
                            <div class="main-font fs-2 white-color">to {{Str::substr($transaction->TransactionAddress, 0, 20)}}
                                @if (Str::length($transaction->TransactionAddress) > 20)
                                    ...
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="main-font fs-4 fw-bold"> Product Detail</div>
                        @foreach ($transaction->transactionDetail as $detail)
                            <div class="card mb-4" >
                                <div class="row g-0">
                                    <div class="col-3 border-end d-flex align-items-center justify-content-center" >
                                        <img src="{{url('/storage/'.$detail->product->ProductImageUrl)}}" class="rounded-start" style="max-height: 100px">
                                    </div>
                                    <div class="col-9">
                                        <div class="card-body">
                                            <p class="card-title fw-bold main-font fs-5">{{$detail->product->ProductName}}</p>
                                            <p class="card-title main-font fw-semibold fs-6 primary-color">Rp. {{$detail->product->ProductPrice}},-</p>
                                        </div>

                                        <div class="card-footer bg-light d-flex">
                                            <div class="card-title main-font fw-semibold fs-6 primary-color">Quantity: {{$detail->Quantity}} item(s)</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@endsection
