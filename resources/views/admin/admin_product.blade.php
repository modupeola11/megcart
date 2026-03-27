<base href='/public'>
@include('admin/partials/header')
<script src="https://cdn.ckeditor.com/ckeditor5/11.0.1/classic/ckeditor.js"></script>

<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Dashboard</li>
                        </ol>
                        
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
@include('admin/partials/footer')