<?php

namespace Tests\Unit;

use App\Models\Ticket;
use PHPUnit\Framework\TestCase;

/**
 * Unit testovi pravila za kartu (bez baze podataka).
 */
class TicketTest extends TestCase
{
    public function test_placena_karta_moze_na_ulaz(): void
    {
        $ticket = new Ticket(['status' => Ticket::STATUS_PLACENA]);

        $this->assertTrue($ticket->canEnter());
    }

    public function test_rezervisana_iskoriscena_i_otkazana_karta_ne_mogu_na_ulaz(): void
    {
        foreach ([Ticket::STATUS_REZERVISANA, Ticket::STATUS_ISKORISCENA, Ticket::STATUS_OTKAZANA] as $status) {
            $ticket = new Ticket(['status' => $status]);

            $this->assertFalse($ticket->canEnter(), "Karta u stanju {$status} ne sme da prodje.");
            $this->assertNotEmpty($ticket->denialReason());
        }
    }

    public function test_sifra_karte_ima_ispravan_format(): void
    {
        $code = Ticket::generateCode();

        $this->assertMatchesRegularExpression('/^FK-[A-Z0-9]{8}$/', $code);
        $this->assertNotSame($code, Ticket::generateCode());
    }
}
