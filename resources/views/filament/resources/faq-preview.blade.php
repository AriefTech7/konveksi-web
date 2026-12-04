<div>
    <h2>{{ $faq->pertanyaan }}</h2>
    <div>{!! str($faq->jawaban)->sanitizeHtml() !!}</div>
    <p>Status: {{ $faq->is_published ? 'Published' : 'Draft' }}</p>
    <p>Urutan tampil: {{ $faq->sort_order }}</p>
    <p>Terakhir dipublikasikan: {{ $faq->published_at?->format('d M Y H:i') ?? '-' }}</p>
</div>
