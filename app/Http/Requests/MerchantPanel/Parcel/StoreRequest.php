<?php

namespace App\Http\Requests\MerchantPanel\Parcel;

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
            'shop_id'               => ['required','numeric'],
            'category_id'           => ['required','numeric'],
            'product_name'          => ['required','string','max:191'],
            'customer_name'         => ['required','string','max:191'],
            'customer_address'      => ['required','string','max:2000'],
            'customer_phone'        => ['required','string','digits:10'],
            'pickup_phone'          => ['required','string','digits:10'],
            'pickup_address'        => ['required','string','max:2000'],
            'weight'                => ['required','numeric','min:0.01'],
            'packaging_id'          => ['required','numeric'],
            'priority_id'           => ['required','numeric'],
            'parcel_payment_method' => ['required','numeric','in:1,2'],
            'cash_collection'       => ['required_if:parcel_payment_method,1','numeric','min:0'],
            'invoice_no'            => ['nullable','string','max:191'],
            'invoice_file'          => ['nullable','file','mimes:pdf,jpg,jpeg,png','max:2048'],
            'note'                  => ['nullable','string','max:500'],
            'length'                => ['nullable','numeric','min:0'],
            'breadth'               => ['nullable','numeric','min:0'],
            'height'                => ['nullable','numeric','min:0'],
        ];
    }

    public function messages() 
    {
        return [
            'parcel_payment_method.required'        => 'Please select your payment method',
            'parcel_payment_method.in'              => 'Invalid payment method selected',
            'cash_collection.required_if'           => 'Cash collection amount is required for COD orders',
            'cash_collection.min'                   => 'Cash collection amount must be greater than 0 for COD orders',
            'product_name.required'                 => 'Product name is required',
            'weight.required'                       => 'Weight is required',
            'weight.min'                           => 'Weight must be greater than 0',
            'packaging_id.required'                 => 'Please select a packaging option',
            'priority_id.required'                  => 'Please select a priority level',
        ];
    }
}
