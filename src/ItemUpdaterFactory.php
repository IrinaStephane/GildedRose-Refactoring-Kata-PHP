<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    public static function forItem(Item $item): ItemUpdater
    {
        return match ($item->name) {
            'Aged Brie' => new AgedBrieUpdater(),
            'Backstage passes to a TAFKAL80ETC concert' => new BackstagePassUpdater(),
            'Sulfuras, Hand of Ragnaros' => new SulfurasUpdater(),
            default => new DegradingItemUpdater(),
        };
    }
}
