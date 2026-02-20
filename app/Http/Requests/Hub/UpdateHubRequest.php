<?php

namespace App\Http\Requests\Hub;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;

class UpdateHubRequest extends FormRequest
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
            // 'name'       => 'required|string|max:191|unique:hubs,name,'.Request::input('id'),
            'phone'      => ['required','numeric','digits:10'],
            'address'    => ['required','string','max:191'],
            'company_name' => 'required|string|max:191',
            'owner_name'   => 'required|string|max:191',
            'email'        => 'required|email|max:191',
            'photo'        => 'nullable|image|max:2048',
            'gst_no'       => 'required|string|max:50',
        ];
    }
}
