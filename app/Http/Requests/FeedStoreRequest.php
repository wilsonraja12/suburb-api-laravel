<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeedStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content' => 'required|string',
            'media_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'media_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'media_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'media_4' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'media_5' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'target_institution' => 'required|string|max:255',
            'target_department' => 'required|string|max:255',
            
        ];
    }
}
