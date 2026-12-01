<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCareerRequest extends FormRequest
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
     *  @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'manager_name' => 'required|string|min:2|max:100',
            'season' => 'required|string|regex:/^\d{4}\/\d{2}$/',
            'league' => 'required|string|min:2|max:100',
            'team_type' => 'required|string|in:existing,created',
            'competitions' => 'nullable|array',
            'competitions.*' => 'string|max:100',
        ];
    }
}
