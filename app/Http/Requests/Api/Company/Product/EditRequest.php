<?php

namespace App\Http\Requests\Api\Company\Product;

use App\Traits\Validation\Product\EditProductTrait;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\Validation\ValidationTrait;
use Illuminate\Support\Facades\DB;

class EditRequest extends FormRequest
{
    use ValidationTrait, EditProductTrait;

    private $rules = [
        'products' => 'required|array|min:1|max:1000',
        'available_products' => 'sometimes'
    ];

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return user() && user()->api_integration;
    }

    public function prepareForValidation()
    {
        $this->validateProducts();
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

    protected function mergeRules(array $rules)
    {
        $this->rules = array_merge($this->rules, $rules);
    }
}
