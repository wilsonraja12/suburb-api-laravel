<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'feed_id' => 'required|integer',
            'content' => 'required|string',
            'media_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'media_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'media_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'target_institution' => 'required|string',
            'target_department' => 'required|string',
        ];
    }
}
