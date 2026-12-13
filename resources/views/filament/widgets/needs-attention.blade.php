<x-filament-widgets::widget>
    <x-filament::section heading="Perlu Perhatian">
        <div class="cosmos-attention-grid">
            @forelse ($groups as $group)
            <section aria-label="{{ $group['title'] }}">
                <div class="cosmos-attention-heading">
                    <h3>{{ $group['title'] }} <span class="cosmos-attention-count">{{ $group['count'] }}</span></h3>
                    <a href="{{ $group['url'] }}">Lihat semua</a>
                </div>
                @foreach ($group['items'] as $item)
                    <a class="cosmos-attention-item" href="{{ $item['url'] }}">
                        <span class="cosmos-attention-copy">
                            <strong>{{ $item['label'] }}</strong>
                            <small>{{ $item['detail'] }}</small>
                        </span>
                        <span class="cosmos-attention-action">{{ $item['action'] }}</span>
                    </a>
                @endforeach
            </section>
            @empty
                <p class="cosmos-attention-empty">Tidak ada pekerjaan yang perlu ditindaklanjuti.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
