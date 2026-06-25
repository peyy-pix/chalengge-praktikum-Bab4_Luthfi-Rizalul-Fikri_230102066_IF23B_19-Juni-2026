<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        $categoryId = $this->route('category')->id;

        return [
            'name'        => ['required', 'string', 'min:3', 'max:100', Rule::unique('categories', 'name')->ignore($categoryId)],
            'slug'        => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($categoryId)],
            'description' => ['nullable', 'string'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'    => 'Nama kategori sudah digunakan.',
            'slug.unique'    => 'Slug sudah digunakan, coba ubah nama atau slug.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug'      => $this->slug ?: Str::slug($this->name),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}