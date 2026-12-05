<header class="hd-topbar">
    <div class="hd-topbar-left">
        <button type="button" class="hd-mobile-menu-btn" onclick="toggleSidebar()" aria-label="Toggle navigation">
            <i class="fa fa-bars"></i>
        </button>
        <div class="hd-topbar-context">
            <span class="hd-topbar-dot"></span>
            <span>{{ config('app.name', 'Handesk') }} Workspace</span>
        </div>
    </div>

    <div class="hd-topbar-right">
        <button type="button" class="hd-icon-btn" onclick="toggleTheme()" title="Toggle Dark/Light Mode" aria-label="Toggle theme">
            <i id="hd-theme-icon" class="fa fa-moon-o"></i>
        </button>

        <a href="{{ route('profile.show') }}" class="hd-user-pill" title="{{ auth()->user()->name }}">
            @include('components.gravatar', ["user" => auth()->user()])
            <span class="hd-user-name">{{ auth()->user()->name }}</span>
        </a>

        {{ Form::open(["url" => route('logout'), "class" => "hd-logout-form"]) }}
            <button type="submit" class="hd-icon-btn" title="Logout" aria-label="Logout">
                @icon(sign-out)
            </button>
        {{ Form::close() }}
    </div>
</header>
