<div id="ticket-info" class="hd-ticket-info">
    <div class="hd-ticket-badges">
        @busy <span class="label ticket-status-{{ $ticket->statusName() }}">{{ __("ticket." . $ticket->statusName() ) }}</span>
        @busy <span class="label ticket-priority-{{ $ticket->priorityName() }}">{{ __("ticket." . $ticket->priorityName() ) }}</span>
        @busy <span class="label" style="background-color:{{ $ticket->type->color ?? '#64748b' }}; color:#fff;">{{ $ticket->type->name ?? '--' }}</span>
        <span class="hd-ticket-meta-text">
            {{ $ticket->created_at->diffForHumans() }} · {{ $ticket->requester->name }} &lt;{{ $ticket->requester->email }}&gt;
        </span>
        <button type="button" class="hd-edit-inline-btn" title="Edit Ticket" onClick="$('#ticket-info').hide(); $('#ticket-edit').show()">
            @icon(pencil) Edit
        </button>
    </div>

    @if($ticket->subject || $ticket->summary)
        <div class="hd-ticket-summary">
            @if($ticket->subject)
                <div class="hd-ticket-subject">{{ $ticket->subject }}</div>
            @endif
            @if($ticket->summary)
                <p class="hd-ticket-summary-text">{{ $ticket->summary }}</p>
            @endif
        </div>
    @endif
</div>

<div id="ticket-edit" class="hidden hd-ticket-edit-card">
    {{ Form::open(["url" => route("tickets.update", $ticket), "method" => "PUT"]) }}
    <div class="hd-ticket-edit-grid">
        <div>
            <label>Priority</label>
            <select name="priority">
                <option value="{{ \App\Ticket::PRIORITY_LOW }}" @if($ticket->priority == App\Ticket::PRIORITY_LOW) selected @endif>{{ __("ticket.low") }}</option>
                <option value="{{ \App\Ticket::PRIORITY_NORMAL }}" @if($ticket->priority == App\Ticket::PRIORITY_NORMAL) selected @endif>{{ __("ticket.normal") }}</option>
                <option value="{{ \App\Ticket::PRIORITY_HIGH }}" @if($ticket->priority == App\Ticket::PRIORITY_HIGH) selected @endif>{{ __("ticket.high") }}</option>
                <option value="{{ \App\Ticket::PRIORITY_BLOCKER }}" @if($ticket->priority == App\Ticket::PRIORITY_BLOCKER) selected @endif>{{ __("ticket.blocker") }}</option>
            </select>
        </div>
        <div>
            <label>Type</label>
            <select name="type">
                @foreach(\App\TicketType::all() as $type)
                    <option value="{{ $type->id }}" @if($ticket->type && $type->id == $ticket->type->id) selected @endif>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Requester Name</label>
            <input name="requester[name]" value="{{ $ticket->requester->name }}">
        </div>
        <div>
            <label>Requester Email</label>
            <input name="requester[email]" value="{{ $ticket->requester->email }}">
        </div>
        <div class="hd-span-2">
            <label>Subject</label>
            <input name="subject" placeholder="Subject" value="{{ $ticket->subject }}">
        </div>
        <div class="hd-span-2">
            <label>Summary</label>
            <textarea name="summary" placeholder="Summary" rows="3">{{ $ticket->summary }}</textarea>
        </div>
    </div>
    <div class="hd-ticket-edit-actions">
        <button type="button" class="button secondary" onClick="$('#ticket-edit').hide(); $('#ticket-info').show()">Cancel</button>
        <button type="submit" class="button primary">{{ __("ticket.update") }}</button>
    </div>
    {{ Form::close() }}
</div>
