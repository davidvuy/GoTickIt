# GoTickIT – databaseschema

MySQL via Laravel-migraties, 8 tabellen. Dit document is de bron van waarheid:
wie een tabel of kolom wil wijzigen, past eerst dit bestand aan (in dezelfde PR als de migratie).

Legende: **PK** = primaire sleutel, **FK** = vreemde sleutel (veel → één), **UK** = uniek,
**?** = mag leeg zijn (`NULL`). Kerntabellen: `users`, `inventory_items`, `products`, `recipes`.

![Databaseschema](docs/databaseschema.png)

## Afspraken (van schema naar Laravel)

| In het schema | In de migratie | Waarom |
|---|---|---|
| Tabelnaam `InventoryItem` | `inventory_items` | Laravel-conventie: meervoud, snake_case. Het model heet `InventoryItem`. |
| Kolomnaam `UserId` | `user_id` | Laravel-conventie: snake_case, dan werken relaties zonder extra instellingen. |
| `Id · PK` (int) | `$table->id()` (bigint unsigned) | Laravel-standaard; elke `foreignId()` past daar automatisch op. |
| `FK` (int) | `foreignId(...)->constrained()` | Echte FK-constraint in MySQL, dus geen "losse" verwijzingen. |
| `PasswordHash` | `password` | Laravel-auth verwacht `password` en slaat daar altijd een hash in op (cast `hashed`). |
| `CreatedAt` | `created_at` | Alleen tabellen die `CreatedAt` hebben, krijgen een tijdstempel; geen `updated_at`. |
| `enum` | `string` + PHP-enum in `app/Enums` | Nieuwe waarde toevoegen = enkel de PHP-enum aanpassen, geen `ALTER TABLE` nodig. |
| `decimal` | `decimal(10, 3)` | Drie decimalen zodat 0,125 kg of 1,5 l exact klopt. |

Laravel-auth heeft in `users` nog een paar technische kolommen nodig die niet in het schema staan:
`email_verified_at`, `remember_token`, `created_at`, `updated_at`. Die blijven staan.
De standaardtabellen `password_reset_tokens`, `sessions`, `cache` en `jobs` horen bij Laravel zelf
en tellen niet mee in de 8.

## Tabellen

### users (kern)

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| email | varchar(255) | UK |
| password | varchar(255) | hash (schema: `PasswordHash`) |

### products (kern)

Eén rij per soort product ("halfvolle melk"), los van wie het in huis heeft.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| name | varchar(255) | |
| normalized_name | varchar(255) | UK – kleine letters, zonder leestekens, om dubbels te vermijden |
| category | varchar(255)? | |
| default_unit | varchar(255)? | |

### receipts

Een ingescand kasticket.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| user_id | bigint unsigned | FK → users.id, cascade bij verwijderen |
| scan_id | varchar(255) | UK – zelfde scan nooit twee keer verwerken |
| store_name | varchar(255) | |
| purchase_date | date | |
| confirmed_at | datetime | |

### inventory_items (kern)

Wat een gebruiker nu in huis heeft. Ofwel gekoppeld aan een `product`, ofwel een restje met enkel `leftover_name`.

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
| location | varchar(255) | bv. koelkast, diepvries, kast |
| expiry_date | date? | |
| expiry_type | enum? | `tht` (ten minste houdbaar tot) · `tgt` (te gebruiken tot) |
| created_at | datetime | |

### stock_changes

Logboek van elke wijziging aan de voorraad. Rijen worden nooit aangepast, enkel toegevoegd.

| Kolom | Type | Regels |
|---|---|---|
| id | bigint unsigned | PK |
| inventory_item_id | bigint unsigned | FK → inventory_items.id, cascade |
| type | enum | `added` · `used` · `wasted` · `adjusted` |
| amount | decimal(10,3) | |
| recipe_id | bigint unsigned? | FK → recipes.id, null bij verwijderen – gebruikt in welk recept |
| request_key | varchar(255) | index – sleutel van het verzoek, om dubbel klikken te herkennen |
| created_at | datetime | |

### recipes (kern)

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

## Volgorde van de migraties

Een tabel met een FK kan pas bestaan als de tabel waarnaar hij verwijst er al is:
`users` → `products` → `recipes` → `receipts` → `inventory_items` → `recipe_ingredients` → `stock_changes` → `food_recalls`.
