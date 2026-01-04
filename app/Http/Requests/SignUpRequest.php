<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SignUpRequest extends FormRequest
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
            'age'=> 'required|int',
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'sexe' =>'required|string',
            'telephone' =>'required|int',
            'password' => 'required',
            'username' =>'required',
            'email' => 'required|string|email|max:255'
        ];
    }
}
