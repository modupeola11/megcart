<base href='/public'>
@include('seller/partials/header')


<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Seller Dashboard</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Cart Information
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Product id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Product Price</th>
                                        <th>Quantity</th>
                                        <th>Product Images</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Product id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Product Price</th>
                                        <th>Qauntity</th>
                                        <th>Product Images</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($cart as $carts)
                                        <tr>
                                            <td>{{$carts->product_id}}</td>
                                            <td>{{$carts->product_category}}</td>
                                            <td>{{$carts->product_name}}</td>
                                            <td>{{$carts->product_price}}</td>
                                            <td>{{$carts->product_quantity}}</td>
                                            <td><img src="{{$carts->product_image}}" style="width: 50px; height: auto" alt=""></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('seller/partials/footer')