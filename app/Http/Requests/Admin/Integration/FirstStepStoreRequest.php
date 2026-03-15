<?php

namespace App\Http\Requests\Admin\Integration;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Integration;

class FirstStepStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return user()->hasPermission('add_integrations');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company' => 'required|exists:companies,id,api_integration,0|unique:integrations,company_id',
            'image_base_url' => 'sometimes|nullable|string',
            'urls' => 'required|array|min:1',
            'stock_update_time' => 'required|string|in:' . implode(',', array_keys(Integration::UPDATE_TIME)),
            'urls.*' => 'required|url',
            'type' => 'required|in:xml,api',
            'username' => 'sometimes',
            'password' => 'sometimes',
            'token' => 'sometimes',
            'login_type' => 'sometimes',
            'options' => 'sometimes|json'
        ];
    }

    public function messages()
    {
        return [
            'urls.required' => "Please enter at least 1 url",
            'company.unique' => "For this company integration already exists"
        ];
    }
}
