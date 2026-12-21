<article class="card blog-card mb-4">
    @isset($title)
        <header class="card-header bg-white fw-semibold">{{ $title }}</header>
    @endisset
    <section class="card-body">
        {{ $slot }}
    </section>
</article>
