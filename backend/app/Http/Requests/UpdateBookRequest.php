<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|array',
            'name.ar' => 'sometimes|string',
            'name.en' => 'sometimes|string',
            'category_id' => 'sometimes|required|exists:categories,id',
            'author' => 'sometimes|required|array',
            'author.ar' => 'sometimes|string',
            'author.en' => 'sometimes|string',
            'description' => 'nullable|array',
            'quantity' => 'sometimes|required|integer|min:0',
            'price' => 'sometimes|required|numeric|min:0',
            'image' => 'nullable|image'
        ];
    }
}
