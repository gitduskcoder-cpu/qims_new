<ul>

@foreach($sidebarModules as $title)

    <li class="menu-title">
        <span>{{ $title->name }}</span>
    </li>

    @foreach($title->children as $menu)

        @if($menu->children->count())

            <li class="submenu">

                <a href="javascript:void(0);">
                    <i class="{{ $menu->icon }}"></i> 
                    <span>{{ $menu->name }}</span>
                    <span class="menu-arrow"></span>
                </a>

                <ul>

                    @foreach($menu->children as $sub)

                        @if($sub->route && Route::has($sub->route))

                            <li>
                                <a href="{{ route($sub->route) }}">
                                    {{ $sub->name }}
                                </a>
                            </li>

                        @endif

                    @endforeach

                </ul>

            </li>

        @else

            @if($menu->route && Route::has($menu->route))

                <li>
                    <a href="{{ route($menu->route) }}">
                        <i class="{{ $menu->icon }}"></i> 
                        <span>{{ $menu->name }}</span>
                    </a>
                </li>

            @endif

        @endif

    @endforeach

@endforeach

</ul>