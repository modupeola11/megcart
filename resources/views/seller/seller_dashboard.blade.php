<base href='/public'>
@include('seller/partials/header')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4 mt-4">
                            <div class="container" style="padding-top: 20px; height: 160px; background-image: url('/asset/images/banner/home_banner3.png'); background-position: center">
                                <center><h4 style="color: white; font-family: calibri">Seller's Dashboard</h4>
                                <a href="#" style="color: white">Visit our sellers policy, terms and conditions here</a>
                                </center>
                            </div>
                            <!-- <div class="alert alert-info" style="width: 100%">
                                <li class="breadcrumb-item active">Megcart Seller Dashboard:{{Auth::guard('seller')->user()->name}}</li>
                            </div> -->
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-3">
                                <div class="card bg-light text-dark mb-4 alert alert-primary">
                                    <div class="card-body" style="font-weight: 600; text-align: center">Total Categories: {{$category}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">Create</a>
                                        <div class="small text-dark"><a class="small text-dark stretched-link" href="#">View</a></div>
                                    </div> -->
                                </div>

                            </div>
                            <div class="col-xl-4 col-md-4">
                                <div class="card bg-light text-dark mb-4 alert alert-primary">
                                    <div class="card-body" style="font-weight: 600; text-align: center">Total Products: {{$product}}</div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4">
                                <div class="card bg-light text-dark mb-4 alert alert-primary">
                                    <div class="card-body" style="font-weight: 600; text-align: center">Total orders: {{$order}} </div>
                                    <!-- <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-dark stretched-link" href="#">View</a>
                                    </div> -->
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-12">
                            <div class="alert alert-primary">List of Categories of Megcart</div>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Category ID</th>
                                            <th>Category Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($category_list as $category)
                                        <tr>
                                            <td>{{$category->id}}</td>
                                            <td>{{$category->product_category}}</td>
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
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')




