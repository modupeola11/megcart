<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Megcart</title>
    <link href="asset/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="asset/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="icon" href="asset/images/logo1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />


    <script src="asset/js/script.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <style>
      .navbar-nav .nav-link{
        color: black;
        font-weight: 600;
        font-family: sans;
        font-size: 15px;
      }

      h1{
        animation-duration: 4s;
        animation-iteration-count: 3;
      }
    </style>
</head>
<body class="bg-light">
  <!-- <div class="container-fluid card bg-white" style="width: 100vw; height: 10vh; background-color: black; border: none">
    <div class="row">
      <div class="col-md-12" style="background-image:url('asset/images/banner/up.png'); background-size: cover; background-position: center">
        <center><h1 style="text-spacing: 10px; color: white; font-family: calibri" class="animate__animated animate__zoomInUp">
          Megcart Market Place 
        </h1></center>
      </div>
  </div>
</div> -->

@php
      if(Auth::check()){
        $quantity= App\Models\Cart::where('user_id', Auth::guard('user')->user()->id)->get();
      }
      $category= App\Models\Category::limit(4)->get();
@endphp
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: white; padding: 10px 10px 10px 10px; height: 60px; box-shadow: 5px 5px 5px rgba(0,0,0, 0.2); position: sticky; top: 0px; z-index:10">
  <div class="container">
    <a class="navbar-brand" href="#" style="background-color: white"><img src="asset/images/logo1.png"style="width: 100px; height: auto"  alt=""></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo02" style="position: relative; z-index: 10; background-color: white; padding-left: 5px">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
      <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Home</a>
        </li>
        @foreach($category as $cat)
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{url('/product', $cat->product_category)}}">{{$cat->product_category}}</a>
        </li>
        @endforeach
        <li class="nav-item">
          <a class="nav-link" href="/seller/login">Seller</a>
        </li>
        <li class="nav-item">
           <a class="nav-link active" aria-current="page" href="#">Help</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/cart" tabindex="-1">
          <i class="fa fa-shopping-cart" style="font-size:24px"></i>
          @if(Auth::check())
            <sup style="color: red"><sup style="font-size: 15px"><b>{{$quantity->sum('product_quantity')}}</b></sup></sup>
          @else
          <sup style="color: red"><sup style="font-size: 15px"><b></b></sup></sup>
          @endif
          </a>
        </li>
        
      </ul>
      <form class="d-flex" method="GET" action="/product-search">
        <input class="form-control me-2" name="product" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>

      <ul class="navbar-nav mr-auto mb-2 mb-lg-0">
        <li class="nav-item">
          @if(!auth()->check())
          <a class="nav-link active" aria-current="page" href="/user/login"><i class="fa fa-user-circle-o" style="font-size:36px"></i></a>
         
          @elseif(auth()->check())
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="dropdown-item">
              <a  href="{{ route('logout') }}"  class="nav-link-active" style="color: black; font-size: 14px; font-weight: 800; font-family: calibri" onclick="event.preventDefault();
                          this.closest('form').submit(); " role="button">
                  <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                  Logout
              </a>
            </div>
          </form>
          @endif
        </li>
      </ul>

    </div>
  </div>
</nav><br>