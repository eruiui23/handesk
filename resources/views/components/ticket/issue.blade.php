@if( config('issues.driver') && count( config('issues.repositories')) > 0)
    @if(auth()->user()->assistant || auth()->user()->admin)
        @if($ticket->issue()->id())
            <a class="button secondary" href="{{ $ticket->issue()->url() }}" target="_blank">@icon(bug) {{ __('ticket.seeIssue') }}</a>
        @else
            @if($ticket->subject && $ticket->summary)
                <div class="hd-dropdown-wrap">
                    <button type="button" class="secondary dropdown">@icon(bug) {{ __('ticket.createIssue') }}</button>
                    <ul class="dropdown-container p4">
                        @foreach(config('issues.repositories') as $name => $repo)
                            <li><a class="pointer" onClick="createIssueToRepo('{{ $repo }}')">{{ $name }}</a></li>
                        @endforeach
                    </ul>
                    {{ Form::open(["url" => route('tickets.issue.store', $ticket), "id" => "issue-form"]) }}
                        {{ Form::hidden('repository', "", ["id" => "issue-repository"]) }}
                    {{ Form::close() }}
                </div>
            @else
                <button type="button" class="secondary" disabled title="{{ __('ticket.needSubject') }}">@icon(bug) {{ __('ticket.needSubject') }}</button>
            @endif
        @endif
    @endif

    <script>
        function createIssueToRepo(repo){
            $('#issue-repository').val(repo);
            $('#issue-form').submit();
        }
    </script>
@endif
