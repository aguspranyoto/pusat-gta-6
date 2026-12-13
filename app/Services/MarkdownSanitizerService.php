<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class MarkdownSanitizerService
{
    /** @var array<string, list<string>> */
    private const ALLOWED_ARTICLE_TAGS = [
        'h2' => ['id'],
        'h3' => ['id'],
        'h4' => ['id'],
        'p' => [],
        'br' => [],
        'hr' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'blockquote' => [],
        'code' => ['class'],
        'pre' => [],
        'table' => [],
        'thead' => [],
        'tbody' => [],
        'tr' => [],
        'th' => ['scope'],
        'td' => [],
        'a' => ['href', 'title', 'rel', 'target'],
        'img' => ['src', 'alt', 'width', 'height', 'loading'],
        'figure' => [],
        'figcaption' => [],
        'kbd' => [],
    ];

    /**
     * Render Markdown UGC (thread forum, balasan, panduan mod) secara aman anti-XSS.
     */
    public function toHtml(string $rawMarkdown): string
    {
        $html = Str::markdown($rawMarkdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 10,
        ]);

        return $this->hardenLinks($html, isUgc: true);
    }

    /**
     * Sanitasi HTML editorial artikel dengan allowlist tag dan atribut ketat.
     */
    public function sanitizeArticleHtml(string $rawHtml): string
    {
        if (trim($rawHtml) === '') {
            return '';
        }

        $dom = $this->loadHtmlFragment($rawHtml);
        $wrapper = $dom->getElementById('pgta-root');

        if (! $wrapper instanceof DOMElement) {
            return '';
        }

        $this->sanitizeNodeChildren($wrapper);

        return $this->hardenLinks($this->extractInnerHtml($wrapper), isUgc: false);
    }

    /**
     * Menyuntikkan ID unik pada heading H2/H3 dan mengekstrak daftar isi (Table of Contents).
     *
     * @return array{html: string, toc: list<array{id: string, text: string, level: int}>}
     */
    public function extractTocAndAddHeadingIds(string $safeHtml): array
    {
        if (trim($safeHtml) === '') {
            return ['html' => '', 'toc' => []];
        }

        $dom = $this->loadHtmlFragment($safeHtml);
        $wrapper = $dom->getElementById('pgta-root');

        if (! $wrapper instanceof DOMElement) {
            return ['html' => $safeHtml, 'toc' => []];
        }

        $toc = [];
        $usedIds = [];

        foreach ($wrapper->getElementsByTagName('*') as $element) {
            $tag = strtolower($element->tagName);

            if ($tag !== 'h2' && $tag !== 'h3') {
                continue;
            }

            $text = trim($element->textContent);

            if ($text === '') {
                continue;
            }

            $baseId = Str::slug($text) ?: 'bagian';
            $id = $baseId;
            $counter = 2;

            while (in_array($id, $usedIds, true)) {
                $id = "{$baseId}-{$counter}";
                $counter++;
            }

            $usedIds[] = $id;
            $element->setAttribute('id', $id);
            $toc[] = [
                'id' => $id,
                'text' => $text,
                'level' => $tag === 'h2' ? 2 : 3,
            ];
        }

        return [
            'html' => $this->extractInnerHtml($wrapper),
            'toc' => $toc,
        ];
    }

    private function sanitizeNodeChildren(DOMNode $parent): void
    {
        $children = [];

        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if ($node->nodeType !== XML_ELEMENT_NODE || ! $node instanceof DOMElement) {
                $parent->removeChild($node);

                continue;
            }

            $tag = strtolower($node->tagName);

            // Hapus total tag berbahaya beserta seluruh isinya
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'form', 'input', 'textarea', 'button', 'meta', 'link'], true)) {
                $parent->removeChild($node);

                continue;
            }

            // Unwrap tag tidak diizinkan (pertahankan teks dalamnya)
            if (! array_key_exists($tag, self::ALLOWED_ARTICLE_TAGS)) {
                $this->sanitizeNodeChildren($node);

                while ($node->firstChild !== null) {
                    $parent->insertBefore($node->firstChild, $node);
                }

                $parent->removeChild($node);

                continue;
            }

            $allowedAttrs = self::ALLOWED_ARTICLE_TAGS[$tag];
            $attrNames = [];

            foreach ($node->attributes as $attr) {
                $attrNames[] = $attr->name;
            }

            foreach ($attrNames as $attrName) {
                $lowerAttr = strtolower($attrName);

                if (str_starts_with($lowerAttr, 'on') || ! in_array($lowerAttr, $allowedAttrs, true)) {
                    $node->removeAttribute($attrName);

                    continue;
                }

                $attrVal = trim($node->getAttribute($attrName));

                if ($lowerAttr === 'href' && ! $this->isSafeUrl($attrVal, allowAnchor: true)) {
                    $node->removeAttribute($attrName);
                }

                if ($lowerAttr === 'src' && ! $this->isSafeUrl($attrVal, allowAnchor: false)) {
                    $node->removeAttribute($attrName);
                }
            }

            if ($tag === 'img' && ! $node->hasAttribute('loading')) {
                $node->setAttribute('loading', 'lazy');
            }

            $this->sanitizeNodeChildren($node);
        }
    }

    private function hardenLinks(string $html, bool $isUgc): string
    {
        if (! str_contains($html, '<a')) {
            return $html;
        }

        $dom = $this->loadHtmlFragment($html);
        $wrapper = $dom->getElementById('pgta-root');

        if (! $wrapper instanceof DOMElement) {
            return $html;
        }

        $allowedInternal = config('moderation.allowed_internal_hosts', ['pusatgta6.id', 'www.pusatgta6.id']);

        foreach ($wrapper->getElementsByTagName('a') as $link) {
            $href = trim($link->getAttribute('href'));

            if (! $this->isSafeUrl($href, allowAnchor: true)) {
                $link->removeAttribute('href');
                $link->removeAttribute('target');
                $link->removeAttribute('rel');

                continue;
            }

            $host = strtolower((string) parse_url($href, PHP_URL_HOST));
            $isExternal = $host !== '' && ! in_array($host, $allowedInternal, true);

            if ($isExternal) {
                $link->setAttribute('target', '_blank');
                $link->setAttribute('rel', $isUgc ? 'ugc nofollow noopener noreferrer' : 'noopener noreferrer');
            } elseif ($isUgc) {
                $link->setAttribute('rel', 'ugc');
            }
        }

        return $this->extractInnerHtml($wrapper);
    }

    private function isSafeUrl(string $url, bool $allowAnchor): bool
    {
        if ($url === '') {
            return false;
        }

        if ($allowAnchor && str_starts_with($url, '#')) {
            return true;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    private function loadHtmlFragment(string $html): DOMDocument
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="pgta-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $dom;
    }

    private function extractInnerHtml(DOMElement $wrapper): string
    {
        $output = '';

        foreach ($wrapper->childNodes as $child) {
            $output .= $wrapper->ownerDocument?->saveHTML($child) ?? '';
        }

        return trim($output);
    }
}
