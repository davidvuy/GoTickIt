<?php

namespace Tests\Feature;

use App\Enums\ExpiryType;
use App\Enums\StockChangeType;
use App\Models\InventoryItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InventoryItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_twee_pakken_op_een_ticket_blijven_apart(): void
    {
        $user = User::factory()->create();
        $melk = Product::create(['name' => 'Melk', 'normalized_name' => 'melk']);
        $ticket = $user->receipts()->create([
            'scan_id' => 's41',
            'store_name' => 'Colruyt',
            'purchase_date' => '2027-01-04',
            'confirmed_at' => now(),
        ]);
        $pak = [
            'user_id' => $user->id, 'product_id' => $melk->id,
            'quantity' => 1, 'unit' => 'l', 'expiry_type' => ExpiryType::Tht,
        ];
        $eerste = $ticket->inventoryItems()->create($pak + ['expiry_date' => '2027-01-06']);
        $tweede = $ticket->inventoryItems()->create($pak + ['expiry_date' => '2027-01-12']);

        $eerste->update(['is_opened' => true, 'quantity' => 0.5, 'location' => 'koelkast']);
        $eerste->refresh();
        $tweede->refresh();

        $this->assertTrue($eerste->is_opened);
        $this->assertSame('0.500', $eerste->quantity);
        $this->assertSame('koelkast', $eerste->location);
        $this->assertFalse($tweede->is_opened);
        $this->assertSame('1.000', $tweede->quantity);
        $this->assertNull($tweede->location);
        $this->assertSame('2027-01-12', $tweede->expiry_date->toDateString());
    }

    public function test_etiket_morgen_nakijken_tot_de_datum_en_het_type_ingevuld_zijn(): void
    {
        $vandaag = Carbon::parse('2027-01-05', 'Europe/Brussels');
        $pak = InventoryItem::create([
            'user_id' => User::factory()->create()->id,
            'product_id' => Product::create(['name' => 'Melk', 'normalized_name' => 'melk'])->id,
            'quantity' => 1, 'unit' => 'l',
        ]);

        $this->assertSame('check_label', $pak->reminderFor($vandaag));
        $pak->update(['check_on' => '2027-01-06', 'is_opened' => true]);
        $pak->refresh();
        $this->assertNull($pak->reminderFor($vandaag));
        $this->assertSame('check_label', $pak->reminderFor(Carbon::parse('2027-01-06', 'Europe/Brussels')));

        $pak->update(['expiry_date' => '2027-01-08']);
        $this->assertNotNull($pak->fresh()->check_on);
        $pak->update(['expiry_type' => ExpiryType::Tht]);
        $this->assertNull($pak->fresh()->check_on);
        $this->assertSame('use_first', $pak->reminderFor($vandaag));
    }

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

    public function test_dezelfde_actie_mag_maar_een_keer_per_aankoop(): void
    {
        $user = User::factory()->create();
        $zak = [
            'product_id' => Product::create(['name' => 'Spinazie', 'normalized_name' => 'spinazie'])->id,
            'quantity' => 150, 'unit' => 'g',
        ];
        $eerste = $user->inventoryItems()->create($zak);
        $tweede = $user->inventoryItems()->create($zak);
        $actie = ['type' => StockChangeType::Used, 'amount' => 75, 'request_key' => 'k82'];

        $eerste->stockChanges()->create($actie);
        $tweede->stockChanges()->create($actie);
        $this->assertDatabaseCount('stock_changes', 2);

        $this->expectException(UniqueConstraintViolationException::class);
        $eerste->stockChanges()->create($actie);
    }
}
