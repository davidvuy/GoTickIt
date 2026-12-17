<?php

namespace App\Enums;

/**
 * Soort houdbaarheidsdatum op de verpakking (kolom inventory_items.expiry_type).
 */
enum ExpiryType: string
{
    /** Ten minste houdbaar tot: na de datum vaak nog goed, eerst kijken en ruiken. */
    case Tht = 'tht';

    /** Te gebruiken tot: na de datum niet meer opeten. */
    case Tgt = 'tgt';
}
