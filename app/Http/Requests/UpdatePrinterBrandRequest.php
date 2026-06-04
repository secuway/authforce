<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdatePrinterBrandRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:printer_brands,name,' . $this->route('brand'),
            'logo' => 'nullable|string',
            'logoFile' => 'nullable|file|image',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'support_email' => 'nullable|email',
            'support_phone' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'De naam is verplicht.',
            'name.unique' => 'De naam moet uniek zijn.',
            'name.max' => 'De naam mag maximaal 255 tekens lang zijn.',
            'logo.image' => 'Het logo moet een afbeelding zijn.',
            'description.string' => 'De beschrijving moet een tekst zijn.',
            'website.url' => 'De website moet een URL zijn.',
            'support_email.email' => 'Het support e-mailadres moet een e-mailadres zijn.',
            'support_phone.string' => 'Het support telefoonnummer moet een tekst zijn.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->hasFile('logoFile')) {

            $logo = $this->file('logoFile');
            $fileName = Str::random(40) . '.' . $logo->getClientOriginalExtension();
            // Store logo in storage
            Storage::disk('public')->putFileAs('brands', $logo, $fileName);

            $this->merge([
                'logo' => $fileName,
            ]);
        }


        $this->merge([
            'name' => ucwords($this->name),
            'description' => ucfirst($this->description),
        ]);
    }

}
