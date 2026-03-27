@include('product/partials/header')
<div class="container" style="padding-top: 20px">

<!-- The Modal -->
<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->

      <!-- Modal body -->
      <div class="modal-body">
        <h3 style="font-family: nunito; font-weight: 700">Wallet Top Up</h3>
        <form action="/paystack/redirect" method="POST">
            @csrf
            <input type="number" class="form-control" name="amount" placeholder="Enter Amount"><br><br>
            <center>
                <button type="submit" class="btn" style="background-color: rgb(3, 3, 41); color: white">
                    Fund Wallet
                </button>
            </center> 
        </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>



     <div style="text-align: right; font-weight: 700px; font-size: 12px">Wallet Id: 18387446737383823782</div>

@if (Session::has('success'))
    <div class="alert alert-success">
        <ul>
            <li>{{ Session::get('success') }}</li>
        </ul>
    </div>
@endif

@if (Session::has('error'))
    <div class="alert alert-danger">
        <ul>
            <li>{{ Session::get('error') }}</li>
        </ul>
    </div>
@endif

    <div id="wallet", style="padding-right: 40px">
        <div class="card bg-light" style="border: none">
            <div class="card-body">
                <table class="table">
                    <tr>
                        <td>
                            <div style="font-weight: 300; font-size: 12px; font-family: nunito">Available Balance</div>
                            <div style="font-weight: 700; font-size: 20px; font-family: nunito">₦{{ auth()->guard('user')->user()->wallet->balance ?? 0 }}</div>
                        </td>
                        <td style="text-align: right">
                             <div style="font-weight: 700; font-size: 15px; font-family: nunito">Top up Wallet</div>
                            <div style="font-weight: 700; font-size: 30px; font-family: nunito">
                                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#myModal">
                                    <i class="fa fa-plus-circle" style="font-size:24px"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="transaction-history" style="margin-top: 50px">
        <h6>Wallet History</h6>
        <div class="card bg-light" style="height: 200px; border: none">
            <div class="card-body">
                No Wallet History
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 70vh">
</div>

@include('product/partials/footer')