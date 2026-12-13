<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSponsoredSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'placement' => ['required', Rule::in(['home_banner', 'sidebar_card', 'article_bottom', 'forum_sidebar'])],
            'slot_type' => ['required', Rule::in(['sponsored', 'affiliate'])],
            'title' => ['required', 'string', 'min:4', 'max:140'],
            'description' => ['nullable', 'string', 'max:240'],
            'target_url' => ['required', 'url:https', 'max:500'],
            'badge_label' => ['required', 'string', 'max:40'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
