<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class Operations
{
    public static function decrypt($value)
    {

        try {

            $value = Crypt::decrypt($value);
        } catch (DecryptException $e) {

            return redirect()->to('home');
        }

        return $value;
    }
}
