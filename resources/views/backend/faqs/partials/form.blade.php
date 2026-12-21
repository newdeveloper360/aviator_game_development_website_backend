<x-admin.card>
    <form action="{{ $action }}" method="POST">
        @csrf
        @if($method !== 'POST') @method($method) @endif
        <div class="form-section-card mb-3">
            <div class="form-section-title">FAQ</div>
            <div class="form-section-body">
                <div class="mb-3">
                    <label class="form-label" for="faq-question">Question<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <input id="faq-question" type="text" name="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question', $faq?->question ?? '') }}" maxlength="500" placeholder="Question shown to visitors" required>
                    @error('question')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="faq-answer">Answer<span class="form-required-mark" aria-hidden="true">*</span></label>
                    <textarea id="faq-answer" name="answer" rows="8" class="form-control @error('answer') is-invalid @enderror" placeholder="Answer (plain text, line breaks are kept)" required>{{ old('answer', $faq?->answer ?? '') }}</textarea>
                    @error('answer')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="faq-sort-order">Sort order</label>
                    <input id="faq-sort-order" type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', optional($faq)->sort_order ?? 0) }}">
                    @error('sort_order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <p class="form-text mb-0">Lower numbers appear first on the FAQ page and under Services → Services questions.</p>
                </div>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" id="faq-is-active" value="1" @checked(old('is_active', $faq?->is_active ?? true))>
                    <label class="form-check-label" for="faq-is-active">Visible on website</label>
                </div>
                @error('is_active')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <button class="btn btn-admin-primary">Submit</button>
    </form>
</x-admin.card>
