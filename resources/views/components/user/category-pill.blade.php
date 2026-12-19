@props(['active' => false, 'label' => '', 'href' => '#'])

<a href="{{ $href }}" class="bt-pill {{ $active ? 'is-active' : '' }}"
    @if ($active) aria-current="page" @endif>{{ $label }}</a>
