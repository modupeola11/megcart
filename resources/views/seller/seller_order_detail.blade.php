<base href='/public'>
@include('seller/partials/header')


<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Dashboard</li>
                        </ol>

                             @foreach($order as $orders)
                               <div class="row">
                                    <div class="col-md-4">
                                        <div class="card">
                                           <div class="card-header">Category: {{$orders->product_category}}</div> 
                                           <div class="card-body">
                                            <img src="{{$orders->product_image}}" style="width: 100%; height: auto" alt="">
                                           </div>
                                           <div class="card-footer">Product: {{$orders->product_name}}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card">
                                           <div class="card-header">Price: {{$orders->product_price}}</div> 
                                           <h3 class="text text-primary">Product ID: {{$orders->product_id}}</h3>
                                           </div>
                                           <div class="card-footer">Quantity: {{$orders->product_quantity}}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card">
                                           <div class="card-header">Payment Status: {{$orders->payment_status}}</div> 
                                           <div class="card-body">
                                           <span class="text text-primary">Delivery status: {{$orders->completion_status}}</span>
                                           </div>
                                           <div class="card-footer">Date of Order: {{$orders->created_at}}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card">
                                           <div class="card-header">User ID: {{$orders->order_user->id}}</div> 
                                           <div class="card-body">
                                           <span class="text text-primary">Email: {{$orders->order_user->email}}</span>
                                           </div>
                                        </div>
                                    </div>
                               </div>
                               @endforeach
                </main>

@include('seller/partials/footer')