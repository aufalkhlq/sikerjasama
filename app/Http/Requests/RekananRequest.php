<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RekananRequest extends FormRequest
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
            'name' => 'required|string',
            'npwp' => 'required|string',
            'nib' => 'required|string',
            'address' => 'required|string',
            'scan_npwp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'scan_nib'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'scan_akta' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }
}
