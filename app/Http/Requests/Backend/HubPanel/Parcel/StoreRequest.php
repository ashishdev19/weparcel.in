<?php

namespace App\Http\Requests\Backend\HubPanel\Parcel;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'pickup_phone' => 'required',
            'pickup_address' => 'required',
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric',
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'customer_address' => 'required',
            'parcel_payment_method' => 'required',
        ];
    }
} 