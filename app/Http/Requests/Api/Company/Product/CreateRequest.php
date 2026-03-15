<?php

namespace App\Http\Requests\Api\Company\Product;

use App\Traits\Validation\Product\CreateProductTrait;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\Validation\ValidationTrait;
use Illuminate\Support\Facades\DB;

class CreateRequest extends FormRequest
{
    use ValidationTrait, CreateProductTrait;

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

        if ($this->products) {
            $barcodes = array_column($this->products, 'barcode');
            $productIds = DB::table('products')->where('company_id', '=', user()->id)
                ->select('id')
                ->whereIn('barcode', $barcodes)
                ->get();

            $this->merge(['available_products' => $productIds]);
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

    protected function mergeRules(array $rules)
    {
        $this->rules = array_merge($this->rules, $rules);
    }
}
