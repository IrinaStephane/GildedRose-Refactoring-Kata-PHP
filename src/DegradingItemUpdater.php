<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Normal items: quality drops by 1 each day, and by 1 more once sellIn is below zero.
 */
final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $rate = 1
    ) {
    }

    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item, $this->rate);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->decreaseQuality($item, $this->rate);
    }
}
