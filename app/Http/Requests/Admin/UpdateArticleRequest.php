<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleCategory;
use App\Models\Article;
use App\Rules\NotReservedSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Article|null $article */
        $article = $this->route('article');

        return [
            'title' => ['required', 'string', 'min:6', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('articles', 'slug')->ignore($article?->id),
                new NotReservedSlug,
            ],
            'category' => ['required', 'string', Rule::enum(ArticleCategory::class)],
            'excerpt' => ['required', 'string', 'min:20', 'max:600'],
            'content_html' => ['required', 'string', 'min:30'],
            'thumbnail' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'seo_title' => ['nullable', 'string', 'max:120'],
            'seo_description' => ['nullable', 'string', 'max:200'],
            'entity_type' => ['nullable', Rule::in(['character', 'faction', 'location', 'vehicle', 'weapon', 'mission', 'cheat'])],
            'infobox_text' => ['nullable', 'string', 'max:3000'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
