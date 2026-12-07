<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:100'],
            'author_email' => ['required', 'string', 'email', 'max:255'],
            'body' => ['required', 'string', 'min:5', 'max:3000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'author_name.required' => 'Укажите имя.',
            'author_name.max' => 'Имя не должно быть длиннее 100 символов.',
            'author_email.required' => 'Укажите email.',
            'author_email.email' => 'Укажите корректный email.',
            'body.required' => 'Напишите комментарий.',
            'body.min' => 'Комментарий слишком короткий.',
            'body.max' => 'Комментарий не должен быть длиннее 3000 символов.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'author_name' => 'имя',
            'author_email' => 'email',
            'body' => 'комментарий',
        ];
    }
}
