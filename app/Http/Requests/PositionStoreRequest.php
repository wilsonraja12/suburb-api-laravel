<?php

namespace App\Http\Requests;

use App\Http\Resources\DepartmentResource;
use Illuminate\Foundation\Http\FormRequest;

class PositionStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'institution_id' => 'required|integer',
            'department_id' => 'required|integer',
        ];
    }
}
