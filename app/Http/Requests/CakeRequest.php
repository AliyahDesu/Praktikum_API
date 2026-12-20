<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = $this->isMethod('PATCH') ? 'sometimes|required' : 'required';

        return [
            'name' => $rule . '|string|max:100',
            'flavor' => $rule . '|string|max:100',
            'price' => $rule . '|integer|min:0',
        ];
    }
}
