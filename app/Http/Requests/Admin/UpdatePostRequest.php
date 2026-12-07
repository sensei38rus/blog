<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('post')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', Rule::in(['save', 'publish', 'unpublish', 'schedule'])],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10'],
            'published_at' => [
                'nullable',
                'date',
                Rule::requiredIf(fn (): bool => $this->input('action') === 'schedule'),
                Rule::when(
                    fn (): bool => $this->input('action') === 'schedule',
                    ['after:now'],
                ),
            ],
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
            'action.required' => 'Выберите действие.',
            'action.in' => 'Неизвестное действие.',
            'title.required' => 'Укажите заголовок.',
            'title.max' => 'Заголовок не должен быть длиннее 255 символов.',
            'excerpt.max' => 'Краткое описание не должно быть длиннее 500 символов.',
            'body.required' => 'Заполните текст публикации.',
            'body.min' => 'Текст публикации слишком короткий.',
            'published_at.required' => 'Укажите дату и время отложенной публикации.',
            'published_at.date' => 'Укажите корректную дату публикации.',
            'published_at.after' => 'Дата отложенной публикации должна быть в будущем.',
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
            'title' => 'заголовок',
            'excerpt' => 'краткое описание',
            'body' => 'текст',
            'published_at' => 'дата публикации',
        ];
    }
}
