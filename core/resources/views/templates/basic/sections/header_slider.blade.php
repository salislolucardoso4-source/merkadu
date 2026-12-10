@php
    $headerSliders = \Illuminate\Support\Facades\Schema::hasTable('header_sliders')
        ? \App\HeaderSlider::active()->get()
        : collect();
    $fallbackGradients = [
        'linear-gradient(135deg, #0c355d 0%, #1565a8 52%, #1c7a3d 100%)',
        'linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #ff5a1f 100%)',
        'linear-gradient(135deg, #146b36 0%, #1e73b8 55%, #0c355d 100%)',
    ];
@endphp

@if($headerSliders->count() > 0)
<section class="merkadu-header-slider-section">
    <div class="container">
        <div id="merkaduHeaderSlider" class="carousel slide merkadu-hero-carousel" data-ride="carousel" data-interval="5000">
            @if($headerSliders->count() > 1)
            <ol class="carousel-indicators merkadu-hero-indicators">
                @foreach($headerSliders as $index => $slide)
                    <li data-target="#merkaduHeaderSlider" data-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
            @endif

            <div class="carousel-inner">
                @foreach($headerSliders as $index => $slide)
                    @php
                        $bgStyle = $slide->image_url
                            ? "background-image: url('" . e($slide->image_url) . "');"
                            : "background: " . $fallbackGradients[$index % count($fallbackGradients)] . ";";
                    @endphp
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="merkadu-hero-slide {{ $slide->image_url ? 'has-image' : 'no-image' }}" style="{{ $bgStyle }}">
                            <div class="merkadu-hero-overlay"></div>
                            <div class="merkadu-hero-content">
                                @if($slide->badge)
                                    <span class="merkadu-hero-badge">{{ __($slide->badge) }}</span>
                                @endif
                                <h1 class="merkadu-hero-title">{{ __($slide->title) }}</h1>
                                @if($slide->subtitle)
                                    <p class="merkadu-hero-subtitle">{{ __($slide->subtitle) }}</p>
                                @endif
                                @if($slide->button_text)
                                    <a href="{{ $slide->button_link ?: route('products') }}" class="merkadu-hero-btn">
                                        {{ __($slide->button_text) }} <i class="las la-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($headerSliders->count() > 1)
            <a class="carousel-control-prev merkadu-hero-control" href="#merkaduHeaderSlider" role="button" data-slide="prev" aria-label="Previous">
                <span class="merkadu-hero-arrow"><i class="las la-angle-left"></i></span>
            </a>
            <a class="carousel-control-next merkadu-hero-control" href="#merkaduHeaderSlider" role="button" data-slide="next" aria-label="Next">
                <span class="merkadu-hero-arrow"><i class="las la-angle-right"></i></span>
            </a>
            @endif
        </div>
    </div>
</section>
@endif
