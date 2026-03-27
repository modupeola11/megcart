<base href='/public'>
@include('seller/partials/header')

<style>
    table thead tr th,  table tbody tr td{
        font-size: 12px;
    }
</style>
<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Dashboard</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Order Details
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Product id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Product Price</th>
                                        <th>Product Images</th>
                                        <th>Quantity</th>
                                        <th>Payment status</th>
                                        <th>Completion Status</th>
                                        <th>View More</th>
                                        <th>Date of Order</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Product id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Product Price</th>
                                        <th>Product Images</th>
                                        <th>Quantity</th>
                                        <th>Payment status</th>
                                        <th>Completion Status</th>
                                        <th>Date of Order</th>
                                        <th>View More</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($order as $orders) 
                                        <tr>
                                            <td>{{$orders->product_id}}</td>
                                            <td>{{$orders->product_category}}</td>
                                            <td>{{$orders->product_name}}</td>
                                            <td>{{$orders->product_price}}</td>
                                            <td><img src="{{$orders->product_image}}" style="width: 50px; height: auto" alt=""></td>
                                            <td>{{$orders->product_quantity}}</td>
                                            @if($orders->payment_status=='pending')
                                            <td><button class="btn btn-danger btn-sm">Pending</button></td>
                                            @else
                                            <td><button class="btn btn-success btn-sm">Paid</button></td>
                                            @endif

                                            @if($orders->completion_status=='pending')
                                            <td><a href="{{url('completion', $orders->id)}}" class="btn btn-danger btn-sm">Pending</a></td>
                                            @else
                                            <td><a href="{{url('completionP', $orders->id)}}" class="btn btn-success btn-sm">completed</a></td>
                                            @endif
                                            <td>{{$orders->created_at}}</td>
                                            <td><a href="{{url('/admin-order-detail', $orders->id)}}" class="btn btn-link btn-sm">View More</a></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('seller/partials/footer')