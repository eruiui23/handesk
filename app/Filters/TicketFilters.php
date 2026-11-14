<?php

namespace App\Filters;

class TicketFilters
{
    // Must mirror the tickets table columns; update when a migration adds one.
    protected $filterable = [
        'id', 'title', 'body', 'public_token', 'requester_id', 'team_id', 'user_id',
        'status', 'priority', 'level', 'created_at', 'updated_at', 'deleted_at',
        'rating', 'ticket_type_id', 'subject', 'summary', 'uuid',
    ];

    public function apply($query, $filters)
    {
        collect($filters)->filter(function ($value, $filter) {
            return in_array($filter, $this->filterable);
        })->each(function ($value, $filter) use (&$query) {
            $query = $query->where($filter, $value);
        });

        return $query;
    }
}
