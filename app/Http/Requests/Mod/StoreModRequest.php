<?php

namespace App\Http\Requests\Mod;

use App\Enums\ModCategory;
use App\Rules\NoBlockedKeywords;
use App\Rules\TrustedModHostUrl;
use App\Rules\ValidYoutubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreModRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:6', 'max:180', $blocked],
            'creator_name' => ['required', 'string', 'min:2', 'max:120', $blocked],
            'category' => ['required', 'string', Rule::enum(ModCategory::class)],
            'game_version' => ['required', 'string', 'max:50'],
            'summary' => ['required', 'string', 'min:20', 'max:1200', $blocked],
            'install_guide' => ['required', 'string', 'min:20', 'max:12000', $blocked],
            'youtube_url' => ['nullable', 'string', 'max:255', new ValidYoutubeUrl],
            'external_download_url' => ['required', 'string', 'max:500', new TrustedModHostUrl],
            'screenshots' => ['required', 'array', 'min:1', 'max:4'],
            'screenshots.*' => [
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'screenshots.required' => 'Unggah minimal 1 screenshot tampilan mod (format JPG/PNG/WebP).',
            'screenshots.max' => 'Maksimal 4 screenshot per pengajuan mod.',
            'screenshots.*.max' => 'Ukuran setiap gambar maksimal 5 MB sebelum dikonversi otomatis ke WebP.',
        ];
    }
}
