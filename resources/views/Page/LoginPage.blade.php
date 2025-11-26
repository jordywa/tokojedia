@extends('Component.Header')

@section('doc_title', 'Login Page')


@section('body')

    <div class="d-flex flex-column align-items-center mt-4">
        <p id="title" class="fs-1 fw-bold main-font">Login</p>

        <form method="POST" action="/login" class="card d-flex flex-column align-items-center p-4" style="width: wrap-content">
            @csrf

                <div class="mb-3">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input name="inputEmail" type="email" class="form-control" id="inputEmail" placeholder="email address">
                </div>

                <div class="mb-3">
                    <label for="inputPassword" class="form-label">Password</label>
                    <input name="inputPassword" type="password" class="form-control" id="inputPassword" placeholder="password">
                </div>

                @if ($errors->any())
                    <p class="text-danger">{{$errors->first()}}</p>
                @endif

                <button type="submit" class="btn btn-success mt-4 main-font">Login</button>
                <p class="text-noaccount mt-3 main-font">not have account?</p>
                <a href="/registerPage" class="btn btn-outline-primary main-font">Register</a>

        </form>
    </div>

@endsection
