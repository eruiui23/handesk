@if(auth()->user()->admin)
    <h4>@icon(road) <span class="hd-section-text">{{ __('idea.roadmap') }}</span></h4>
    <ul>
        @include('components.sidebarItem', ["url" => route('ideas.index').'?pending=true', "title" => trans_choice('idea.pendingIdea', 2)])
        @include('components.sidebarItem', ["url" => route('ideas.index').'?ongoing=true', "title" => trans_choice('idea.idea', 2)])
        @include('components.sidebarItem', ["url" => route('roadmap.index'), "title" => trans_choice('idea.roadmap', 1)])
    </ul>
@endif
