<?php

namespace App\Http\Requests\Admin\Brand;

use Illuminate\Foundation\Http\FormRequest;

class AddRequest extends FormRequest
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
            'company' => 'required|exists:companies,id,is_active,1',
            'name' => 'required',
            'description' => 'required',
            'is_active' => 'sometimes|boolean',
            'default_gender' => 'sometimes|nullable|exists:genders,id',
        ];
    }
}
