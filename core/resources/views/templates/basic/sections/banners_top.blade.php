@php
    $banners = getContent('banners_top.element');
@endphp

@if($banners && $banners->count() > 0)
<div class="merkadu-banner-grid">
    @foreach ($banners as $banner)
        <a href="{{ $banner->data_values->link }}" class="merkadu-banner-card">
            <span class="badge badge--lg abs--badge badge-{{ $banner->labelText($banner->data_values->label_background) }}">
                @lang(@$banner->data_values->label)
            </span>
            <div class="merkadu-banner-thumb">
                <img src="{{ getImage('assets/images/frontend/banners_top/'.$banner->data_values->image, $banner->data_values->size) }}" alt="@lang(@$banner->data_values->title)">
            </div>
            <div class="merkadu-banner-overlay">
                <h6 class="title">@lang(@$banner->data_values->title)</h6>
            </div>
        </a>
    @endforeach
</div>
@endif
