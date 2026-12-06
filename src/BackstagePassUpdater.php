<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }
}
