# Gilded Rose in PHP

Refactoring of the [Gilded Rose kata](https://github.com/emilybache/GildedRose-Refactoring-Kata), PHP version.

## Run the tests

```
composer install
./vendor/bin/phpunit
```

## Run the TextTest fixture

```
php fixtures/texttest_fixture.php 10
```

## Refactoring notes

`GildedRose::updateQuality()` was refactored step by step, protected by the approval tests
(`tests/ApprovalTest.php`, golden master in `tests/approvals/`) and by requirement tests in `tests/GildedRoseTest.php`.
`Item` is left untouched, as the kata requires.

- `GildedRose` only delegates: for each item, `ItemUpdaterFactory` picks an `ItemUpdater` and applies it.
- `BaseItemUpdater` holds the shared daily template (update quality, decrease `sellIn`, apply the expired rule)
  and the quality bounds (0 to 50). Subclasses only define how quality evolves.
- One updater per behavior: `DegradingItemUpdater` (normal and conjured items), `AgedBrieUpdater`,
  `BackstagePassUpdater` and `SulfurasUpdater`.
- Items whose name starts with `Conjured` degrade twice as fast (`DegradingItemUpdater` with rate 2).
  This is the only intended behavior change; the golden master was regenerated for it.
- A new item type is added by writing an updater and registering it in `ItemUpdaterFactory`.

To regenerate the golden master after an intended behavior change, delete the `.approved.txt` file
and run the tests again, then rename the `.received.txt` file to `.approved.txt`.
