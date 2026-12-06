@foreach($comments as $comment)
    @if($comment instanceof App\TicketEvent)
        @include('components.ticketEvent', ["event" => $comment])
    @else
        <div class="hd-message-card @if($comment->private) is-note @endif">
            <div class="hd-message-header">
                <div class="hd-message-author">
                    @include('components.gravatar', ["user" => $comment->author()])
                    <div>
                        <div class="hd-message-author-name">
                            {{ $comment->author()->name }}
                            @if($comment->private)
                                <span class="hd-msg-badge is-note">@icon(lock) Internal Note</span>
                            @endif
                        </div>
                        <div class="hd-message-time">{{ $comment->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>
            <div class="hd-message-body">
                {!! nl2br( strip_tags($comment->body)) !!}
            </div>
            @include('components.attachments', ["attachments" => $comment->attachments])
        </div>
    @endif
@endforeach

<div class="hd-message-card is-initial">
    <div class="hd-message-header">
        <div class="hd-message-author">
            @gravatar($ticket->requester->email)
            <div>
                <div class="hd-message-author-name">
                    {{ $ticket->requester->name }}
                    <span class="hd-msg-badge is-requester">Requester</span>
                </div>
                <div class="hd-message-time">{{ $ticket->created_at->diffForHumans() }}</div>
            </div>
        </div>
    </div>
    <div class="hd-message-body">
        {!! nl2br( strip_tags($ticket->body)) !!}
    </div>
    @include('components.attachments', ["attachments" => $ticket->attachments])
</div>
