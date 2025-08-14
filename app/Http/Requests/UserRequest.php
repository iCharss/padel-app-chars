<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:255',
            // 'role' => 'required|exists:roles,name',
        ];

        if ($this->isMethod('post')) {
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->whereNull('deleted_at'),
            ];
            $rules['password'] = 'required|string|min:1|confirmed';
        } else {
            $rules['email'] = 'sometimes|in:'.$this->user->email;
            $rules['password'] = 'nullable|string|min:1|confirmed';
        }

        return $rules;
    }

    public function messages()
    {
        $msg = 'messages';

        return [
            'name.required' => 'El campo Nombre es requerido.',
            'name.max' => 'El campo Nombre no puede exceder los 255 caracteres.',

            'email.required' => 'El campo E-mail es requerido.',
            'email.email' => 'El campo E-mail debe ser una dirección de correo válida.',
            'email.max' => 'El campo E-mail no puede exceder los 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'email.in' => 'El campo email no puede ser modificado',

            'password.required' => 'La contraseña es requerida',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'password.min' => 'La contraseña debe tener al menos 1 carácter.',

            // 'role.required' => 'El rol es obligatorio.',
            // 'role.exists' => 'El rol seleccionado no es válido.',
        ];
    }
}
