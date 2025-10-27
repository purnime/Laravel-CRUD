<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\MainStatusEnum;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $statusValues = MainStatusEnum::values();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'qty' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:500'],
            'status' => ['nullable', 'in:' . implode(',', $statusValues)],
            'category_id' => ['required', 'string', 'max:255'],
        ];

        // Image rules
        if ($this->isMethod('post')) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        $allowedStatuses = implode(', ', MainStatusEnum::values());

        return [
            'name.required' => 'Product name is required.',
            'qty.required' => 'Quantity is required.',
            'qty.integer' => 'Quantity must be a number.',
            'qty.min' => 'Quantity must be at least 1.',
            'description.required' => 'Description is required.',
            'status.required' => 'Product status is required.',
            'status.in' => "Status must be one of: {$allowedStatuses}.",
            'image.required' => 'Product image is required.',
            'image.mimes' => 'Allowed image types: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Maximum image size is 2MB.',
             'category_id' => ['required', 'exists:categories,id'],
        ];
    }
}
