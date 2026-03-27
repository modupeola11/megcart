@include('product/partials/header')

    @php
        $category1= App\Models\Category::limit(8)->get();
    @endphp

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        #side{
            color: black;
            font-size: 15px;
            font-family: calibri;
        }
        @media screen and (max-width: 1000px){
            #side-menu{
                display: none;
            }
        }
    </style>

            <div class="container-fluid" id="container1">
                <div class="row" style="margin-top: 30px">
                    <div class="col-12 col-sm-12 col-md-7" style="height: 70vh; background-color: #7284b7; padding: 50px; padding-top: 100px; display: flex">
                        <table style="margin-top: -200px;">
                            <tr>
                                <td>
                                    <span style="color: white; font-weight: 900; font-family: nunito; font-size: 2.0rem">Discover New Quality<br>
                                        Items &nbsp
                                    </span>
                                    <span style="color: black; font-size: 12px; font-weight: 100">_______________</span>&nbsp&nbsp
                                    <div style="color: black; font-weight: 900; font-family: nunito; font-size: 10px; float: right">
                                      Megcart is your one-stop<br> destination for a wide<br> range of products
                                    </div>
                                </td>

                            </tr>
                        </table>
                            <table style="margin-top: 200px; margin-left: -200px">
                                <tr>
                                    <td> 
                                    <span style="font-size: 30px; font-weight: 700; font-family: nunito">#01</span><br>
                                    <img src="/images/home/human1.jpeg"  class="rounded-circle" style="width: 30px;" />&nbsp&nbsp
                                    <img src="/images/home/human2.jpeg"  class="rounded-circle" style="width: 30px;" />&nbsp&nbsp
                                    <img src="/images/home/human3.jpeg"  class="rounded-circle" style="width: 30px;" />&nbsp&nbsp
                                    </td>
                                    <td>
                                        <button class="btn bg-light bg-sm">Start Shopping</button><br><br>
                                        <span style="font-size: 12px; font-weight: 500; font-family: nunito">15K well Reviews</span>
                                    </td>
                                    <td>
                                        <img src="/images/home/curl2.png" style="width: 50px;" /><br>
                                        <span style="font-size: 20px; font-weight: 900; font-family: nunito">25%</span><br>
                                        <span style="font-size: 12px; font-weight: 900; font-family: calibri">off New Arrivals</span>
                                    </td>
                                </tr>
                            </table>
                            
                    </div>
                    <div class="col-12 col-sm-12 col-md-5" style="height: 70vh; background-color: #7284b7">
                        <div style="padding-left: 100px; padding-top: 20px">
                            <img src="/images/home/curl1.png"  style="width: 200px;" />
                        </div>
                        <div style="padding: 20px 20px">
                            <img src="/images/home/curl3.png" style="width: 200px;" />
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-6 col-md-3" style="background-color: #363848; padding: 20px">
                        <div class="card" style="border-radius: 10px">
                            <div class="card-body">
                                <center>
                                    <img src="/images/home/cap.jpg" style="width: 60%;" />
                                </center>
                            </div>
                        </div>
                    </div>
                    <div class=" col-6 col-sm-6 col-md-2" style="background-color: #363848;">
                        <div class="card" style="margin-top: -20px; border-radius: 10px">
                            <div class="card-body">
                                <center>
                                     <img src="/images/home/perfume.jpg" style="width: 60%;" /> 
                                </center>
                            </div>
                            <a href="#" class="btn btn-sm btn-warning" style="border-radius: 20px; font-size: 12px">See All <i class='fa fa-location-arrow' style="font-size: 12px"></i></a>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3" style="background-color: #363848; padding: 20px">
                        <div class="card" style="border-radius: 10px">
                            <div class="card-body">
                                <center>
                                    <img src="/images/home/shoe.jpg" style="width: 60%;" />  
                               </center>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4" style="background-color: #363848; padding: 20px">
                        <p style="color: white; font-weight: 700; font-family: nunito; font-size: 40px; line-height: 1">Our Feature <br>Products</p>
                        <p style="color: white; font-weight: 500; font-family: nunito; font-size: 12px">If we define Buzz buy in three words, it will be <br>
                        elegant, classic and high quality</p>
                    </div>
                    
                </div>
            </div>

    <br>
<div class="container">
    <nav class="navbar navbar-expand-lg navbar-white" style="background-color: white; padding: 10px 10px 10px 10px; height: 60px; z-index:10">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02" style="position: relative; z-index: 10; background-color: white; padding-left: 5px">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="/">Fresh</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="/seller/login">Today's Deal</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Mobile</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Gift Card</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Pet Corner</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Books</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Kitchen</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Bed Room</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Sport</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Bags</a>
                </li>
            </ul>
            </div>
  </div>
</nav><br>
        <div class="section2">
        <div class="container flash bg-light">
                <center><h3 style='font-family: "Nunito"; font-weight: 900' class="text-dark">New Arrivals</h3></center>
            </div>
            <hr>
                <div class="row">
                @foreach($new_arrival as $p)
                    <div class="col-6 col-md-3 col-sm-6">
                        <div class="card bg-light border border-0" data-aos="fade-up-right">
                            <div class="card-body mx-auto">
                                <img src="{{$p->product_image}}" class="img-fluid animated" style="max-width:100%; height: auto; object-fit:cover" alt="">
                            </div>
                            <div class="card-footer" style="color: black; font-size: 10px; font-weight: 600">
                                {{$p->product_name}}<br>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span><br>
                            <a href="{{url('product-detail', $p->id)}}" style="color: black; font-size: 10px; font-weight: 600">
                                N{{number_format($p->product_price)}}
                            </a>
                            
                            {{-- Save Button --}}
                            <button class="btn btn-sm btn-warning save-product mt-1"
                                data-product_id="{{ $p->id }}"
                                data-product_category="{{ $p->product_category }}"
                                data-product_name="{{ $p->product_name }}"
                                data-product_price="{{ $p->product_price }}"
                                data-product_image="{{ $p->product_image }}"
                                data-seller_id="{{ $p->seller_id }}">
                                Save
                            </button>
                    
                    
                            </div>
                        </div>
                        
                    </div>
                @endforeach
                </div><br>

            <div class="wear"><center><button class="btn btn-primary btn-sm" style="width: 10%;border-radius: 10px; background-color: rgb(3, 3, 41);">View all</button></center></div>
        </div>
        <hr>

        <div class="bg-white"><h6 style="font-family: Nunito; font-weight: 900; font-size: 18px">
            Top <span style="color: blue">Electronic Brands</span>
        </h6></div>
            <hr>
        <div class="section3">
            <div class="row">
                 @foreach($one as $p)
                    <div class="col-6 col-md-4 col-sm-6" style="background-image: url({{$p->product_image}}); height: 40vh; background-position: center; background-size: contain; background-repeat: no-repeat">
                        
                    </div>
                @endforeach
            </div>
        </div><br>

        <div class="section4"></div><br>

         <div class="bg-white"><h6 style="font-family: Nunito; font-weight: 900; font-size: 18px">
            Top <span style="color: blue">Daily Essentials</span>
        </h6></div>
            <hr>
        <div class="section5">
            <div class="row">
                @foreach($two as $p)
                    <div class="col-6 col-md-2 col-sm-6">
                        <div class="card bg-light border border-0" data-aos="flip-right">
                            <div class="card-body mx-auto">
                                <img src="{{$p->product_image}}" class="img-fluid" style="width: 100%; height: auto" alt="">
                            </div>
                            <div class="card-footer bg-white" style="color: black; font-size: 10px; font-weight: 200">{{$p->product_name}}<br>
                            <a href="{{url('product-detail', $p->id)}}" style="color: black; font-size: 13px; font-weight: 700; text-decoration: none">
                                Up to 50% off
                            </a>
                             {{-- Save Button --}}
                            <button class="btn btn-sm btn-warning save-product mt-1"
                                data-product_id="{{ $p->id }}"
                                data-product_category="{{ $p->product_category }}"
                                data-product_name="{{ $p->product_name }}"
                                data-product_price="{{ $p->product_price }}"
                                data-product_image="{{ $p->product_image }}"
                                data-seller_id="{{ $p->seller_id }}">
                                Save
                            </button>
                            
                            </div>
                        </div>
                        
                    </div>
                @endforeach

            </div>

        </div>
        <br><hr style="border: 2px solid rgb(2, 2, 41)">


        <div class="section6">
        <div class="container flash bg-light">
            <center><h3 style="font-family: Gill sans" class="text-dark">Top Selling</h3></center>
        </div>
            <div class="row">
                 @foreach($three as $p)
                    <div class="col-6 col-md-3 col-sm-6">
                        <div class="card bg-light border border-0">
                            <div class="card-body mx-auto" data-aos="flip-left">
                                <img src="{{$p->product_image}}" class="img-fluid" style="width: 100%; height: auto" alt="">
                            </div>
                            <div class="card-footer" style="color: black; font-size: 10px; font-weight: 600">{{$p->product_name}}<br>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span> <br>
                            <a href="{{url('product-detail', $p->id)}}" style="color: black; font-size: 10px; font-weight: 600">
                                 N{{number_format($p->product_price)}} 
                                </a>
                                
                                 {{-- Save Button --}}
                            <button class="btn btn-sm btn-warning save-product mt-1"
                                data-product_id="{{ $p->id }}"
                                data-product_category="{{ $p->product_category }}"
                                data-product_name="{{ $p->product_name }}"
                                data-product_price="{{ $p->product_price }}"
                                data-product_image="{{ $p->product_image }}"
                                data-seller_id="{{ $p->seller_id }}">
                                Save
                            </button>
                            
                            
                            </div>
                        </div>
                    </div>
                @endforeach
            </div><br>
             <div class="wear"><center><button class="btn btn-primary btn-sm" style="width: 10%;border-radius: 10px; background-color: rgb(3, 3, 41);">View all</button></center></div>
        </div><br>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script>


    $(document).ready(function(){
    
       $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    $('.save-product').click(function (event) {
        event.preventDefault()
        @if(Auth::guard('user')->check())
            let user_id = "{{ Auth::guard('user')->user()->id }}";
            let product_id = $(this).data('product_id');
            let seller_id = $(this).data('seller_id');
            let product_quantity = 1;
            let product_category = $(this).data('product_category');
            let product_name = $(this).data('product_name');
            let product_price = $(this).data('product_price');
            let product_image = $(this).data('product_image');

            $.ajax({
                url: "/saved",
                type: "POST",
                data: {
                    product_id: product_id,
                    user_id: user_id,
                    seller_id: seller_id,
                    product_category: product_category,
                    product_name: product_name,
                    product_price: product_price,
                    product_image: product_image,
                    product_quantity: product_quantity,

                },
                success: function () {
                    alert("Product saved successfully");
                },
                error: function () {
                    alert("Error saving product");
                }
            });
        @else
            window.location.href = "/user/login";
        @endif
        

    });
});


		
	
	
    AOS.init({
  duration: 50, // values from 0 to 3000, with step 50ms
  easing: 'ease', // default easing for AOS animations

});
</script>


@include('product/partials/footer')



