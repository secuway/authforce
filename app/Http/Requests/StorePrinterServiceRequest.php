<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePrinterServiceRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'location' => 'string',
            'uuid' => 'required|string',
            'password' => 'required|string',
            'contact_name' => 'string',
            'contact_email' => 'email',
            'contact_phone' => 'string',
            'new_printer_brand' => 'string|nullable',
            'new_printer_model' => 'string|nullable',
            'printer_brand' => 'int|nullable',
            'printer_model' => 'int|nullable',
            'new_printer_driver' => 'file|mimes:zip|nullable',
            'printer_driver' => 'int|nullable',
            'new_printer_inf_file' => 'string|nullable',
            'printer_inf_file' => 'int|nullable',
            'inf_file' => 'sometimes|required|int',
            'printer_name' => 'required|string',
            'printer_location' => 'string',
            'printer_ip' => 'required|string',
            'printer_mac' => 'string|nullable',
            'printer_drawer' => 'required|int|min:1',
            'printer_status' => 'required|string|in:online,offline',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'connection_code' => base64_encode($this->uuid . ':' . $this->password),
        ]);
    }
}
