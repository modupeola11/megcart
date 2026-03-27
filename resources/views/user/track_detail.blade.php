@include('product/partials/header')
<div class="container" style="padding-top: 20px">
    <div class="transaction-history" style="margin-top: 50px">
        <h6 style="font-size: 12px; font-weight: 700; font-family: nunito">Home > Track Order > details</h6>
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
                .progress0{
                    width: 50%;
                    height: 2px;
                    background-color: green;
                }
                .progress1{
                    width: 50%;
                    height: 2px;
                    background-color: rgba(0,255, 0, 0.5);
                }
                .progress-container{
                    display: flex;
                }
                #circle{
                    width: 15px;
                    height: 15px;
                    background-color: green;
                    border-radius: 50%;
                }
                
                #circle-finished{
                    width: 15px;
                    height: 15px;
                    background-color: gray;
                    border-radius: 50%;
                }
            </style>
            <div class="card-body">
                     <div class="row">
                            <div class="col-md-12">
                            <div style="font-size: 18px; font-weight: 700; font-family: nunito" >
                                <?php $id= '{{$items->id}}'; ?>
                                Order ID:  {{ base64_encode($id) }}  &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
                                <div style="float: right">
                                    <a href="#" class="btn btn-sm" style="border: 1px solid blue; background-color: transparent">Invoice</a>
                                    <a href="#" class="btn btn-sm btn-primary">track order</a>
                                </div>
                            </div>
                            <div class="alert" style="font-size: 12px; font-weight: 700; font-family: nunito" >
                                Order Date: {{$items->created_at}}   &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
                                |  &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Estimated delivery date: {{$items->created_at->addDays(5)}}</div>
                            </div>
                        </div><br>
                        <hr>
                        
                        <div class="progress-container">
                            <span style="font-size: 12px; font-weight: 700; font-family: nunito" class="col-4 col-md-4 col-lg-4">Order Confirmed</span> 
                            <span style="font-size: 12px; font-weight: 700; font-family: nunito" class="col-4 col-md-4 col-lg-4">out for delivery</span> 
                            <span style="font-size: 12px; font-weight: 700; font-family: nunito" class="col-4 col-md-4 col-lg-4">Delivered</span><br><br>
                        </div>
                        <div class="progress">
                            @if($items->delivery_status=='completed')
                            <div id="circle" class="col-1 col-md-1 col-lg-1"></div>
                            <div class="col-4 col-md-4 col-lg-4" style="height: 2px; background-color: green"></div>
                            <div id="circle" class="col-1 col-md-1 col-lg-1"></div>
                            <div class="col-4 col-md-4 col-lg-4" style="height: 2px; background-color: green"></div>
                            <div id="circle" class="col-1 col-md-1 col-lg-1"></div>
                            @else
                             <div id="circle" class="col-1 col-md-1 col-lg-1"></div>
                            <div class="col-4 col-md-4 col-lg-4" style="height: 2px; background-color: green"></div>
                            <div id="circle" class="col-1 col-md-1 col-lg-1"></div>
                            <div class="col-4 col-md-4 col-lg-4" style="height: 2px; background-color: gray"></div>
                            <div id="circle" class="col-1 col-md-1 col-lg-1" style="background-color: gray"></div>
                            @endif
                        </div>
                            
                          <!--<div class="progress0"></div>-->
                          <!--<div class="progress1"> out for delivery</div>-->
                          
                          <!--<div class="circle"></div>-->
                          <!--<div class="circle"></div>-->
                          <!--<div class="circle"></div>-->
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px;">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Category:</span> <span>{{$items->product_category}}</span>  
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Product: </span> <span>{{$items->product_name}}</span>  
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Price: </span> <span>{{$items->product_price}}</span>  
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Qauntity: </span> <span>{{$items->product_quantity}}</span>  
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Payment Status: </span> <span>{{$items->payment_status}}</span>  
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="col-md-4" style="padding: 20px 20px; height: 100px">
                                <div class="card" style="border: none">
                                    <div class="card-body">
                                        <span style="font-size: 16px; font-weight: 700; font-family: nunito" >Image:
                                        <img src="{{$items->product_image}}" height="70" width="70" />
                                        </span>  
                                    </div>
                                </div>
                            </div>
                        </div>

                        
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 70vh">
</div>

@include('product/partials/footer')