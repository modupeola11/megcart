<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Wallet;
use App\Models\User;

class PaymentController extends Controller
{
    public function redirectToGateway(Request $request)
    {
        $response = Http::withToken(config('services.paystack.secretKey'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => auth()->guard('user')->user()->email,
                'amount' => $request->amount * 100, // in kobo
                'callback_url' => route('paystack.callback')
            ]);

        return redirect($response['data']['authorization_url']);
    }

    public function handleGatewayCallback(Request $request)
    {
        $response = Http::withToken(config('services.paystack.secretKey'))
            ->get('https://api.paystack.co/transaction/verify/' . $request->reference);

        if ($response['data']['status'] === 'success') {
            $amount = $response['data']['amount'] / 100;

            $wallet = auth()->guard('user')->user()->wallet;
            $wallet->balance += $amount;
            $wallet->save();

            return redirect('/wallet')->with('success', 'Wallet funded successfully.');
        }

        return redirect('/wallet')->with('error', 'Payment failed.');
    }
}


?>