@extends('Component.NavigationBar')

@section('doc_title', 'Profile Page')

@section('profile', 'active')

@section('body')

    <div class="card m-4">
        <div class="card-header main-font bg-green white-color">
            Profile Info
        </div>
        <div class="row g-0">
            <div class="col-md-2 align-self-center p-4">
                <img src="{{asset('assets/User Icon.png')}}" class="rounded-start" alt="..." height="200px">
            </div>
            <div class="col-md-7 align-self-center p-2">
                <div class="main-font fw-bold fs-2 primary-color">{{$user->Username}}</div>
                <div class="d-flex mb-4">
                    <div class="main-font">{{$user->UserEmail}}</div>
                    <div class="main-font mx-4">+62-{{$user->UserPhoneNumber}}</div>
                </div>

                <form method="POST" action={{ URL::route('logic.address', ['id'=>$userid]) }}>
                    @csrf
                    @method('PATCH')

                <div class="main-font mb-2 fw-bold">Home Address
                    <button type="submit" class="btn btn-primary mx-4 main-font">Update Address</button>
                </div>
                    <div class="w-100">
                        <textarea name="inputHomeAddress" class="form-control grey-color fst-italic {{$user->UserHomeAddress != null ? "text" : "text-danger"}} " id="inputHomeAddress" style="height: 100px">{{$user->UserHomeAddress != null ? $user->UserHomeAddress : "Not set"}}</textarea>
                    </div>
                </form>
            </div>
            <div class="col-md-3 align-self-start mt-4 d-flex flex-column">
                <div class="align-self-end me-4">
                    <a class="btn btn-secondary main-font" href="/">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card m-4">
        <div class="card-header main-font bg-green white-color">
            @if($shop == null)
            Want to sell your own product?
            @else
            {{-- My Shop --}}

            <div class="align-items-center p-1 d-flex">
                <img src="{{$shop->ShopImageUrl !== null ? url('/storage/'.$shop->ShopImageUrl) : asset('assets/default_logo.png')}}" class="logo-frame" alt="..." height="50px">
                <div class="main-font ms-2 fs-6 white-color">{{$shop->ShopName}}</div>
                <a href="/tokojedia/{{$userid}}/manageProduct" class="btn btn-light primary-color align-self-center ms-4 fs-6 main-font">Manage Shop</a>
            </div>


            @endif
        </div>

        @if ($shop == null)

            <form method="POST" action="{{URL::route('logic.createShop', ['userid'=> $userid])}}" enctype="multipart/form-data" class="p-4 w-100">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label for="inputShopName">Shop Name </label>
                        <input name="inputShopName" type="text" class="form-control" placeholder="shop name" style="max-width: 200px">
                    </div>

                    <div class="col-md-4">
                        <label for="inputShopImage">Shop Image </label>
                        <input name="inputShopImage" type="file" class="form-control" style="max-width: 400px">
                    </div>

                    <div class="col-md-3 align-self-end">
                        @if ($errors->any())
                            <div class="text-danger">{{$errors->first()}}</div>
                        @endif
                    </div>

                    <div class="col-md-2 align-self-end">
                        <button type="submit" class="btn btn-success ">Open My Shop</button>
                    </div>
                </div>
            </form>

        @else


        @endif
    </div>



@endsection
