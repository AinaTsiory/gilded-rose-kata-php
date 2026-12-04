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
            if ($item->name != self::AGED_BRIE and $item->name != self::BACKSTAGE_PASS) {
                if ($item->name != self::SULFURAS) {
                    $this->decreaseQuality($item);
                }
            } else {
                $this->increaseQuality($item);
                if ($item->name == self::BACKSTAGE_PASS) {
                    if ($item->sellIn < self::BACKSTAGE_DOUBLE_BELOW) {
                        $this->increaseQuality($item);
                    }
                    if ($item->sellIn < self::BACKSTAGE_TRIPLE_BELOW) {
                        $this->increaseQuality($item);
                    }
                }
            }

            if ($item->name != self::SULFURAS) {
                $item->sellIn = $item->sellIn - 1;
            }

            if ($item->sellIn < 0) {
                if ($item->name != self::AGED_BRIE) {
                    if ($item->name != self::BACKSTAGE_PASS) {
                        if ($item->name != self::SULFURAS) {
                            $this->decreaseQuality($item);
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    $this->increaseQuality($item);
                }
            }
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