@include('product/partials/header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<div class="container"><br><hr>

@php
    $saved= \App\Models\Saved::where('user_id', Auth::guard('user')->user()->id)->get();
    $saved_count = \App\Models\Saved::where('user_id', Auth::guard('user')->user()->id)->count();
@endphp


<div class="alert alert-warning">Saved item</div><br>


    <h4 style="font-family: nunito; font-size: 25px; font-weight: 900; rgba(0,0,0,0.8)">Your saved item</h4>

  <div class="row">
    <div class="col-md-6">
      <div class="card" style="box-shadow: 2px 2px rgba(0,0,0,0.2);">
        <div class="card-body">
          <table class="table table-hover">
            @foreach($saved as $s)
              <tr>
                <td><img src="{{$s->product_image}}"  style="height: 150px; width: auto" alt=""> 
                    
                </td>
                <td>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Product: {{$s->product_name}}
                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                      <a href="{{url('/delete-saved', $s->id)}}" class="btn btn-sm btn-danger">
                        <i class="fa fa-trash-o" style="font-size:12px"></i>
                    </a>
                    </p>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Unit Price: {{number_format($s->product_price, 2)}}</p>
                    
                    <div style="display: flex">
                    <input type="number" id="product_quantity" value=1 min="1" class="form-control" placeholder="Enter quantity here" style="width: 200px" required />
                    &nbsp&nbsp
                    <button class="btn btn-primary btn-sm" id="add_to_cart" style="width: 30%;border-radius: 15px; border: none; background-color: rgb(3, 3, 41); font-size: 10px">
                        Add to Cart
                    </button>
                </div>
                </td>
              </tr>
            @endforeach
          </table>
        </div>
      </div>
    </div>

  </div>
</div><br><br><br>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script>
    var product_id="{{$s->id}}"
    var product_category="{{$s->product_category}}"
    var product_name="{{$s->product_name}}"
    var product_price= "{{$s->product_price}}"
    var seller_id= "{{$s->seller_id}}"
    var product_image="{{$s->product_image}}"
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

@include('product/partials/footer')