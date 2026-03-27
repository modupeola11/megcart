<base href='/public'>
@include('product/partials/header')

<style>
    body{background-color: rgba(0,0,0,0.2)};
</style>

<div class="container bg-light">

            @if(session()->has('message'))
                <div class="alert alert-success">
                    {{ session()->get('message') }}. <a href="/cart">view cart</a>
                </div>
            @endif
    @foreach($product as $products)
    <!-- action="{{url('/product-detail', $products->id)}}" method="post" enctype="multipart/form-data" -->
    <form>
       @csrf
        <div class="row">
        <!-- <div class="col-md-4 mx-auto card">
            <img src="{{$products->product_image}}" style="width: 100%; height: auto" alt="Images here"><br><br>
        </div> -->

        <div class="col-md-2"><br>
            <img src="{{$products->product_image}}" style="width: 80%; height: auto" alt="Images here"><br>
            <img src="{{$products->product_image}}" style="width: 80%; height: auto" alt="Images here"><br>
            <img src="{{$products->product_image}}" style="width: 80%; height: auto" alt="Images here">
        </div>

        <div class="col-md-4"><br>
            <img src="{{$products->product_image}}" id="product_iamge" style="width: 100%; height: auto" alt="Images here"><br>
        </div>

        <div class="col-md-6"><br>
            <div><span id="product_name" style="text-align: center font-family: nunito; font-size: 25px; font-weight: 900">{{$products->product_name}}</span></div>
                <span class="fa fa-star checked" style="color: #FFD700"></span>
                <span class="fa fa-star checked" style="color: #FFD700"></span>
                <span class="fa fa-star checked" style="color: #FFD700"></span>
                <span class="fa fa-star checked" style="color: #FFD700"></span>
                <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
            <div style="font-family: nunito; font-size: 22px; font-weight: 700" id="product_price">N{{$products->product_price}}</div>
             <div style="font-family: nunito; font-size: 16px; font-weight: 700">Product Description</div>
             <div style="font-family: nunito; font-size: 16px; font-weight: 300">
                {!! $products->product_description !!}
            </div>
            Select Color
            <p><div style="display: flex">
                    <div style="background-color: rgb(23, 25, 27); border-radius: 50%;; width: 30px; height: 30px;"></div>&nbsp&nbsp
                    <div style="background-color: rgb(218, 9, 72); border-radius: 50%;; width: 30px; height: 30px;"></div>&nbsp&nbsp
                    <div style="background-color: rgb(28, 241, 241); border-radius: 50%;; width: 30px; height: 30px;"></div>
                </div><br><br>
                <div style="display: flex">
                    <input type="number" id="product_quantity" value=1 min="1" class="form-control" placeholder="Enter quantity here" style="width: 200px" required />
                    &nbsp&nbsp
                    <button class="btn btn-primary btn-sm" id="add_to_cart" style="width: 30%;border-radius: 15px; border: none; background-color: rgb(3, 3, 41);">
                        Add to Cart
                    </button>
                </div>
            </div>
           
        </div>
    </div>
   </form>
    
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h5 style="text-align: center; font-family: nunito; font-weight: 600">Review & Ratings</h5>
            <hr>
        </div>
        <div class="col-md-6">
            <h4 style="text-align: center; font-family: nunito"><a href="#" style="font-size: 18px; font-family: nunito">FAQ</a></h4>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                     <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span>
                    <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                    <b>Solomon A. </b>
                </div>
                <div class="card-body" style="font-size: 12px; font-family: nunito; font-weight: 200">
                    A dress (also known as a frock or a gown) is a one-piece outer garment that is 
                    worn on the torso, hangs down over the legs, and is primarily worn by women or
                     girls.[1][2] Dresses often consist of a bodice attached to a skirt.
                </div>
            </div><br>
        </div>

    </div>
</div>


    @php 
        $category= App\Models\Product::where('product_category', $products->product_category)->get();
    @endphp
    <div class="container">
        <h3 style="text-align: center; font-family: nunito; font-weight: 900; color: rgba(3, 1, 31, 0.8)">You may also like</h3>
        <div class="row">
            @foreach($category as $categories)
                <div class="col-md-3 col-sm-6">
                    <div class="card" style="border: none">
                        <div class="card-body" style="border: none">
                            <img src="{{$categories->product_image}}" style="width: 150px; height: auto" alt="">
                        </div>
                        <div class="card-footer"  style="color: black; font-size: 12px; font-weight: 600; border: none">{{$categories->product_name}} <br>
                         <div>
                            <span class="fa fa-star checked" style="color: #FFD700"></span>
                            <span class="fa fa-star checked" style="color: #FFD700"></span>
                            <span class="fa fa-star checked" style="color: #FFD700"></span>
                            <span class="fa fa-star checked" style="color: #FFD700"></span>
                            <span class="fa fa-star checked" style="color: #FFD700"></span> <br>
                            <b>Solomon A. </b>
                        </div>
                        <div>N{{number_format($categories->product_price)}}</div>
                        <a href="{{url('product-detail', $categories->id)}}">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
            </div><br>
        </div>
    </div>





</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script>

// alert("{{$products->seller_id}}")
    var product_id="{{$products->id}}"
    var product_category="{{$products->product_category}}"
    var product_name="{{$products->product_name}}"
    var product_price= "{{$products->product_price}}"
    var seller_id= "{{$products->seller_id}}"
    var product_image="{{$products->product_image}}"
    @if(Auth::guard('user')->check())
        var auth = true;
        var user_id = "{{ Auth::guard('user')->user()->id }}";
        
    @else
        var auth = false;
        var user_id = null;
    @endif
   



    $(document).ready(function(){
    
       $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#add_to_cart').click(function(event){
             var product_quantity = $('#product_quantity').val();
            event.preventDefault()
            if(auth){
                $.ajax({
                    url: "/cart",
                    type: "POST",
                    data: {product_id: product_id,
                        product_category: product_category, 
                        product_name: product_name, 
                        product_price: product_price,
                        product_quantity: product_quantity,
                        product_image: product_image,
                        user_id: user_id,
                        seller_id: seller_id,
                        },
                    success: function(){
                        alert("Product added to cart successfully")
                    },
                    error: function(){
                        alert("Failure to add to cart")
                    }

                });
            }
            else{
                window.location.href="/user/login";
            }

        })
            
    })

		
	</script>
    @endforeach

    
@include('product/partials/footer')