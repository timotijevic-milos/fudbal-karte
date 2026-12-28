<?php

namespace Tests\Unit;

use App\Models\Order;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * Unit testovi pravila za otkazivanje i placanje porudzbine (UC2).
 */
class OrderTest extends TestCase
{
    public function test_porudzbina_moze_da_se_otkaze_pre_utakmice(): void
    {
        $order = new Order(['status' => Order::STATUS_PLACENA]);

        $this->assertTrue($order->canBeCancelled(Carbon::now()->addDay()));
    }

    public function test_porudzbina_ne_moze_da_se_otkaze_posle_pocetka_utakmice(): void
    {
        $order = new Order(['status' => Order::STATUS_PLACENA]);

        $this->assertFalse($order->canBeCancelled(Carbon::now()->subHour()));
    }

    public function test_otkazana_porudzbina_i_porudzbina_sa_iskoriscenom_kartom_ne_mogu_da_se_otkazu(): void
    {
        $otkazana = new Order(['status' => Order::STATUS_OTKAZANA]);
        $placena = new Order(['status' => Order::STATUS_PLACENA]);

        $this->assertFalse($otkazana->canBeCancelled(Carbon::now()->addDay()));
        $this->assertFalse($placena->canBeCancelled(Carbon::now()->addDay(), hasUsedTicket: true));
    }

    public function test_samo_kreirana_porudzbina_moze_da_se_plati(): void
    {
        $this->assertTrue((new Order(['status' => Order::STATUS_KREIRANA]))->canBePaid());
        $this->assertFalse((new Order(['status' => Order::STATUS_PLACENA]))->canBePaid());
    }
}
