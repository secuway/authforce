<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user()->isAdmin()) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|same:confirm_password|string|min:8',
            'is_enabled' => 'boolean',
            'is_local_user' => 'boolean',
            'role' => 'required|string|in:super_admin,admin,user,financial,read_only',
        ];
    }

    public function messages(): array
    {
        return [
            'role.in' => 'De rol kan niet leeg zijn.',
            'password.confirmed' => 'De wachtwoorden komen niet overeen.',
            'password.min' => 'Het wachtwoord moet minimaal 8 tekens lang zijn.',
            'password.required' => 'Het wachtwoord is verplicht.',
            'confirm_password.required' => 'Het bevestigen van het wachtwoord is verplicht.',
            'confirm_password.same' => 'De wachtwoorden komen niet overeen.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_local_user' => true,
        ]);

    }

}
