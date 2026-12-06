<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Daily template shared by all items: update quality, decrease sellIn,
 * then apply the expired rule once sellIn is below zero.
 * Subclasses only define how quality evolves.
 */
abstract class BaseItemUpdater implements ItemUpdater
{
    protected const MAX_QUALITY = 50;
    protected const MIN_QUALITY = 0;

    public function update(Item $item): void
    {
        $this->updateQuality($item);
        $this->decreaseSellIn($item);

        if ($item->sellIn < 0) {
            $this->updateExpiredQuality($item);
        }
    }

    abstract protected function updateQuality(Item $item): void;

    protected function decreaseSellIn(Item $item): void
    {
        $item->sellIn -= 1;
    }

    protected function updateExpiredQuality(Item $item): void
    {
    }

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality += 1;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality -= 1;
        }
    }
}
