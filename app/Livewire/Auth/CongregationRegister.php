<?php

namespace App\Livewire\Auth;

use App\Models\Brother;
use App\Models\Congregation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class CongregationRegister extends Component
{
    public int $step = 1;
    public ?string $registrationType = null;

    // Step 1: Congregation fields
    public string $congregation_name = '';
    public string $city = '';
    public string $access_code = '';

    // Step 2: Administrator user & brother profile fields
    public string $name = '';
    public string $email = '';
    public ?int $age = null;
    public int $marital_status = 0; // 0 = Single, 1 = Married
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        if (blank($this->access_code)) {
            $this->generateAccessCode();
        }

        $this->step = 1;
    }

    public function updatedAccessCode($value): void
    {
        $this->access_code = Str::upper(
            preg_replace('/[^A-Za-z0-9]/', '', (string) $value)
        );
        $this->access_code = Str::substr($this->access_code, 0, 6);
    }

    public function generateAccessCode(): void
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (Congregation::where('access_code', $code)->exists());

        $this->access_code = $code;
        $this->resetErrorBag('access_code');
    }

    public function nextStep(): void
    {
        $this->validate($this->stepOneRules());
        $this->step = 2;
    }

    public function previousStep(): void
    {
        $this->step = 1;
    }

    public function goToStep(int $targetStep): void
    {
        if ($targetStep === 2 && $this->step === 1) {
            $this->nextStep();
            return;
        }

        if (in_array($targetStep, [1, 2], true)) {
            $this->step = $targetStep;
        }
    }

    public function register(): void
    {
        $this->access_code = Str::upper(trim($this->access_code));

        $validated = $this->validate(
            array_merge($this->stepOneRules(), $this->stepTwoRules())
        );

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => Str::lower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
            ]);

            $congregation = Congregation::create([
                'user_id' => $user->id,
                'name' => trim($validated['congregation_name']),
                'city' => trim($validated['city']),
                'access_code' => Str::upper($validated['access_code']),
            ]);

            Brother::create([
                'user_id' => $user->id,
                'congregation_id' => $congregation->id,
                'couple_id' => null,
                'name' => trim($validated['name']),
                'privilege' => 1, // Elder
                'genre' => 0,     // Male
                'age' => $validated['age'],
                'marital_status' => (bool) $validated['marital_status'],
                'baptized' => true,
                'last_asignation' => null,
            ]);
        });

        session()->flash('status', __('Congregation and administrator account created. You can now log in.'));

        $this->redirectRoute('login', navigate: true);
    }

    protected function stepOneRules(): array
    {
        return [
            'congregation_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'access_code' => ['required', 'string', 'size:6', 'alpha_num', 'unique:congregations,access_code'],
        ];
    }

    protected function stepTwoRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'marital_status' => ['required', 'integer', 'in:0,1'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    public function render()
    {
        return view('livewire.auth.congregation-register');
    }
}