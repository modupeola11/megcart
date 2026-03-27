<base href="/public">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Megcart</title>
    <link href="asset/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="asset/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="icon" href="asset/images/logo1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Madimi+One&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">


    <script src="asset/js/script.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <style>
      .navbar-nav .nav-link{
        color: black;
        font-weight: 900;
        font-family: "Nunito";
        font-size: 15px;
      }

      h1{
        animation-duration: 4s;
        animation-iteration-count: 3;
      }
    </style>
</head>
<body class="bg-white">

@php
      $category= App\Models\Category::limit(4)->get();
      use Illuminate\Support\Str;
@endphp
<div class="container-fluid">
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: white; padding: 10px 10px; height: 60px; position: sticky; top: 0px; z-index:10">
  <div class="container">
    <a class="navbar-brand" href="/" style="background-color: white"><img src="asset/images/logo1.png"style="width: 100px; height: auto"  alt=""></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo02" style="position: relative; z-index: 10; background-color: white; padding-left: 5px">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
      <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">New deal</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/all_product">Products</a>
        </li>
        <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="/track">Track orders</a>
        </li>
        <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="/cart">Cart</a>
        </li>
        <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="/saved">Saved items</a>
        </li>
        <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="/seller/login">Seller</a>
        </li>
        
      </ul>
      <div class="d-flex align-items-center">
         <form class="d-flex" method="GET" action="/product-search">
          <input type="text" name="product" class="form-control me-2" placeholder="Search...">
          <button class="btn" type="submit">
            <i class="fa fa-search"></i>
          </button>
        </form>
      </div>

      <!-- Include Bootstrap CSS and JS for this to work -->
       <ul class="navbar-nav mr-auto mb-2 mb-lg-0">
        @if(Auth::guard("user")->user())
        <div class="dropdown">
          <a class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
           style="text-decoration: none; color: black; font-family: nunito; font-size: 14px; font-weight: 700">
            {!! Str::limit(Auth::guard('user')->user()->name, 7, ' ...') !!}
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/user/home">Dashboard</a></li>
            <li><a class="dropdown-item" href="/wallet">Wallet</a></li>
            <!--<li><a class="dropdown-item" href="#">Saved item</a></li>-->
          </ul>
        </div>
          <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/logout" style="font-size: 12px; font-weight: 900px">
            Logout
          </a>
        @else
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/user/login"><i class="fa fa-user-circle-o" style="font-size:36px"></i></a>
        </li>
        @endif
      </ul>

    </div>
  </div>
</nav>
</div>