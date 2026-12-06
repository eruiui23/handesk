@extends('layouts.app')
@section('content')
    <div class="description comment">
        <div class="breadcrumb">
            <a href="{{ url()->previous() }}">{{ trans_choice('ticket.ticket', 2) }}</a>
        </div>
    </div>

    {{ Form::open(["url" => route("tickets.store"), "class" => "hd-form-centered"]) }}
    <div class="hd-form-section">
        <table class="no-padding">
            <colgroup>
                <col class="hd-form-label-col">
                <col>
            </colgroup>
            <tr><td colspan="2"><b>{{ __('ticket.requester') }}:</b></td></tr>
            <tr><td>{{ __('user.name')  }}: </td><td><input type="text"  name="requester[name]"  class="w100" required></td></tr>
            <tr><td>{{ __('user.email') }}: </td><td><input type="email" name="requester[email]" class="w100" required></td></tr>
        </table>
    </div>

    <div class="hd-form-section new-comment">
        <table class="no-padding">
            <colgroup>
                <col class="hd-form-label-col">
                <col>
            </colgroup>
            <tr><td>{{ __('ticket.subject') }}: </td><td><input type="text" name="title" class="w100" required/></td></tr>
            <tr><td>{{ trans_choice('ticket.tag', 2)}}: </td><td><input type="text" name="tags" id="tags" class="w100"/></td></tr>
            <tr><td>{{ __('ticket.comment')         }}: </td><td><textarea name="body" class="w100" required></textarea></td></tr>
            @include('components.assignTeamField')
            <tr><td>{{ __('ticket.status') }}: </td><td>
                <div class="hd-form-inline-actions">
                    {{ Form::select("status", [
                        App\Ticket::STATUS_NEW      => __("ticket.new"),
                        App\Ticket::STATUS_OPEN     => __("ticket.open"),
                        App\Ticket::STATUS_PENDING  => __("ticket.pending"),
                    ]) }}
                    <button class="uppercase ph3"> @icon(comment) {{ __('ticket.new') }}</button>
                </div>
            </td></tr>
        </table>
    </div>
    {{ Form::close() }}
@endsection


@section('scripts')
    @include('components.js.taggableInput', ["el" => "tags", "endpoint" => "tickets", "object" => null])
@endsection