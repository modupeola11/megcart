<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function verify($id, $hash)
    {
        $user = User::findOrFail($id);

        // Validate hash
        if (!hash_equals((string) $hash, sha1($user->email))) {
            abort(403, 'Invalid verification hash.');
        }

        // Already verified
        if ($user->email_verified_at) {
            return redirect('/user/login')->with('message', 'Email already verified.');
        }

        // Mark as verified
        $user->email_verified_at = Carbon::now();
        $user->save();

        // Optionally login the user
        // Auth::login($user);

        return redirect('/user/login')->with('message', 'Email verified successfully. You can now log in.');
    }
}
