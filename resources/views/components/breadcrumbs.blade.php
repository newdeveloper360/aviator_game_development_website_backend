@props([
    'items' => [],
])

@php
    $items = array_values($items);
@endphp

@if(count($items) > 0)
<nav class="breadcrumb-bar" aria-label="Breadcrumb">
    <div class="breadcrumb-bar-track">
        <ol class="breadcrumb-bar-list">
            @foreach($items as $index => $item)
                <li class="breadcrumb-bar-item @if($loop->last) is-current @endif" @if($loop->last) aria-current="page" @endif>
                    @if(!$loop->last && filled($item['url'] ?? null))
                        <a href="{{ $item['url'] }}" class="breadcrumb-bar-link">
                            @if($loop->first)
                                <i class="bi bi-house-door-fill breadcrumb-bar-home-icon" aria-hidden="true"></i>
                                <span class="visually-hidden">{{ $item['label'] }}</span>
                                <span class="d-none d-sm-inline">{{ $item['label'] }}</span>
                            @else
                                {{ $item['label'] }}
                            @endif
                        </a>
                    @else
                        <span class="breadcrumb-bar-current">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>
@push('meta')
@php
    $list = [];
    $last = count($items) - 1;
    foreach ($items as $i => $item) {
        $entry = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['label'],
        ];
        $itemUrl = $item['url'] ?? null;
        if ($itemUrl === null && $i === $last) {
            $itemUrl = url()->current();
        }
        if (! empty($itemUrl)) {
            $entry['item'] = $itemUrl;
        }
        $list[] = $entry;
    }
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush
@endif
