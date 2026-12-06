<div class="hd-timeline-event">
    <span class="hd-timeline-dot"></span>
    <span>
        <strong>{{ $event->author()->name }}</strong>
        {!! nl2br( strip_tags($event->body)) !!}
        <span class="hd-timeline-event-time">· {{ $event->created_at->diffForHumans() }}</span>
    </span>
</div>
