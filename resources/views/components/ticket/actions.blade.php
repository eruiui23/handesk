@if($ticket->status == App\Ticket::STATUS_SOLVED)
    @if($ticket->issue()->id())
        @include('components.ticket.issue')
    @endif
    {{ Form::open(["url" => route('tickets.reopen', $ticket), "class" => "hd-inline-form"]) }}
        <button class="button secondary">{{ __('ticket.reopen') }}</button>
    {{ Form::close() }}
@else
    @include('components.ticket.escalate')
    @include('components.ticket.idea')
    @include('components.ticket.issue')
@endif
