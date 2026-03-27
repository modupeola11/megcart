<?php

namespace App\Http\Controllers;

use App\Models\User;


class VerificationController extends Controller{
    public function verify($id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->email))) {
            abort(403, 'Invalid verification hash.');
        }

        if ($user->email_verified_at) {
            return redirect('/user/login')->with('message', 'Email already verified.');
        }

        $user->email_verified_at = now();
        $user->save();

        return redirect('/user/login')->with('message', 'Email verified successfully. You may now log in.');
    }
}


?>