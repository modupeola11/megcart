<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SellerVerificationController extends Controller
{
    public function verify($id, $hash)
    {
        $seller = Seller::findOrFail($id);

        // Validate hash
        if (!hash_equals((string) $hash, sha1($seller->email))) {
            abort(403, 'Invalid verification hash.');
        }

        // Already verified
        if ($seller->email_verified_at) {
            return redirect('/seller/login')->with('message', 'Email already verified.');
        }

        // Mark as verified
        $seller->email_verified_at = Carbon::now();
        $seller->save();

        // Optionally login the user
        // Auth::login($user);

        return redirect('/seller/login')->with('message', 'Email verified successfully. You can now log in.');
    }
}
