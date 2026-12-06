<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateExpiredQuality(Item $item): void
    {
        $this->increaseQuality($item);
    }
}
