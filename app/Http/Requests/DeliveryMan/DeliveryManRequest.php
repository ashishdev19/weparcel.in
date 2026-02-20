<?php

namespace App\Http\Requests\DeliveryMan;

use App\Models\Backend\DeliveryMan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\Rule;

class DeliveryManRequest extends FormRequest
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
        $id = $this->route('id');
        if ($id) {
            $user   = DeliveryMan::findOrFail($id);
            $userID = $user->user_id;

            $email    = ['required', 'email', 'string', Rule::unique("users", "email")->ignore($userID)];
            $mobile   = ['required', 'numeric','digits:10', Rule::unique("users", "mobile")->ignore($userID)];
            $password = ['nullable'];
            $image_id = ['nullable', 'file', 'max:5098', function($attribute, $value, $fail) {
                if ($value) {
                    $allowed = ['jpg', 'jpeg', 'png'];
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowed)) {
                        $fail('The '.$attribute.' must be a file of type: jpeg, jpg, png.');
                    }
                }
            }];
            $driving_license_image_id = ['nullable', 'file', 'max:5098', function($attribute, $value, $fail) {
                if ($value) {
                    $allowed = ['jpg', 'jpeg', 'png'];
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowed)) {
                        $fail('The '.$attribute.' must be a file of type: jpeg, jpg, png.');
                    }
                }
            }];
        } else {
            $email    = ['required', 'email', 'string', 'unique:users,email'];
            $mobile   = ['required', 'numeric','digits:10', 'unique:users,mobile'];
            $password = ['required', 'min:6'];
            $image_id = ['required', 'file', 'max:5098', function($attribute, $value, $fail) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $ext = strtolower($value->getClientOriginalExtension());
                if (!in_array($ext, $allowed)) {
                    $fail('The '.$attribute.' must be a file of type: jpeg, jpg, png.');
                }
            }];
            $driving_license_image_id = ['required', 'file', 'max:5098', function($attribute, $value, $fail) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $ext = strtolower($value->getClientOriginalExtension());
                if (!in_array($ext, $allowed)) {
                    $fail('The '.$attribute.' must be a file of type: jpeg, jpg, png.');
                }
            }];
        }

        return [
            'name'                       => ['required', 'string','max:191'],
            'email'                      => $email,
            'password'                   => $password,
            'mobile'                     => $mobile,
            'address'                    => ['required','string', 'max:200'],
            'hub_id'                     => ['required', 'numeric'],
            'lat'                        => ['nullable', 'numeric'],
            'long'                       => ['nullable', 'numeric'],
            'delivery_charge'            => ['nullable', 'numeric'],
            'pickup_charge'              => ['nullable', 'numeric'],
            'return_charge'              => ['nullable', 'numeric'],
            'opening_balance'            => ['nullable', 'numeric'],
            'status'                     => ['required', 'numeric'],
            'image_id'                   => $image_id,
            'driving_license_image_id'   => $driving_license_image_id,
            'salary'                     => ['nullable', 'numeric']

        ];
    }

    public function attributes()
    {
        return [
            'name'                       => trans('validation.attributes.name'),
            'status'                     => trans('validation.attributes.status'),
            'email'                      => trans('validation.attributes.email'),
            'mobile'                     => trans('validation.attributes.phone'),
            'address'                    => trans('validation.attributes.address'),
            'hub_id'                     => trans('validation.attributes.hub_id'),
            'opening_balance'            => trans('validation.attributes.opening_balance'),
            'delivery_charge'            => trans('validation.attributes.delivery_charge'),
            'pickup_charge'              => trans('validation.attributes.pickup_charge'),
            'return_charge'              => trans('validation.attributes.return_charge'),
            'image_id'                   => trans('validation.attributes.image_id'),
            'driving_license_image_id'   => trans('validation.attributes.driving_license_image_id'),
        ];
    }


}
