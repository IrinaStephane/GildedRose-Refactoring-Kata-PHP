<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Requirement tests, written from GildedRoseRequirements.md.
 */
class GildedRoseTest extends TestCase
{
    private function updateOnce(Item $item): Item
    {
        (new GildedRose([$item]))->updateQuality();

        return $item;
    }

    public function testNormalItemLosesOneQualityAndOneSellInPerDay(): void
    {
        $item = $this->updateOnce(new Item('Elixir', 5, 7));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(6, $item->quality);
    }

    public function testNormalItemDegradesTwiceAsFastOnceExpired(): void
    {
        $item = $this->updateOnce(new Item('Elixir', 0, 7));

        $this->assertSame(5, $item->quality);
    }

    public function testQualityNeverBecomesNegative(): void
    {
        $item = $this->updateOnce(new Item('Elixir', 3, 0));

        $this->assertSame(0, $item->quality);
    }

    public function testAgedBrieIncreasesInQuality(): void
    {
        $item = $this->updateOnce(new Item('Aged Brie', 2, 0));

        $this->assertSame(1, $item->quality);
    }

    public function testAgedBrieIncreasesTwiceAsFastOnceExpired(): void
    {
        $item = $this->updateOnce(new Item('Aged Brie', 0, 10));

        $this->assertSame(12, $item->quality);
    }

    public function testQualityNeverExceedsFifty(): void
    {
        $brie = $this->updateOnce(new Item('Aged Brie', 0, 50));
        $passes = $this->updateOnce(new Item('Backstage passes to a TAFKAL80ETC concert', 3, 49));

        $this->assertSame(50, $brie->quality);
        $this->assertSame(50, $passes->quality);
    }

    public function testSulfurasNeverChangesQualityOrSellIn(): void
    {
        $item = $this->updateOnce(new Item('Sulfuras, Hand of Ragnaros', -1, 80));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePassesGainOneQualityWhenFarFromConcert(): void
    {
        $item = $this->updateOnce(new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20));

        $this->assertSame(21, $item->quality);
    }

    public function testBackstagePassesGainTwoQualityWhenTenDaysOrLess(): void
    {
        $item = $this->updateOnce(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20));

        $this->assertSame(22, $item->quality);
    }

    public function testBackstagePassesGainThreeQualityWhenFiveDaysOrLess(): void
    {
        $item = $this->updateOnce(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20));

        $this->assertSame(23, $item->quality);
    }

    public function testBackstagePassesDropToZeroAfterConcert(): void
    {
        $item = $this->updateOnce(new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20));

        $this->assertSame(0, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFast(): void
    {
        $item = $this->updateOnce(new Item('Conjured Mana Cake', 3, 6));

        $this->assertSame(4, $item->quality);
    }

    public function testConjuredItemDegradesFourTimesAsFastOnceExpired(): void
    {
        $item = $this->updateOnce(new Item('Conjured Mana Cake', 0, 6));

        $this->assertSame(2, $item->quality);
    }
}
