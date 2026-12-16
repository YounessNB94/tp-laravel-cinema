@props(['href' => null, 'type' => 'button'])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class('action-button') }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class('action-button') }}>{{ $slot }}</button>
@endif
