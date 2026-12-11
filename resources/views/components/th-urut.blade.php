@props(['kolom', 'label'])

@php
    $arah = (request('urut') === $kolom && request('arah') === 'asc') ? 'desc' : 'asc';
@endphp

<th>
    <a class="text-decoration-none text-dark" href="{{ request()->fullUrlWithQuery(['urut' => $kolom, 'arah' => $arah]) }}">
        {{ $label }}
        @if(request('urut') === $kolom)
            {{ request('arah') === 'asc' ? '▲' : '▼' }}
        @endif
    </a>
</th>