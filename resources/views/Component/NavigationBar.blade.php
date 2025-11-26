<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <link rel="stylesheet" href="/css/main.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <title>@yield('doc_title')</title>

</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light bottom-shadow position-sticky" style="top: 0%; z-index: 5;">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggler" aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarToggler">
            <a href="/tokojedia/{{$userid}}/home" class="navbar-brand">
                <img height="60px" src="{{asset('assets/logo.png')}}" alt="">
            </a>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item mx-2">
                <a class="nav-link @yield('home') main-font" aria-current="page" href="/tokojedia/{{$userid}}/home">Home</a>
              </li>
              <li class="nav-item mx-2">
                <a class="nav-link @yield('mycart') main-font" href="/tokojedia/{{$userid}}/mycart">My Cart</a>
              </li>
              <li class="nav-item mx-2">
                <a class="nav-link @yield('transHistory') main-font" href="/tokojedia/{{$userid}}/transactionHistory">Transaction History</a>
              </li>
              <li class="nav-item mx-2">
                <a class="nav-link @yield('profile') main-font" href="/tokojedia/{{$userid}}/profile">Profile</a>
              </li>
            </ul>
            <form method="POST" action="/tokojedia/{{$userid}}/home/search" class="d-flex mx-6 main-font" role="search">
            @csrf
              <input name="inputSearch" class="form-control me-2 main-font" type="search" placeholder="Search" aria-label="Search">
              <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
          </div>
        </div>
      </nav>

      @yield('body')
</body>
</html>
