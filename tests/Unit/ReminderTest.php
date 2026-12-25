<?php

namespace Tests\Unit;

use App\Enums\ExpiryType;
use App\Models\InventoryItem;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    public function test_herinnering_vanaf_drie_dagen_tot_het_pak_leeg_is(): void
    {
        $pak = new InventoryItem([
            'quantity' => 1, 'expiry_date' => '2027-01-08', 'expiry_type' => ExpiryType::Tht,
        ]);

        $this->assertNull($pak->reminderFor(Carbon::parse('2027-01-04 23:59')));
        $this->assertSame('use_first', $pak->reminderFor(Carbon::parse('2027-01-05', 'Europe/Brussels')));
        $this->assertSame('use_first', $pak->reminderFor(Carbon::parse('2027-01-08 18:00')));

        $erna = Carbon::parse('2027-01-09');
        $this->assertSame('check_quality', $pak->reminderFor($erna));
        $pak->expiry_type = ExpiryType::Tgt;
        $this->assertSame('past_use_by', $pak->reminderFor($erna));
        $pak->quantity = 0;
        $this->assertNull($pak->reminderFor($erna));
    }
}
