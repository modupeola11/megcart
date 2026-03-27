<base href='/public'>
@include('admin/partials/header')


<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Megcart Dashboard</li>
                        </ol>

                        <h6>Upload Banner here</h6>

                    <!-- The Modal -->
                    <div class="modal fade" id="myModal">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Add banner below</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                <span style="color: red; font-size: 12px"><br>
                                    Specification: image type, png,
                                    dimensions:mininimum width=1920,minimum height=720, <br> maximum width=2220,maximum height=1000',
                                </span>
                                    <form action="/admin/banner" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <label for="">Carousel Image 1</label>
                                        <input type="file" name="image1" class="form-control"><br>
                                        @error('image1')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        <button type="submit" class="form-control">Create</button>
                                    </form>

                                </div>

                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                                </div>

                                </div>
                            </div>
                            </div>


                        <button type="button" class="btn btn-primary btn-sm" style="border-radius: 0px" data-bs-toggle="modal" data-bs-target="#myModal">
                            Upload Banner Image
                        </button><br>
                        <span style="color: red; font-size: 12px">Specification: image type, png,
                            dimensions:mininimum width=1920,minimum height=720, <br> maximum width=2220,maximum height=1000',
                        </span>


             @if(session()->has('message'))
                <div class="alert alert-success">
                    {{ session()->get('message') }}. <a href="/cart">view cart</a>
                </div>
            @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Categories
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Carousel Image 1</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($banner as $banners)
                                        <tr>
                                            <td>{{$banners->id}}</td>
                                            <td><img src='{{$banners->image1}}' style="width: 30px; height: auto" /></td>
                                            <td><a href="#" class="btn btn-primary btn-sm">Edit</a>
                                                <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>

@include('admin/partials/footer')