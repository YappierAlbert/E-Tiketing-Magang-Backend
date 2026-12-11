<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],

            'email' => [
                'required',
                'email',
                Rule::unique(User::class)->ignore($this->route('user')),
            ],

            'role_id' => [
                'required',
                'exists:roles,id'
            ],

            'instance_name' => [
                'nullable',
                'string',
                'max:255'
            ],

            'password' => [
                'nullable',
                'confirmed',
                'min:8'
            ],
        ];
    }
}
