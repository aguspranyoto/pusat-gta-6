<?php

namespace App\Http\Requests\Profile;

use App\Models\User;
use App\Rules\NoBlockedKeywords;
use App\Rules\NotReservedSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'name' => ['required', 'string', 'min:2', 'max:120', new NoBlockedKeywords],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique(User::class, 'username')->ignore($userId),
                new NotReservedSlug,
            ],
            'bio' => ['nullable', 'string', 'max:280', new NoBlockedKeywords],
            'avatar' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
                'dimensions:min_width=128,min_height=128,max_width=4000,max_height=4000',
            ],
            'social_x' => ['nullable', 'url:https', 'max:200', 'regex:/^https:\/\/(www\.)?(x\.com|twitter\.com)\//i'],
            'social_instagram' => ['nullable', 'url:https', 'max:200', 'regex:/^https:\/\/(www\.)?instagram\.com\//i'],
            'social_youtube' => ['nullable', 'url:https', 'max:200', 'regex:/^https:\/\/(www\.)?(youtube\.com|youtu\.be)\//i'],
            'social_discord' => ['nullable', 'string', 'max:40', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'gamertag_platform' => ['nullable', Rule::in(['psn', 'xbox', 'steam', 'rockstar'])],
            'gamertag_id' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, garis bawah (_), dan tanda hubung (-).',
            'social_x.regex' => 'Tautan X/Twitter wajib menggunakan domain https://x.com/ atau https://twitter.com/.',
            'social_instagram.regex' => 'Tautan Instagram wajib menggunakan domain https://instagram.com/.',
            'social_youtube.regex' => 'Tautan YouTube wajib menggunakan domain https://youtube.com/.',
        ];
    }
}
