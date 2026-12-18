<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_available' => $this->boolean('is_available')]);
    }

    public function rules(): array
    {
        $id = $this->route('book')?->id;

        return [
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'title' => ['required', 'string', 'min:3', 'max:103',
                Rule::unique('books')->where('author_id', $this->input('author_id'))->ignore($id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'isbn' => ['required', 'string', 'regex:/^[0-9]{13}$/', Rule::unique('books')->ignore($id)],
            'pages' => ['required', 'integer', 'between:1,10000'],
            'published_at' => ['required', 'date_format:Y-m-d', 'before_or_equal:today', 'after_or_equal:1450-01-01'],
            'is_available' => ['required', 'boolean'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['integer', 'distinct', 'exists:genres,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'string' => 'Поле «:attribute» должно быть текстом.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'title.min' => 'Название — не менее :min символов.',
            'title.max' => 'Название — не более :max символов.',
            'title.unique' => 'У этого автора уже есть книга с таким названием.',
            'isbn.regex' => 'ISBN должен содержать ровно 13 цифр.',
            'isbn.unique' => 'Книга с таким ISBN уже существует.',
            'author_id.exists' => 'Выбранный автор не существует.',
            'between' => 'Поле «:attribute» — от :min до :max.',
            'max' => 'Поле «:attribute» слишком длинное (максимум :max).',
            'date_format' => 'Введите дату в формате ГГГГ-ММ-ДД.',
            'before_or_equal' => 'Дата не может быть в будущем.',
            'after_or_equal' => 'Дата издания должна быть не раньше 1450 года.',
            'boolean' => 'Поле «:attribute» должно быть логическим.',
            'array' => 'Жанры должны быть списком.',
            'genres.*.exists' => 'Выбранный жанр не существует.',
            'distinct' => 'Жанры не должны повторяться.',
        ];
    }

    public function attributes(): array
    {
        return [
            'author_id' => 'Автор', 'title' => 'Название', 'description' => 'Описание',
            'isbn' => 'ISBN', 'pages' => 'Количество страниц', 'published_at' => 'Дата издания',
            'is_available' => 'Наличие', 'genres' => 'Жанры', 'genres.*' => 'Жанр',
        ];
    }
}
