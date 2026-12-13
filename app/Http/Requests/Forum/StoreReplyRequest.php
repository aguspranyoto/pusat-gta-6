<?php

namespace App\Http\Requests\Forum;

use App\Models\Thread;
use App\Models\ThreadReply;
use App\Rules\NoBlockedKeywords;
use App\Rules\NoExternalLinksForNewUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Thread|null $thread */
        $thread = $this->route('thread');

        return $this->user() !== null
            && ! $this->user()->isCurrentlyBanned()
            && $thread !== null
            && (! $thread->is_locked || $this->user()->isStaff());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'website_hp' => ['nullable', 'max:0'],
            'parent_id' => ['nullable', 'integer', 'exists:thread_replies,id'],
            'body' => [
                'required',
                'string',
                'min:5',
                'max:8000',
                new NoBlockedKeywords,
                new NoExternalLinksForNewUser($this->user()),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $parentId = $this->input('parent_id');
                /** @var Thread|null $thread */
                $thread = $this->route('thread');

                if ($parentId === null || $parentId === '' || $thread === null) {
                    return;
                }

                $parent = ThreadReply::query()->find($parentId);

                if ($parent === null || $parent->thread_id !== $thread->id) {
                    $validator->errors()->add('parent_id', 'Balasan induk tidak valid untuk thread ini.');

                    return;
                }

                // Batasi kedalaman nested reply maksimal 1 tingkat
                if ($parent->parent_id !== null) {
                    $validator->errors()->add('parent_id', 'Balasan bertingkat dibatasi maksimal 1 tingkat kedalaman.');
                }
            },
        ];
    }
}
