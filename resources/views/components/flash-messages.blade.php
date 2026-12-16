@foreach (['success' => 'status', 'error' => 'alert'] as $type => $role)
    @if (session()->has($type))
        <p class="flash flash-{{ $type }}" role="{{ $role }}">{{ session($type) }}</p>
    @endif
@endforeach
