<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\BookRequest;
use Illuminate\Validation\Rule;

class BookApiRequest extends BookRequest
{
    protected function prepareForValidation(): void
    {
        // При PATCH проверяем уникальность пары автор/название и при смене одного автора.
        if ($this->isMethod('PATCH') && $this->has('author_id') && !$this->has('title')) {
            $this->merge(['title' => $this->route('book')->title]);
        }
    }

    public function rules(): array
    {
        $book = $this->route('book');
        $id = $book?->id;
        $authorId = $this->input('author_id', $book?->author_id);

        // sometimes — не проверять отсутствующие поля PATCH.
        // required в обоих случаях не разрешает присылать null вместо значения.
        $required = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'author_id' => [...$required, 'integer', 'exists:authors,id'],
            'title' => [...$required, 'string', 'min:3', 'max:103',
                Rule::unique('books')->where('author_id', $authorId)->ignore($id)],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'isbn' => [...$required, 'string', 'regex:/^[0-9]{13}$/', Rule::unique('books')->ignore($id)],
            'pages' => [...$required, 'integer', 'between:1,10000'],
            'published_at' => [...$required, 'date_format:Y-m-d', 'before_or_equal:today', 'after_or_equal:1450-01-01'],
            'is_available' => [...$required, 'boolean'],
            'genres' => ['sometimes', 'array'],
            'genres.*' => ['integer', 'distinct', 'exists:genres,id'],
        ];
    }
}
