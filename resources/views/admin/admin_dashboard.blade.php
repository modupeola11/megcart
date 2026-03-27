<base href='/public'>
@include('admin/partials/header')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4 mt-4"><br><br>
                            <div class="alert alert-primary" style="width: 100%">
                                <li class="breadcrumb-item active">Megcart Admin Dashboard: {{Auth::guard('admin')->user()->created_at}}</li>
                            </div>
                        </ol>
                        <div class="row">
                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary text-dark mb-4">
                                    <div class="card-body" style="font-weight: 600">Total Category: {{$category}}</div>

                                </div>

                            </div>
                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary text-dark mb-4">
                                    <div class="card-body" style="font-weight: 600">Nos. Product: {{$product}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary mb-4">
                                    <div class="card-body" style="font-weight: 600">Total orders:{{$order}} </div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary mb-4">
                                    <div class="card-body" style="font-weight: 600">Number of users:{{$user}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">Create</a>
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary mb-4">
                                    <div class="card-body" style="font-weight: 600">Total Sellers: {{$seller}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">Create</a>
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>

                            <div class="col-xl-2 col-md-2">
                                <div class="card alert alert-primary mb-4">
                                    <div class="card-body" style="font-weight: 600">Total Admin: {{$admin}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">Create</a>
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                            <div class="alert alert-primary">List of Categories</div>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Category ID</th>
                                            <th>Category Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cat as $category)
                                        <tr>
                                            <td>{{$category->id}}</td>
                                            <td>{{$category->product_category}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-primary">Latest orders</div>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Latest ID</th>
                                            <th>Product ordered</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ord as $ords)
                                        <tr>
                                            <td>{{$ords->id}}</td>
                                            <td>{{$ords->product_name}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>


                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Recent Participants
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table id="datatablesSimple">
                                            <thead>
                                            <tr>
                                                <th>Seller id</th>
                                                <th>Seller name</th>
                                                <th>Seller Email</th>
                                                <th>Seller Sign up date</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tfoot>
                                            <tr>
                                                <th>Seller id</th>
                                                <th>Seller name</th>
                                                <th>Seller Email</th>
                                                <th>Seller Sign up date</th>
                                                <th>Actions</th>
                                            </tr>

                                            </tfoot>
                                            <tbody>
                                                @foreach($sellers as $seller)
                                                <tr>
                                                    <td>{{$seller->id}}</td>
                                                    <td>{{$seller->name}}</td>
                                                    <td>{{$seller->email}}</td>
                                                    <td>{{$seller->created_at}}</td>
                                                    <td>
                                                        <a href="#">Edit</a>
                                                        <a href="#">Delete</a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>



                        
                    </div>
                </main>

@include('admin/partials/footer')




