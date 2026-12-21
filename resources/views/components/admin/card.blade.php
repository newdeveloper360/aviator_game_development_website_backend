<div {{ $attributes->merge(['class' => 'admin-card']) }}>
    @isset($title)
        <div class="admin-card-header">{{ $title }}</div>
    @endisset
    <div class="admin-card-body">
        {{ $slot }}
    </div>
</div>
