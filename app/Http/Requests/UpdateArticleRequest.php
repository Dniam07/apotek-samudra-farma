<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'article_category_id' => ['required', 'exists:article_categories,id'],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'warning_note' => ['nullable', 'string'],
            'related_medicine_id' => ['nullable', 'exists:medicines,id'],
            'read_time' => ['required', 'integer', 'min:1', 'max:60'],
            'is_published' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}