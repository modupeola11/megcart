<base href='/public'>
@include('seller/partials/header')
<script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>

<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Dashboard</li>
                        </ol>
                    <!-- The Modal -->
                    <div class="modal fade" id="myModal">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header mx-auto">
                                    <h6 class="modal-title">Fill in product information below</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                   
                                    <form action="/seller/product" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <label for="">Select Category Name</label>
                                        <select name="product_category" id="" class="form-control" style="border-radius: 0px">
                                        @foreach($cat as $c)
                                            <option value='{{$c->product_category}}'>{{$c->product_category}}</option>
                                        @endforeach
                                        </select><br>

                                        <label for="product_name">Product name</label>
                                        <input type="text" name="product_name" class="form-control" style="border-radius: 0px">
                                        <br>

                                        <label for="product_price">Price of Product</label>
                                        <input type="number" name="product_price" class="form-control" style="border-radius: 0px">
                                        <br>
                                        
                                        <label for="">Select Currency type</label>
                                        <select name="product_currency" id="" class="form-control" style="border-radius: 0px">
                                            <option value='N'>N</option>
                                            <option value='$'>$</option>
                                            <option value='&pound'>&pound;</option>
                                            <option value='&euro'>&euro;</option>
                                        </select><br>



                                        <label for="">Product Image</label>
                                        <input type="file" name="product_image" class="form-control"><br>
                                        
                                        <label for="">Product Description</label>
                                        <textarea name="product_description" id="editor" class="form-control"></textarea><br>

                                        <input type="hidden" name="seller_id" value="{{Auth::guard('seller')->user()->id}}"><br>

                                        <button type="submit" class="form-control btn btn-primary" style="border-radius: 0px">Save Product</button>
                                    </form>

                                </div>

                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                                </div>

                                </div>
                            </div>
                            </div>


                        <button type="button" style="border-radius: 0px" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">
                            Add Product Information here
                        </button>

                        <br>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Products Details
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Currency</th>
                                        <th>Product Price</th>
                                        <th>Product Images</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>id</th>
                                        <th>Category name</th>
                                        <th>Product name</th>
                                        <th>Currency</th>
                                        <th>Product Price</th>
                                        <th>Product Images</th>
                                        <th>Actions</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                         @foreach($product as $products)
                                        <tr>
                                            <td>{{$products->id}}</td>
                                            <td>{{$products->product_category}}</td>
                                            <td>{{$products->product_name}}</td>
                                            <td>{{$products->product_currency}}</td>
                                            <td>{{$products->product_price}}</td>
                                            <td><img src='{{$products->product_image}}' style="width: 50px; height: auto" alt="images here"/></td>
                                            <td>
                                                <a href="#">Edit</a>
                                                <a href="/delete-product/{{$products->id}}">Delete</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

                <script>
                    ClassicEditor
                        .create( document.querySelector( '#editor' ) )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>
@include('seller/partials/footer')