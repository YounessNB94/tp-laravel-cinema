@props(['field'])

@error($field)
    <span id="{{ $field }}-error" class="field-error" role="alert">{{ $message }}</span>
@enderror
