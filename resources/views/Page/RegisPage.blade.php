@extends('Component.Header')

@section('doc_title', 'Register Page')


@section('body')

    <div class="m-4">
        <a href="/" class="btn btn-outline-success main-font">Back to Login</a>
    </div>

    <div class="d-flex flex-column align-items-center mt-4 mb-4">
        <p id="title" class="fs-1 fw-bold main-font">Register</p>

        <form method="POST" action="/register" class="card d-flex flex-column align-items-center p-4" style="width: 400px">
            @csrf

                <div class="mb-3 w-100">
                    <label for="inputUsername" class="form-label">Username</label>
                    <input name="inputUsername" type="text" class="form-control" id="inputUsername" placeholder="username">
                </div>

                <div class="mb-3 w-100">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input name="inputEmail" type="email" class="form-control" id="inputEmail" placeholder="email address">
                </div>

                <div class="mb-3 w-100">
                    <label for="inputPassword" class="form-label">Password</label>
                    <input name="inputPassword" type="password" class="form-control" id="inputPassword" placeholder="password">
                </div>

                <div class="mb-3 w-100">
                    <label for="inputPassword_confirmation" class="form-label">Confirm Password</label>
                    <input name="inputPassword_confirmation" type="password" class="form-control" id="inputPassword_confirmation" placeholder="confirm password">
                </div>

                <div class="mb-3 w-100">
                    <label for="inputPhoneNumber" class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text" id="basic-addon1">+62</span>
                        <input name="inputPhoneNumber" type="text" class="form-control" aria-label="Phone Number" aria-describedby="basic-addon1">
                    </div>
                </div>

                <div class="mb-3 w-100">
                    <label for="inputHomeAddress">Home Address [Optional]</label>
                    <textarea name="inputHomeAddress" class="form-control mt-2" placeholder="Input your home address" id="inputHomeAddress" style="height: 100px"></textarea>
                </div>

                @if ($errors->any())
                    <p class="text-danger">{{$errors->first()}}</p>
                @endif

                <button type="submit" class="btn btn-primary mt-4 main-font">Register</button>
        </form>
    </div>

@endsection
