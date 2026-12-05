<aside class="sidebar hd-sidebar" id="sidebar">
    <div class="hd-sidebar-brand">
        <a href="{{ url('/') }}" class="hd-brand-link" title="{{ config('app.name', 'Handesk') }}">
            <img src="{{ url('/images/handesk_small.png') }}" alt="{{ config('app.name', 'Handesk') }}">
            <span class="hd-brand-mark">H</span>
        </a>

        <button type="button" class="hd-sidebar-toggle-btn" onclick="toggleDesktopSidebar()" title="Collapse sidebar" aria-label="Collapse sidebar">
            <i class="fa fa-angle-double-left"></i>
        </button>

        <button type="button" class="hd-mobile-close" onclick="toggleSidebar(false)" aria-label="Close navigation">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <nav class="hd-sidebar-nav">
        @include('layouts.sidebar.tickets')

        @if (config('handesk.leads'))
            @include('layouts.sidebar.leads')
        @endif

        @if (config('handesk.roadmap'))
            @include('layouts.sidebar.roadmap')
        @endif

        @if (auth()->user()->can_see_reports)
            <h4>@icon(bar-chart) <span class="hd-section-text">{{ trans_choice('report.report', 2) }}</span></h4>
            <ul>
                @include('components.sidebarItem', ["url" => route('reports.index'), "title" => trans_choice('report.report', 2)])
                @include('components.sidebarItem', ["url" => route('reports.analytics'), "title" => trans_choice('report.analytics', 1)])
            </ul>
        @endif

        <h4>@icon(cog) <span class="hd-section-text">{{ trans_choice('admin.admin', 2) }}</span></h4>
        <ul>
            @include('components.sidebarItem', ["url" => route('teams.index'), "title" => trans_choice('team.team', 2)])
            @if(auth()->user()->admin)
                @include('components.sidebarItem', ["url" => route('users.index'), "title" => trans_choice('ticket.user', 2)])
                @include('components.sidebarItem', ["url" => route('settings.edit', 1), "title" => trans_choice('setting.setting', 2)])
                @include('components.sidebarItem', ["url" => route('ticketTypes.index', 1), "title" => trans_choice('ticket.ticketType', 2)])
            @endif
        </ul>
    </nav>
</aside>
