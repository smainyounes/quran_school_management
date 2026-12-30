<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const ATTEMPTS = 5;

    public function rules(): array
    {
        return ['as' => 'required|in:staff,student', 'login' => 'required|string|max:255', 'password' => 'required|string|max:255', 'remember' => 'boolean'];
    }

    /** Signs the person in, or fails with one message that does not reveal which part was wrong. */
    public function authenticate(): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey(), self::ATTEMPTS)) {
            throw ValidationException::withMessages(['login' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($this->throttleKey())])]);
        }

        $student = $this->input('as') === 'student';
        [$guard, $other, $column] = $student ? ['student', 'web', 'registration_number'] : ['web', 'student', 'email'];
        $credentials = [$column => Str::lower(trim($this->input('login'))), 'password' => $this->input('password')];

        if (! Auth::guard($guard)->validate($credentials)) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['login' => __('auth.failed')]);
        }

        $person = Auth::guard($guard)->getLastAttempted();
        if (! $student && ! $person->active) {
            throw ValidationException::withMessages(['login' => __('auth.suspended')]);
        }

        RateLimiter::clear($this->throttleKey());
        Auth::guard($other)->logout();
        Auth::guard($guard)->login($person, $this->boolean('remember'));
        $this->session()->regenerate();
    }

    private function throttleKey(): string
    {
        return 'login|'.$this->input('as').'|'.Str::lower(trim((string) $this->input('login'))).'|'.$this->ip();
    }
}
