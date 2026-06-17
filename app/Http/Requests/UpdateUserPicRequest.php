<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserPicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = (int) $this->route('id'); // penting: param 'id' (bukan akun_rekanan)

        return [
            'name'     => ['required', 'string'],
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($id)],
            'no_wa'    => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }
}
