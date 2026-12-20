<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Validates the credentials submitted to the login endpoint.
 */
final class LoginRequest extends FormRequest
{
    /**
     * Normalize the email address before authentication.
     */
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge([
                'email' => Str::lower(trim($email)),
            ]);
        }
    }

    /**
     * Determine whether the request may attempt authentication.
     *
     * @return bool Whether authentication is permitted.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Return the rules used to validate login input.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
