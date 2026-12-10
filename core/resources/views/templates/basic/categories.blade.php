@extends($activeTemplate .'layouts.master')

@section('content')
 <!-- Category Section Starts Here -->
 <div class="category-section padding-bottom padding-top">
    <div class="container">
        <div class="merkadu-categories-grid">
            @forelse ($all_categories as $item)
                <div class="cate-item">
                    <a href="{{ route('products.category', ['id'=>$item->id, 'slug'=>slug($item->name)]) }}" class="cate-inner">
                        <img class="w-100" src="{{ getImage(imagePath()['category']['path'].'/'.@$item->image, imagePath()['category']['size']) }}" alt="{{ _($item->name) }}">
                        <span class="line-limitation-1">{{ $item->name }}</span>
                    </a>
                </div>
            @empty
            <div class="w-100" style="grid-column: 1 / -1;">
                @if($all_categories->count() == 0)
                <div class="col-lg-12 mb-30">
                    @include($activeTemplate.'partials.empty_message', ['message' => __($empty_message)])
                </div>
                @endif
            </div>
            @endforelse
        </div>
        {{ $all_categories->links() }}
    </div>
</div>
<!-- Category Section Ends Here -->
@endsection


@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush


@push('meta-tags')
    @include('partials.seo')
@endpush
