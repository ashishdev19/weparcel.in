<?php

namespace App\Http\Requests\Parcel;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'merchant_id'       => ['required','numeric'],
            'category_id'       => ['required','numeric'],
            'weight'            => ['required','numeric'],
            'quantity'          => ['required','integer','min:1'],
            'product_name'      => ['required','string','max:191'],
            'customer_name'     => ['required','string','max:191'],
            'customer_address'  => ['required','string','max:191'],
            'customer_phone'    => ['required','string','digits:10'],
            'parcel_payment_method' => ['required','numeric'],
            'length'            => ['nullable','numeric','min:0'],
            'width'             => ['nullable','numeric','min:0'],
            'breadth'           => ['nullable','numeric','min:0'],
            'height'            => ['nullable','numeric','min:0']
        ];
    }

    public function messages() 
    {
        return [
            'parcel_payment_method'  => 'Please select your payment method'
        ];
    }
}
