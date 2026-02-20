<?php

namespace App\Http\Requests\HubPanel\Parcel;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'merchant_id'           => ['required','numeric'],
            'shop_id'               => ['required','numeric'],
            'category_id'           => ['required','numeric'],
            'sender_name'           => ['required','string','max:191'],
            'customer_name'         => ['required','string','max:191'],
            'customer_address'      => ['required','string','max:191'],
            'customer_phone'        => ['required','string','digits:10'],
            'pickup_phone'          => ['required','string','digits:10'],
            'parcel_payment_method' => ['required','numeric'],
            'priority_id'           => ['nullable','numeric'],
            'fragileLiquid'         => ['nullable','string'],
        ];
    }
}
