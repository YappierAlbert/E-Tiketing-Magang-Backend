<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [

        'code'=>[
            'required',
            'string',
            'max:10',
            'unique:categories,code'
        ],

        'name'=>[
            'required',
            'string',
            'max:100',
            'unique:categories,name'
        ],

        'description'=>[
            'nullable',
            'string',
            'max:500'
        ],

    ];
}
}
