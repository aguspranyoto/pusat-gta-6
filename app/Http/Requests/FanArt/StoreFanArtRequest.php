<?php

namespace App\Http\Requests\FanArt;

use App\Enums\FanArtStyle;
use App\Rules\NoBlockedKeywords;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFanArtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isCurrentlyBanned();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $blocked = new NoBlockedKeywords;

        return [
            'website_hp' => ['nullable', 'max:0'],
            'title' => ['required', 'string', 'min:4', 'max:160', $blocked],
            'style_category' => ['required', 'string', Rule::enum(FanArtStyle::class)],
            'caption' => ['nullable', 'string', 'max:1000', $blocked],
            'social_link' => ['nullable', 'url:https', 'max:300'],
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:5120',
                'dimensions:min_width=300,min_height=200,max_width=6000,max_height=6000',
            ],
        ];
    }
}
