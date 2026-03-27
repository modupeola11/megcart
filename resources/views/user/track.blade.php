@include('product/partials/header')
<div class="container" style="padding-top: 20px">
    <div class="transaction-history" style="margin-top: 50px">
        <h6 style="font-size: 12px; font-weight: 700; font-family: nunito">Home > Track Order</h6>
        <div class="card bg-light" style="height: 200px; border: none">
            <style>
                tr th{
                  font-family: nunito;
                  font-size: 14px;
                  font-weight: 400;
                }
                
                tr td{
                  font-family: nunito;
                  font-size: 14px;
                  font-weight: 400;
                }
            </style>
            <div class="card-body">
                     <div class="row">
                            <div class="col-md-12">
                            <div class="alert alert-primary">Transaction History</div>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Delivery Status</th>
                                            <th class="text-primary">View more</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $item)
                                                <tr>
                                                <td>{{$item->product_category}}</td>
                                                <td>{{$item->product_name}}</td>
                                                <td>{{$item->product_price}}</td>
                                                <td>{{$item->product_quantity}}</td>
                                                <td>{{$item->delivery_status}}</td>
                                                <td><a href="{{url('/track', $item->id)}}" class="btn btn-link" style="font-weight: 700; font-style: italic; text-decoration: none; font-size: 11px">View More</a></td>
                                                </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 70vh">
</div>

@include('product/partials/footer')