@extends('layouts.app')
@section('content')
<div class="hd-ticket-page">
    {{-- Top Ticket Header Card --}}
    <div class="hd-ticket-header-card">
        <div class="hd-ticket-header-top">
            <div class="hd-ticket-breadcrumb">
                <a href="{{ route('tickets.index') }}">@icon(inbox) {{ trans_choice('ticket.ticket', 2) }}</a>
                <span>/</span>
                <span>#{{ $ticket->id }}</span>
            </div>
            <div class="hd-ticket-actions">
                @include('components.ticket.actions')
            </div>
        </div>

        <h1 class="hd-ticket-title">#{{ $ticket->id }}. {{ $ticket->title }}</h1>

        @if($ticket->rating)
            <div class="hd-ticket-rating">
                @include('components.ticket.rating')
            </div>
        @endif

        @include('components.ticket.header')
        @include('components.ticket.merged')
    </div>

    {{-- 2-Column Workspace --}}
    <div class="hd-ticket-grid">
        {{-- Left Column: Composer & Conversation Thread --}}
        <div class="hd-ticket-main">
            @if( $ticket->canBeEdited() )
                <div class="hd-composer-card" id="hd-composer">
                    {{ Form::open(["url" => route("comments.store", $ticket), "files" => true, "id" => "comment-form"]) }}
                    {{ Form::hidden('new_status', $ticket->status, ["id" => "new_status"]) }}

                    @if($ticket->isEscalated())
                        <div class="hd-composer-tabs">
                            <span class="hd-composer-tab active note-mode">
                                @icon(sticky-note-o) {{ __('ticket.note') }}
                            </span>
                        </div>
                        <div class="hd-composer-body">
                            <textarea id="comment-text-area" name="body" placeholder="Write an internal note (mention agents with @name)...">@if(auth()->user()->settings->tickets_signature)&#13;&#13;{{ auth()->user()->settings->tickets_signature }}@endif</textarea>
                        </div>
                        <div class="hd-composer-footer">
                            <div class="hd-composer-attach">
                                @include('components.uploadAttachment', ["attachable" => $ticket, "type" => "tickets"])
                            </div>
                            <button type="submit" class="button primary hd-submit-btn">
                                @icon(comment) {{ __('ticket.note') }}
                            </button>
                        </div>
                    @else
                        <div class="hd-composer-tabs">
                            <button type="button" class="hd-composer-tab active" id="tab-public-reply" onclick="setReplyMode(false)">
                                @icon(reply) Public Reply
                            </button>
                            <button type="button" class="hd-composer-tab" id="tab-internal-note" onclick="setReplyMode(true)">
                                @icon(lock) {{ __('ticket.note') }}
                            </button>
                            <span class="hidden">
                                {{ Form::checkbox('private', 1, false, ['id' => 'private-checkbox']) }}
                            </span>
                        </div>

                        <div class="hd-composer-body">
                            <textarea id="comment-text-area" name="body" placeholder="Write a reply to {{ $ticket->requester->name }} (mention agents with @name)...">@if(auth()->user()->settings->tickets_signature)&#13;&#13;{{ auth()->user()->settings->tickets_signature }}@endif</textarea>
                        </div>

                        <div class="hd-composer-footer">
                            <div class="hd-composer-attach">
                                @include('components.uploadAttachment', ["attachable" => $ticket, "type" => "tickets"])
                            </div>
                            <div class="hd-composer-submit-group">
                                <button type="submit" class="button primary hd-submit-btn" id="hd-comment-submit-btn">
                                    @icon(comment) {{ __('ticket.commentAs') }} {{ $ticket->statusName() }}
                                </button>
                                <span class="dropdown button caret-down hd-caret-btn"> @icon(caret-down) </span>
                                <ul class="dropdown-container">
                                    <li><a class="pointer" onClick="setStatusAndSubmit( {{ App\Ticket::STATUS_OPEN    }} )"><div style="width:10px; height:10px" class="circle inline ticket-status-open mr1"></div> {{ __('ticket.commentAs') }} <b>{{ __("ticket.open") }}</b></a></li>
                                    <li><a class="pointer" onClick="setStatusAndSubmit( {{ App\Ticket::STATUS_PENDING }} )"><div style="width:10px; height:10px" class="circle inline ticket-status-pending mr1"></div> {{ __('ticket.commentAs') }} <b>{{ __("ticket.pending") }}</b></a></li>
                                    <li><a class="pointer" onClick="setStatusAndSubmit( {{ App\Ticket::STATUS_SOLVED  }} )"><div style="width:10px; height:10px" class="circle inline ticket-status-solved mr1"></div> {{ __('ticket.commentAs') }} <b>{{ __("ticket.solved") }}</b></a></li>
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{ Form::close() }}
                </div>
            @endif

            <div class="hd-timeline">
                @include('components.ticketComments', ["comments" => $ticket->commentsAndNotesAndEvents()->sortBy('created_at')->reverse()])
            </div>
        </div>

        {{-- Right Column: Sticky Properties & Assignment --}}
        <aside class="hd-ticket-aside">
            <div class="hd-aside-card">
                <div class="hd-aside-card-title">Requester</div>
                <div class="hd-requester-box">
                    @include('components.gravatar', ["user" => $ticket->requester])
                    <div class="hd-requester-meta">
                        <div class="hd-requester-name">{{ $ticket->requester->name }}</div>
                        <div class="hd-requester-email">{{ $ticket->requester->email }}</div>
                    </div>
                </div>
            </div>

            @if( $ticket->canBeEdited() )
                <div class="hd-aside-card">
                    <div class="hd-aside-card-title">Ticket Properties</div>
                    @include('components.assignActions', ["endpoint" => "tickets", "object" => $ticket])
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection

@section('scripts')
    @include('components.js.taggableInput', ["el" => "tags", "endpoint" => "tickets", "object" => $ticket])

    <script>
        function setStatusAndSubmit(new_status){
            $("#new_status").val(new_status);
            $("#comment-form").submit();
        }

        function setReplyMode(isPrivate) {
            var checkbox = document.getElementById('private-checkbox');
            var composer = document.getElementById('hd-composer');
            var tabPublic = document.getElementById('tab-public-reply');
            var tabNote = document.getElementById('tab-internal-note');
            var textarea = document.getElementById('comment-text-area');

            if (checkbox) checkbox.checked = isPrivate;
            if (composer) composer.classList.toggle('is-note-mode', isPrivate);
            if (tabPublic) tabPublic.classList.toggle('active', !isPrivate);
            if (tabNote) {
                tabNote.classList.toggle('active', isPrivate);
                tabNote.classList.toggle('note-mode', isPrivate);
            }
            if (textarea) {
                textarea.placeholder = isPrivate
                    ? "Write an internal note (only visible to agents)..."
                    : "Write a reply to {{ addslashes($ticket->requester->name) }} (mention agents with @name)...";
            }
        }

        $("#comment-text-area").mention({
            delimiter: '@',
            emptyQuery: true,
            typeaheadOpts: {
                items: 10
            },
            users: {!! json_encode(App\Services\Mentions::arrayFor(auth()->user())) !!}
        });
    </script>
@endsection
