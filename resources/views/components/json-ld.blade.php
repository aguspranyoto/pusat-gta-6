@props(['schema' => null])

@if (! empty($schema))
    @php
        $schemas = isset($schema['@context']) ? [$schema] : array_values(array_filter($schema));
    @endphp
    @foreach ($schemas as $item)
        <script type="application/ld+json">{!! json_encode($item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endforeach
@endif
