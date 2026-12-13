<?php

namespace App\Http\Requests\Admin;

use App\Enums\MapMarkerCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMapMarkerRequest extends FormRequest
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
        return [
            'category' => ['required', 'string', Rule::enum(MapMarkerCategory::class)],
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:1500'],
            'lat_coord' => ['required', 'numeric', 'between:0,1400'],
            'lng_coord' => ['required', 'numeric', 'between:0,2000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'region' => ['nullable', 'string', 'max:80'],
            'reward' => ['nullable', 'string', 'max:120'],
            'unlock_requirement' => ['nullable', 'string', 'max:160'],
            'related_article_section' => ['nullable', Rule::in(['berita', 'lore', 'guides', 'cheats'])],
            'related_article_slug' => ['nullable', 'string', 'max:180', 'exists:articles,slug'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
