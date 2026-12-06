<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Normal items: quality drops by 1 each day, and by 1 more once sellIn is below zero.
 */
final class DegradingItemUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->decreaseQuality($item);
    }
}
