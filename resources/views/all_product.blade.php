@include('product/partials/header')

<!-- AOS Animations -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Main Content -->
<div class="container mt-4">
    <center>
        <h3 style="font-family: 'Nunito'; font-weight: 900" class="text-dark">New Arrivals</h3>
    </center>
    <hr>

    <div class="row">
        @foreach($all_product as $p)
            <div class="col-md-3 mb-4">
                <div class="card bg-light border-0" data-aos="fade-up-right">
                    <div class="card-body text-center">
                        <img src="{{ $p->product_image }}" class="img-fluid animated" style="max-width: 100%; height: auto; object-fit: cover;" alt="">
                    </div>
                    <div class="card-footer text-center" style="color: black; font-size: 10px; font-weight: 600">
                        {{ $p->product_name }}<br>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span><br>

                        <a href="{{ url('product-detail', $p->id) }}" style="color: black; font-size: 10px; font-weight: 600">
                            N{{ number_format($p->product_price) }}
                        </a><br>

                        {{-- Save Button --}}
                        <button class="btn btn-sm btn-warning save-product mt-2"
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

    <!-- Pagination -->
    <div class="mt-3">
        {{ $all_product->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- jQuery -->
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
