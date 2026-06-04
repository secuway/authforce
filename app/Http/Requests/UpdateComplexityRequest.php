<?php

namespace App\Http\Requests;

use App\Models\PasswordComplexityRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateComplexityRequest extends FormRequest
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
            'description' => 'nullable|string|max:255',
            'length' => 'integer|min:8',
            'genkey' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    protected function prepareForValidation(): void
    {
        $nameExists = PasswordComplexityRule::where([
            ['name', $this->name],
            ['id', '!=', $this->complexity],
        ])->count();

        if ($nameExists) {
            $this->merge([
                'name' => $this->name . ' (' . $nameExists . ')',
            ]);
        }

        $currentComplexity = PasswordComplexityRule::find($this->complexity);

        if ($this->is_deletable === false) {
            $this->merge([
                'length' => $currentComplexity->length,
            ]);

        }

    }
}
