@extends('Component.Header')

@section('doc_title', 'Manage Product')

@section('body')

<nav class="navbar navbar-expand-lg bg-light bottom-shadow">


    <div style="width: 15%">
        @yield('btnBack')
    </div>
    <div class="d-flex align-items-center justify-content-center" style="width: 70%">
        <img id="shopImage" src="{{$shop->ShopImageUrl !== null ? url('/storage/'.$shop->ShopImageUrl) : asset('assets/default_logo.png')}}" class="" alt="..." height="70px">
        <div id="shopName" class="main-font fs-4 fw-bold ms-4 primary-color"> {{$shop->ShopName}}</div>
    </div>

    <div style="width: 15%">
        @yield('btnCreate')
    </div>
</nav>

@yield('content')

@endsection
