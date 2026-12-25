<?php

namespace Tests\Feature;

use App\Enums\ExpiryType;
use App\Enums\StockChangeType;
use App\Models\FoodRecall;
use App\Models\InventoryItem;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Recipe;
use App\Models\StockChange;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_alle_tabellen_en_kolommen_bestaan(): void
    {
        $verwacht = [
            'users' => ['id', 'email', 'password'],
            'products' => ['id', 'name', 'normalized_name', 'category', 'default_unit'],
            'receipts' => ['id', 'user_id', 'scan_id', 'store_name', 'purchase_date', 'confirmed_at'],
            'inventory_items' => [
                'id', 'user_id', 'product_id', 'receipt_id', 'leftover_name', 'brand', 'lot_number',
                'quantity', 'unit', 'location', 'is_opened', 'check_on', 'expiry_date', 'expiry_type', 'created_at',
            ],
            'stock_changes' => ['id', 'inventory_item_id', 'type', 'amount', 'recipe_id', 'request_key', 'created_at'],
            'recipes' => ['id', 'title', 'portions', 'instructions'],
            'recipe_ingredients' => ['recipe_id', 'product_id', 'quantity', 'unit'],
            'food_recalls' => [
                'id', 'product_id', 'brand', 'lot_number', 'title', 'instructions', 'source_url', 'published_on',
            ],
        ];

        foreach ($verwacht as $tabel => $kolommen) {
            $this->assertTrue(Schema::hasTable($tabel), "Tabel {$tabel} ontbreekt");
            $this->assertTrue(Schema::hasColumns($tabel, $kolommen), "Kolommen van {$tabel} kloppen niet");
        }

        $this->assertFalse(Schema::hasColumn('inventory_items', 'updated_at'));
        $this->assertFalse(Schema::hasColumn('stock_changes', 'updated_at'));
        $this->assertFalse(Schema::hasColumn('users', 'name'));
    }

    public function test_een_account_heeft_geen_naam_nodig(): void
    {
        $user = User::create(['email' => 'melk@example.test', 'password' => 'testwachtwoord']);

        $this->assertSame('melk@example.test', $user->fresh()->email);
    }

    public function test_relaties_werken_van_kasticket_tot_terugroepactie(): void
    {
        $user = User::factory()->create();
        $melk = Product::create(['name' => 'Halfvolle melk', 'normalized_name' => 'halfvolle melk']);
        $ticket = Receipt::create([
            'user_id' => $user->id,
            'scan_id' => 'scan-1',
            'store_name' => 'Colruyt',
            'purchase_date' => '2026-12-15',
            'confirmed_at' => now(),
        ]);
        $item = InventoryItem::create([
            'user_id' => $user->id,
            'product_id' => $melk->id,
            'receipt_id' => $ticket->id,
            'quantity' => 1.5,
            'unit' => 'l',
            'location' => 'koelkast',
            'expiry_date' => '2026-12-20',
            'expiry_type' => ExpiryType::Tht,
        ]);
        $recept = Recipe::create(['title' => 'Pannenkoeken', 'portions' => 4, 'instructions' => 'Mengen en bakken.']);
        $recept->products()->attach($melk->id, ['quantity' => 0.5, 'unit' => 'l']);
        StockChange::create([
            'inventory_item_id' => $item->id,
            'type' => StockChangeType::Used,
            'amount' => 0.5,
            'recipe_id' => $recept->id,
            'request_key' => 'req-1',
        ]);
        FoodRecall::create([
            'product_id' => $melk->id,
            'title' => 'Terugroeping melk',
            'instructions' => 'Breng terug naar de winkel.',
            'source_url' => 'https://example.test/recall',
            'published_on' => '2026-12-16',
        ]);

        $item->refresh();
        $this->assertSame(ExpiryType::Tht, $item->expiry_type);
        $this->assertSame('1.500', $item->quantity);
        $this->assertNotNull($item->created_at);
        $this->assertTrue($item->user->is($user));
        $this->assertTrue($item->receipt->is($ticket));
        $this->assertCount(1, $user->inventoryItems);
        $this->assertCount(1, $user->receipts);
        $this->assertSame(StockChangeType::Used, $item->stockChanges->first()->type);
        $this->assertSame('0.500', $recept->products->first()->pivot->quantity);
        $this->assertCount(1, $melk->recipes);
        $this->assertCount(1, $melk->foodRecalls);
    }

    public function test_restje_zonder_product_mag(): void
    {
        $item = InventoryItem::create([
            'user_id' => User::factory()->create()->id,
            'leftover_name' => 'Soep van gisteren',
            'quantity' => 1,
            'unit' => 'pot',
            'location' => 'koelkast',
        ]);

        $this->assertNull($item->fresh()->product_id);
    }

    public function test_zelfde_kasticket_kan_niet_twee_keer(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id, 'scan_id' => 'dubbel', 'store_name' => 'Delhaize',
            'purchase_date' => '2026-12-15', 'confirmed_at' => now(),
        ];
        Receipt::create($data);

        $this->expectException(QueryException::class);
        Receipt::create($data);
    }

    public function test_product_twee_keer_in_zelfde_recept_kan_niet(): void
    {
        $product = Product::create(['name' => 'Ei', 'normalized_name' => 'ei']);
        $recept = Recipe::create(['title' => 'Omelet', 'portions' => 1, 'instructions' => 'Bakken.']);
        $recept->products()->attach($product->id, ['quantity' => 2, 'unit' => 'stuk']);

        $this->expectException(QueryException::class);
        $recept->products()->attach($product->id, ['quantity' => 1, 'unit' => 'stuk']);
    }

    public function test_gebruiker_verwijderen_ruimt_zijn_voorraad_op(): void
    {
        $user = User::factory()->create();
        $item = InventoryItem::create([
            'user_id' => $user->id, 'leftover_name' => 'Rijst', 'quantity' => 1,
            'unit' => 'kom', 'location' => 'koelkast',
        ]);
        StockChange::create([
            'inventory_item_id' => $item->id, 'type' => StockChangeType::Added,
            'amount' => 1, 'request_key' => 'req-2',
        ]);

        $user->delete();

        $this->assertDatabaseCount('inventory_items', 0);
        $this->assertDatabaseCount('stock_changes', 0);
    }

    public function test_product_in_recept_kan_niet_verwijderd_worden(): void
    {
        $product = Product::create(['name' => 'Bloem', 'normalized_name' => 'bloem']);
        Recipe::create(['title' => 'Brood', 'portions' => 2, 'instructions' => 'Kneden.'])
            ->products()->attach($product->id, ['quantity' => 0.5, 'unit' => 'kg']);

        $this->expectException(QueryException::class);
        $product->delete();
    }
}
