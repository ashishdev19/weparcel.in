<?php

namespace App\Http\Requests\Hub;

use Illuminate\Foundation\Http\FormRequest;

class StoreHubRequest extends FormRequest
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
            // 'name'       => ['required','string','unique:hubs','max:191'],
            'phone'      => ['required','numeric','digits:10'],
            'address'    => ['required','string','max:191'],
            'company_name' => ['required','string','max:191'],
            'owner_name'   => ['required','string','max:191'],
            'email'        => ['required','email','max:191'],
            // 'photo'        => ['nullable','image','max:2048'],
            'photo'        => ['nullable', 'file', 'max:2048', function($attribute, $value, $fail) {
                if ($value) {
                    $allowed = ['jpg', 'jpeg', 'png'];
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowed)) {
                        $fail('The '.$attribute.' must be a file of type: jpeg, jpg, png.');
                    }
                }
            }],
            'gst_no'       => ['required','string','max:50'],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
            'lat'          => ['nullable','string'],
            'long'         => ['nullable','string'],
            'current_balance' => ['nullable','numeric'],
            'status'       => ['nullable','integer'],
        ];
    }
}
