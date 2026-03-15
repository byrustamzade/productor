<?php

namespace App\Http\Requests\Admin\Integration;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Integration;

class EditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return user()->hasPermission('edit_integrations');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company' => 'required|exists:companies,id|unique:integrations,company_id,' . $this->integration->id,
            'image_base_url' => 'sometimes|nullable|url',
            'stock_update_time' => 'required|string|in:' . implode(',', array_keys(Integration::UPDATE_TIME)),
            'urls' => 'required|array|min:1',
            'urls.*' => 'required|url',
            'type' => 'required|in:xml,api',
            'username' => 'sometimes',
            'password' => 'sometimes',
            'token' => 'sometimes',
            'login_type' => 'sometimes',
            'options' => 'sometimes|json',
            'is_active' => 'required|boolean'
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
