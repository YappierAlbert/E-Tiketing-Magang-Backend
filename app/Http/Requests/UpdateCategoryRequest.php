<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Category;
use Illuminate\Validation\Rule;


class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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

                Rule::unique(Category::class)
                    ->ignore($this->route('category'))
            ],

            'name'=>[
                'required',
                'string',

                Rule::unique(Category::class)
                    ->ignore($this->route('category'))
            ],

            'description'=>[
                'nullable',
                'string',
                'max:500'
            ],

        ];
    }
}
