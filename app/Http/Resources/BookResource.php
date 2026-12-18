<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'author_id' => (int) $this->author_id,
            'title' => $this->title,
            'description' => $this->description,
            'isbn' => $this->isbn,
            'pages' => (int) $this->pages,
            'published_at' => $this->published_at?->format('Y-m-d'),
            'is_available' => (bool) $this->is_available,
            'author' => $this->whenLoaded('author', fn () => [
                'id' => (int) $this->author->id,
                'name' => $this->author->name,
                'country' => $this->author->country,
            ]),
            'genres' => $this->whenLoaded('genres', fn () => $this->genres->map(fn ($genre) => [
                'id' => (int) $genre->id, 'name' => $genre->name,
            ])->values()->all()),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
