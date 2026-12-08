<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hasPassword = $this->user()?->password !== null;

        return [
            'current_password' => $hasPassword ? ['required', 'string', 'current_password'] : ['nullable', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
