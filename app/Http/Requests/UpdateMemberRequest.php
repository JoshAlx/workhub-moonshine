<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->member->id,
            'phone' => 'nullable|string|max:20',
            'current_plan_id' => 'required|exists:plans,id', // Validamos que el plan exista
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string', // RUT, NIT, etc.
        ];
    }
}
