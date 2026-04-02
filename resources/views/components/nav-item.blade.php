@props(['title', 'icon', 'routes'])
<li class="nav-item">
    <a href="{{ route($routes[0]) }}" class="nav-link {{ request()->routeIs($routes) ? 'active' : '' }}">
        <i class="nav-icon {{ $icon }}"></i>
        <p>{{ $title }}</p>
    </a>
</li>