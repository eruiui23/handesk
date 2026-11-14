<?php

namespace Tests\Unit;

use App\Kpi\ReopenedKpi;
use App\Ticket;
use PHPUnit\Framework\TestCase;

class ReopenedKpiTest extends TestCase
{
    private function ticket($status)
    {
        $ticket          = new Ticket;
        $ticket->user_id = 1;
        $ticket->status  = $status;

        return $ticket;
    }

    /** @test */
    public function scores_solving_reopening_and_neutral_changes()
    {
        $this->assertEquals(1, ReopenedKpi::score($this->ticket(Ticket::STATUS_SOLVED), Ticket::STATUS_OPEN));
        $this->assertEquals(-1, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_SOLVED));
        $this->assertEquals(-1, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_CLOSED));
        $this->assertEquals(0, ReopenedKpi::score($this->ticket(Ticket::STATUS_PENDING), Ticket::STATUS_OPEN));
        $this->assertEquals(0, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_OPEN));
    }
}
