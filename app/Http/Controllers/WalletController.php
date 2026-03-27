<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WalletController extends Controller
{
     public function credit($amount)
    {
        $this->balance += $amount;
        $this->save();
    }

    // Remove from wallet
    public function debit($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
            $this->save();
            return true;
        }
        return false;
    }
}
