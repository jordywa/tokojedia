@extends('Component.HeaderManageProduct')

@section('btnBack')
    <a href="/tokojedia/{{$userid}}/manageProduct" class=" btn btn-outline-success align-self-center mx-4 my-4 fs-6">Back</a>
@endsection

@section('content')
<div class="d-flex flex-column align-items-center mt-4 mb-4">

    <form method="POST" enctype="multipart/form-data" @yield('action_field') class="card d-flex flex-column align-items-center p-4" style="width: 400px">
        @csrf
        @yield('method_field')

            <div class="mb-3 w-100">
                <label for="inputProductName" class="form-label">Product Name</label>
                <input name="inputProductName" type="text" class="form-control" id="inputProductName" placeholder="" @yield('value_name')>
            </div>

            <div class="mb-3 w-100">
                <label for="inputProductPrice" class="form-label">Product Price</label>
                <div class="input-group">
                    <span class="input-group-text" id="basic-addon1">Rp. </span>
                    <input name="inputProductPrice" type="text" class="form-control" id="inputProductPrice" @yield('value_price')>
                </div>
            </div>

            <div class="mb-3 w-100">
                <label for="inputProductStock" class="form-label">Product Stock </label>
                <input name="inputProductStock" type="text" class="form-control" id="inputProductStock" placeholder="" @yield('value_stock')>
            </div>

            <div class="mb-3 w-100">
                <label for="inputProductImage" class="form-label">Product Image</label>
                <input name="inputProductImage" type="file" class="form-control" id="inputProductImage" placeholder="" @yield('value_image')>
            </div>

            <div class="mb-3 w-100">
                <label for="inputProductDescription">Product Description</label>
                <textarea name="inputProductDescription" class="form-control mt-2" placeholder="" id="inputProductDescription" style="height: 100px">@yield('value_description')</textarea>
            </div>

            @if ($errors->any())
                <p class="text-danger">{{$errors->first()}}</p>
            @endif

            <button type="submit" class="btn @yield('btnStyle') mt-4 main-font">@yield('btnSubmit')</button>
    </form>
</div>
@endsection
