@extends('layout.main')

@section('content')
<div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap">
        <div class="elementor elementor-element-full e-con-full e-flex e-con e-parent" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 20px;">
            <div class="hero-left" style="width: 100%; max-width: 1200px; text-align: center;">
                @if (isset($theraphy_cards) && Count($theraphy_cards) > 0)
                    <div class="therapy-cards">
                        <p class="therapy-label" style="font-size: 1.5rem; margin-bottom: 2rem; text-align: center;">Choose your path</p>
                        <div class="cards-row" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">
                            @foreach ($theraphy_cards as $theraphy_card)
                                <a data-type="{{ strtolower($theraphy_card->name) }}" data-id="{{ $theraphy_card->id }}"
                                    href="{{ route('web.funnel.index', ['theraphy_card_id' => $theraphy_card->id]) }}"
                                    class="card" style="min-width: 300px; max-width: 400px; padding: 50px 30px; transition: transform 0.3s ease;">
                                    <div class="card-icon" style="width: 80px; height: 80px; margin: 0 auto 20px;">
                                        @if (strtolower($theraphy_card->name) == 'individual')
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                                            </svg>
                                        @elseif(strtolower($theraphy_card->name) == 'couples' ||
                                              strtolower($theraphy_card->name) == 'family' ||
                                              strtolower($theraphy_card->name) == 'couple')
                                            <svg viewBox="0 0 24 24">
                                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 3C8.13 3 5 6.13 5 10c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-1.26c1.81-1.27 3-3.36 3-5.74 0-3.87-3.13-7-7-7zm1 13h-2v-1h2v1zm0-3H11v-1.08C9.28 11.5 8 9.88 8 8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 1.88-1.28 3.5-3 3.92V13z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="card-type" style="font-size: 1.6rem; font-weight: bold;">{{ ucfirst($theraphy_card->name) }}</div>
                                    <div class="card-desc" style="font-size: 1.2rem; margin-bottom: 25px;">{{ $theraphy_card->label }}</div>
                                    <div class="card-arrow">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M8.59 16.58L13.17 12 8.59 7.41 10 6l6 6-6 6z" />
                                        </svg>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="hero-left">
                        <p>Therapy options are being updated. Please check back soon.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    const card = document.querySelectorAll('.card');
    card.forEach((item) => {
        item.addEventListener('click', () => {
            let type = item.getAttribute('data-type');
            localStorage.setItem('type', type);
        });
    });
</script>
@endpush
