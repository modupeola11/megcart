@include('product/partials/header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<div class="container"><br><hr>

@php
    $grand_total = 0;
    foreach ($cart as $carts) {
        $grand_total += ($carts->product_price * $carts->product_quantity);
    }
@endphp

@if($grand_total==0)

<div class="alert alert-warning">There is no product on cart</div><br><br><br><br><br><br>

@else


<!-- Modal box starts here for customers information -->
  <!-- The Modal -->
    <div class="modal fade" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Modal Header -->
          <div class="modal-header">
            <h6 class="modal-title" style="font-size: 14px; font-family: nunito; font-weight: 800; text-align: center">Customers Information</h6><br>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            <p style="font-size: 14px; font-family: nunito; font-weight: 800; text-align: center">
              Please, fill in the following information correctly
            </p>
            <form action="/order" method="post">
                @csrf
              <input type="text" class="form-control" name="name" placeholder="Full name"><br>
              <input type="text" class="form-control" name="phone" placeholder="Phone number"><br>
              <input type="email" class="form-control" name="email" placeholder="Email"><br>
              <input type="text" class="form-control" name="bus_stop" placeholder="Nearest Bus stop"><br>
              <input type="text" class="form-control" name="contact" placeholder="Contact Address"><br>
              <input type="text" class="form-control" name="city" placeholder="City"><br>
              <input type="text" class="form-control" name="state" placeholder="State or province"><br>
              <input type="text" class="form-control" name="country" placeholder="Country"><br>
              <input type="hidden" name="grand_total" value="{{ $grand_total }}">
               
              <button class="btn btn-sm btn-primary">Submit</button>
            </form>
          </div>

          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>

        </div>
      </div>
    </div>
<!-- Modal box ends here -->
    <h4 style="font-family: nunito; font-size: 25px; font-weight: 900; rgba(0,0,0,0.8)">Your cart</h4>
   
       @if (Session::has('error'))
        <div class="alert alert-warning">
            <ul>
                <li>{{ Session::get('error') }}</li>
            </ul>
        </div>
    @endif
  <div class="row">
    <div class="col-md-6">
      <div class="card" style="box-shadow: 2px 2px rgba(0,0,0,0.2);">
        <div class="card-body">
          <table class="table table-hover">
            @foreach($cart as $carts)
              <tr>
                <td><img src="{{$carts->product_image}}"  style="height: 150px; width: auto" alt=""> 
                    
                </td>
                <td>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Product: {{$carts->product_name}}
                      &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
                      <a href="{{url('/delete-cart', $carts->id)}}" class="btn btn-sm btn-danger">
                        <i class="fa fa-trash-o" style="font-size:12px"></i>
                    </a>
                    </p>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Unit Price: {{number_format($carts->product_price, 2)}}</p>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Quantity: {{$carts->product_quantity}}</p>
                    <p style="font-size: 14px; font-family: nunito; font-weight: 800">Total Price per product: N{{number_format(($carts->product_price * $carts->product_quantity), 2)}}
                </td>
              </tr>
            @endforeach
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card" style="box-shadow: 2px 2px rgba(0,0,0,0.2);">
        <div class="card-body">
          <h4 style="font-family: nunito; font-size: 20px; font-weight: 900; rgba(0,0,0,0.8)">Order Summary</h4>
          <p style="font-size: 14px; font-family: nunito; font-weight: 800">Address:</p>
          <p style="font-size: 14px; font-family: nunito; font-weight: 800">Subtotal: </p>
          <p style="font-size: 14px; font-family: nunito; font-weight: 800">Discount: (-20%)</p>
          <p style="font-size: 14px; font-family: nunito; font-weight: 800">Delivery Fee: </p>
          <hr>
          <p style="font-weight: 700; font-family: nunito">Total:  N{{number_format($grand_total, 2)}}</p>
          <hr>
            <div class="ms-auto" style="text-align: right;width: 100%; font-family: nunito"><b>Grand Total = N{{number_format($grand_total, 2)}}</b>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">
                  checkout
              </button>
              </div>
        </div>
      </div>
   </div>
  </div>
</div><br><br><br>
@endif
@include('product/partials/footer')
