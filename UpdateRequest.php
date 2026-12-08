<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                // Игнорируем текущего пользователя при проверке уникальности
                Rule::unique('users')->ignore($this->route('student')->id)
            ],
            'password' => ['nullable', 'string', 'min:8'], // Пароль необязателен при обновлении
        ];
    }
}