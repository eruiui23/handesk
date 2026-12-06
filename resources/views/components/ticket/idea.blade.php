@if( config('handesk.roadmap') )
    @if($ticket->getIdeaId())
        <a class="button secondary" href="{{ route('ideas.show', ["id" => $ticket->getIdeaId()]) }}" target="_blank">@icon(lightbulb-o) {{ __('ticket.seeIdea') }}</a>
    @else
        {{ Form::open(["url" => route('tickets.idea.store', $ticket), "class" => "hd-inline-form"]) }}
            <button class="secondary dropdown">@icon(lightbulb-o) {{ __('ticket.createIdea') }}</button>
        {{ Form::close() }}
    @endif
@endif
