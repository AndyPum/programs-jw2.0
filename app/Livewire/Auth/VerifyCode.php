<?php

namespace App\Livewire\Auth;

use App\Models\Congregation;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class VerifyCode extends Component
{
    public string $code = '';

    protected $rules = [
        'code' => 'required|digits:6',
    ];

    public function verify()
    {
        $this->validate();

        $congregation = Congregation::where('access_code', $this->code)->first();

        if (! $congregation) {
            $this->addError('code', 'Invalid access code.');
            return;
        }

        Cookie::queue('verified_congregation_id', $congregation->id, 60 * 24 * 30);

        return redirect()->route('board.index');
    }

    public function render()
    {
        return view('livewire.auth.verify-code')->layout('layouts.auth');
    }
}