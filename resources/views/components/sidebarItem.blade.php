@php
    $currentUrl = request()->fullUrlWithQuery([]);
    $isActive = $currentUrl === $url
        || (request()->is('tickets') && !request()->getQueryString() && str_contains($url, route('tickets.index') . '?all=true'))
        || (request()->is('leads') && !request()->getQueryString() && str_contains($url, route('leads.index') . '?all=true'));
@endphp
<li class="{{ $isActive ? 'active' : '' }}">
    <a href="{{ $url }}" class="hd-nav-link" title="{{ $title }}">
        <span class="hd-nav-label">{{ $title }}</span>
        @if( isset($count) )
            @include('components.sidebarLabel', compact("count"))
        @endif
    </a>
</li>
