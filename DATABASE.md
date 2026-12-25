# Databank van GoTickIT

We gebruiken MySQL met acht tabellen voor GoTickIT. Laravel maakt daarnaast zelf tabellen aan voor onder meer sessies en de wachtrij.

![Databaseschema](docs/databaseschema.png)

Koop je twee pakken melk op hetzelfde ticket, dan staat melk één keer in `products`. In `inventory_items` krijgt elk pak een eigen rij. Zo kan je het ene pak openen of op nul zetten zonder het andere te wijzigen.

## De databank bijwerken

Controleer eerst of je in `.env` de juiste databank hebt gekozen. Gebruik `php artisan migrate` om de ontbrekende migraties uit te voeren. Voor de tests gebruikt `php artisan test` de aparte databank `gotickit_test`.

Staat dezelfde `request_key` al twee keer bij dezelfde aankoop? Dan stopt de migratie. Kijk die regels na voor je opnieuw probeert. De migratie verwijdert zelf geen gegevens.

## Tabellen

Een vraagteken betekent dat de kolom leeg mag blijven. PK is de primaire sleutel, FK verwijst naar een andere tabel en UK betekent dat een waarde of combinatie uniek is.

### users

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| email | varchar(255) | UK |
| password | varchar(255) | hash van het wachtwoord |
| email_verified_at | timestamp? | |
| remember_token | varchar(100)? | |
| created_at | timestamp? | |
| updated_at | timestamp? | |

### products

Eén rij per soort product ("halfvolle melk"), los van wie het in huis heeft.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| name | varchar(255) | |
| normalized_name | varchar(255) | UK – kleine letters, zonder leestekens, om dubbels te vermijden |
| category | varchar(255)? | |
| default_unit | varchar(255)? | |

### receipts

We bewaren het kassaticket pas nadat de gebruiker de lijst heeft bevestigd. Zonder ticket blijft `receipt_id` bij de aankoop leeg.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| user_id | bigint unsigned | FK → users.id, cascade bij verwijderen |
| scan_id | varchar(255) | UK – zelfde scan nooit twee keer verwerken |
| store_name | varchar(255) | |
| purchase_date | date | |
| confirmed_at | datetime | |

### inventory_items

Een restje kan je een eigen naam geven. Dan blijft `product_id` leeg.

Kies je op 5 januari ‘Morgen’, dan bewaren we 6 januari in `check_on`. De datum op het pak zelf hoort in `expiry_date`. Zodra je die datum en het type invult, maakt het model `check_on` weer leeg.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| user_id | bigint unsigned | FK → users.id, cascade |
| product_id | bigint unsigned? | FK → products.id, null bij verwijderen |
| receipt_id | bigint unsigned? | FK → receipts.id, null bij verwijderen |
| leftover_name | varchar(255)? | |
| brand | varchar(255)? | |
| lot_number | varchar(255)? | |
| quantity | decimal(10,3) | |
| unit | varchar(255) | |
| location | varchar(255)? | bijvoorbeeld koelkast of diepvries |
| is_opened | boolean | standaard false |
| check_on | date? | wanneer we naar het etiket vragen |
| expiry_date | date? | |
| expiry_type | varchar(255)? | `tht` (ten minste houdbaar tot) · `tgt` (te gebruiken tot) |
| created_at | datetime | |

`InventoryItem::reminderFor($today)` bepaalt de melding voor die dag. Bij een leeg pak krijg je geen melding. Zonder datum of type vraagt de app om het etiket na te kijken, meteen of vanaf de gekozen dag. Vanaf drie dagen voor de datum komt het pak bij ‘Eerst gebruiken’. Na een THT vraagt het model om de kwaliteit te controleren. Na een TGT geeft het een waarschuwing.

### stock_changes

De combinatie van `request_key` en `inventory_item_id` is uniek. Bij een dubbelklik moet de app dezelfde sleutel meesturen. Dan kan de actie maar één keer in het logboek van dat pak staan. Eén kookbeurt kan wel meerdere pakken wijzigen.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| inventory_item_id | bigint unsigned | FK → inventory_items.id, cascade |
| type | varchar(255) | `added` · `used` · `wasted` · `adjusted` |
| amount | decimal(10,3) | bij `used` en `wasted` wat eraf gaat, bij `adjusted` wat overblijft |
| recipe_id | bigint unsigned? | FK → recipes.id, null bij verwijderen – gebruikt in welk recept |
| request_key | varchar(255) | UK samen met inventory_item_id |
| created_at | datetime | |

### recipes

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| title | varchar(255) | |
| portions | int unsigned | |
| instructions | text | |

### recipe_ingredients

Koppeltabel recept ↔ product. Samengestelde primaire sleutel: een product staat maximaal één keer in een recept.

| Kolom | Type | Regels |
|---|---|---|
| recipe_id | bigint unsigned | PK, FK → recipes.id, cascade |
| product_id | bigint unsigned | PK, FK → products.id, restrict (product in gebruik = niet verwijderen) |
| quantity | decimal(10,3) | |
| unit | varchar(255) | |

### food_recalls

Terugroepacties (bv. van het FAVV), gekoppeld aan een product.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| product_id | bigint unsigned | FK → products.id, cascade |
| brand | varchar(255)? | |
| lot_number | varchar(255)? | |
| title | varchar(255) | |
| instructions | text | |
| source_url | varchar(255) | |
| published_on | date | |

## Relaties

```
users            1 ── * receipts
users            1 ── * inventory_items
receipts         1 ── * inventory_items   (optioneel)
products         1 ── * inventory_items   (optioneel)
inventory_items  1 ── * stock_changes
recipes          1 ── * stock_changes     (optioneel)
recipes          * ── * products          via recipe_ingredients
products         1 ── * food_recalls
```
