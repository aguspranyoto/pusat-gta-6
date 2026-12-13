<?php

namespace App\Http\Requests\Forum;

use App\Models\Thread;
use App\Rules\NoBlockedKeywords;
use App\Rules\NoExternalLinksForNewUser;
use Illuminate\Foundation\Http\FormRequest;

class UpdateThreadRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Thread|null $thread */
        $thread = $this->route('thread');

        return $this->user() !== null
            && $thread !== null
            && $this->user()->can('update', $thread);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $newUserLinkRule = new NoExternalLinksForNewUser($this->user());
        $blockedKeywords = new NoBlockedKeywords;

        return [
            'category_id' => ['required', 'integer', 'exists:forum_categories,id'],
            'title' => ['required', 'string', 'min:8', 'max:180', $blockedKeywords, $newUserLinkRule],
            'body' => ['required', 'string', 'min:20', 'max:15000', $blockedKeywords, $newUserLinkRule],
        ];
    }
}
