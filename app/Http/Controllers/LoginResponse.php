<?php

namespace App\Http\Controllers;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $homeUrl = '/';

        return $request->wantsJson()
                    ? response()->json(['two_factor' => false])
                    : redirect()->intended($homeUrl);
    }
}