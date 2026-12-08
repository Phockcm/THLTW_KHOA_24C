<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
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
        return [
            'shipping_name' => ['sometimes', 'required', 'string', 'max:255'],
            'shipping_phone' => ['sometimes', 'required', 'string', 'max:20'],
            'shipping_address' => ['sometimes', 'required', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
            'shipping_fee' => ['sometimes', 'numeric', 'min:0'],
            'payment_method' => ['sometimes', Rule::in(['cod', 'bank_transfer', 'vnpay', 'momo'])],
            'payment_status' => ['sometimes', Rule::in(['unpaid', 'paid', 'refunded'])],
            'status' => ['sometimes', Rule::in(['pending', 'confirmed', 'shipping', 'completed', 'cancelled'])],
        ];
    }
}
