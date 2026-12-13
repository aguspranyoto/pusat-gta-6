<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * @param  array<string, mixed>|list<array<string, mixed>>|null  $jsonLd
     */
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $ogImage = null,
        public string $ogType = 'website',
        public ?string $canonical = null,
        public string $robots = 'index, follow',
        public ?array $jsonLd = null,
        public bool $fullBleed = false,
        public bool $viewportLock = false,
        public bool $hideFooter = false,
    ) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
