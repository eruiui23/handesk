@if($ticket->isEscalated() )
    @if($ticket->status < App\Ticket::STATUS_CLOSED)
        <div class="hd-escalated-banner">
            {{ Form::open(["url" => route('tickets.escalate.destroy', $ticket), "method" => "delete", "class" => "hd-inline-form"]) }}
                <span>@icon(flag) {!! __('ticket.escalatedDesc') !!}</span>
                <button class="primary">@icon(flag) {{ __('ticket.de-escalate') }}</button>
            {{ Form::close() }}
        </div>
    @endif
@else
    {{ Form::open(["url" => route('tickets.escalate.store', $ticket), "class" => "hd-inline-form"]) }}
        <button class="secondary">@icon(flag) {{ __('ticket.escalate') }}</button>
    {{ Form::close() }}
@endif
