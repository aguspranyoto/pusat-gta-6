<?php

namespace App\Http\Requests\Forum;

use App\Rules\NoBlockedKeywords;
use App\Rules\NoExternalLinksForNewUser;
use Illuminate\Foundation\Http\FormRequest;

class StoreThreadRequest extends FormRequest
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
        $newUserLinkRule = new NoExternalLinksForNewUser($this->user());
        $blockedKeywords = new NoBlockedKeywords;

        return [
            'website_hp' => ['nullable', 'max:0'],
            'category_id' => ['required', 'integer', 'exists:forum_categories,id'],
            'title' => ['required', 'string', 'min:8', 'max:180', $blockedKeywords, $newUserLinkRule],
            'body' => ['required', 'string', 'min:20', 'max:15000', $blockedKeywords, $newUserLinkRule],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori forum terlebih dahulu.',
            'title.min' => 'Judul thread minimal 8 karakter agar jelas dibaca anggota lain.',
            'body.min' => 'Isi thread minimal 20 karakter.',
        ];
    }
}
