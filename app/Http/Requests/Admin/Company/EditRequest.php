<?php

namespace App\Http\Requests\Admin\Company;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class EditRequest extends FormRequest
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
            'partner' => 'required|exists:partners,id',
            'name' => 'required|unique:companies,name,' . $this->company->id,
            'username' => 'required_if:api_integration,true|nullable|unique:companies,username,' . $this->company->id,
            'password' => [
                Rule::requiredIf(function () {
                    return $this->api_integration && empty($this->company->password);
                }),
                Password::min(6)->letters()->numbers()->mixedCase()->symbols()->sometimes()
            ],
            'description' => 'required',
            'stock_limit' => 'required|min:0|max:2000000',
            'is_active' => 'sometimes|boolean',
            'api_integration' => 'required|boolean',
            'price_point_problem' => 'required|boolean',
            'margin' => 'required|numeric|min:0|max:9999.999',
            'extra_charge' => 'required|numeric|min:0|max:9999.999'
        ];
    }
}
