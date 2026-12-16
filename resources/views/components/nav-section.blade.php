@props(['title', 'links'])

@php
    $visible = array_filter($links, fn ($resource) => Route::has($resource.'.index'), ARRAY_FILTER_USE_KEY);
    $active = request()->routeIs(...array_map(fn ($resource) => $resource.'.*', array_keys($links)));
@endphp

@if ($visible)
    <div @class(['nav-section', 'active' => $active])>
        <span>{{ $title }}</span>
        <div class="nav-links">
            @foreach ($visible as $resource => $label)
                <a href="{{ route($resource.'.index') }}"
                   @if (request()->routeIs($resource.'.*')) aria-current="{{ request()->routeIs($resource.'.index') ? 'page' : 'location' }}" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
@endif
