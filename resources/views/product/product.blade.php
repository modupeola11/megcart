<base href='/public'>
@include('product/partials/header')

   <div class="container">
        <div class="row">
            @foreach($cat as $cats)
            <div class="col-md-3">
                <div clas="card" style="margin-top: 10px">
                <div class="card-header" style="text-align: center; color: black;">{{$cats->product_category}}</div>
                    <div class="card-body"><img src="{{$cats->product_image}}" style="width: 100%; height: auto" /></div>
                    <div class="card-footer" style="color: black; font-family: calibri; font-size: 12px; background-color: #3a435d; color: white; text-align:center; font-family: calibri; font-weight: 600">
                        {{$cats->product_name}} | N{{number_format($cats->product_price)}}
                        <a href="{{url('product-detail', $cats->id)}}" style="color: white">View Details</a>
                        
                         {{-- Save Button --}}
                            <button class="btn btn-sm btn-warning save-product mt-1"
                                data-product_id="{{ $cats->id }}"
                                data-product_category="{{ $cats->product_category }}"
                                data-product_name="{{ $cats->product_name }}"
                                data-product_price="{{ $cats->product_price }}"
                                data-product_image="{{ $cats->product_image }}"
                                data-seller_id="{{ $cats->seller_id }}">
                                Save
                            </button>
                            
                    </div>
                </div>
            </div>
            @endforeach
        </div>
   </div>
<br><br>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script>


    $(document).ready(function(){
    
       $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    $('.save-product').click(function () {
        @if(Auth::guard('user')->check())
            let user_id = "{{ Auth::guard('user')->user()->id }}";
            let product_id = $(this).data('product_id');
            let product_category = $(this).data('product_category');
            let product_name = $(this).data('product_name');
            let product_price = $(this).data('product_price');
            let product_image = $(this).data('product_image');
            let seller_id = $(this).data('seller_id');
            let product_quantity = 1;

            $.ajax({
                url: "/saved",
                type: "POST",
                data: {
                    product_id: product_id,
                    product_category: product_category,
                    product_name: product_name,
                    product_price: product_price,
                    product_image: product_image,
                    product_quantity: product_quantity,
                    user_id: user_id,
                    seller_id: seller_id,
                    _token: "{{ csrf_token() }}"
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


</script>
@include('product/partials/footer')