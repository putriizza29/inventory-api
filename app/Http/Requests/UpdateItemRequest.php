<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'        => isset($this->name) ? strip_tags(trim($this->name)) : $this->name,
            'description' => isset($this->description) ? strip_tags(trim($this->description)) : $this->description,
            'sku'         => isset($this->sku) ? strip_tags(trim($this->sku)) : $this->sku,
        ]);
    }

    public function rules(): array
    {
        $itemId = $this->route('item');

        return [
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
            'sku'         => 'nullable|string|max:100|unique:items,sku,' . $itemId,
            'category_id' => 'nullable|exists:categories,id',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}