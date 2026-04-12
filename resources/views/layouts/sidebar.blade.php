<h5 class="text-white mb-4">Menu</h5>

@php
    $menus = config('roles')[auth()->user()->role] ?? [];
@endphp

<ul class="nav flex-column">

@foreach($menus as $menu)
    <li class="nav-item mb-2">
        <a href="{{ route($menu['route']) }}" class="nav-link text-white">
            {{ $menu['name'] }}
        </a>
    </li>
@endforeach

</ul>

<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-danger w-100">Logout</button>
</form>