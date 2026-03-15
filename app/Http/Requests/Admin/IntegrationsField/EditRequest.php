<?php

namespace App\Http\Requests\Admin\IntegrationsField;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\IntegrationField;

class EditRequest extends FormRequest
{
    private $rules = [
        'type' => 'required',
        'display_name' => 'required',
        'order' => 'required',
        'is_active' => 'sometimes|boolean',
        'api_show' => 'sometimes|boolean'
    ];

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function prepareForValidation()
    {
        $this->rules['key'] = 'required|unique:integration_fields,key,' . $this->integration_field->id;

        if ($this->key && in_array($this->key, IntegrationField::REQUIRED_FIELDS, true) && !$this->is_active) {
            $this->rules['field_must_be_active'] = 'required';
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return $this->rules;
    }

    public function messages()
    {
        return [
            'field_must_be_active.required' => "This field must be always active"
        ];
    }
}
