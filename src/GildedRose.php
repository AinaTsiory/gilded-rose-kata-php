<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;
    private const BACKSTAGE_DOUBLE_BELOW = 11;
    private const BACKSTAGE_TRIPLE_BELOW = 6;

    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        match ($item->name) {
            self::SULFURAS => null,
            self::AGED_BRIE => $this->updateAgedBrie($item),
            self::BACKSTAGE_PASS => $this->updateBackstagePass($item),
            default => $this->updateNormalItem($item),
        };
    }

    private function updateNormalItem(Item $item): void
    {
        $this->decreaseQuality($item);
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $this->decreaseQuality($item);
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item);
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn < self::BACKSTAGE_DOUBLE_BELOW) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn < self::BACKSTAGE_TRIPLE_BELOW) {
            $this->increaseQuality($item);
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $item->quality = self::MIN_QUALITY;
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }
}