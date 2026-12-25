<?php

namespace App\Enums;

/**
 * Soort wijziging aan de voorraad (kolom stock_changes.type).
 */
enum StockChangeType: string
{
    case Added = 'added';
    case Used = 'used';
    case Wasted = 'wasted';
    case Adjusted = 'adjusted';
}
