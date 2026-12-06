<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Collections\PriceBreakdownCollection;
use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Enums\PriceOperationType;

/**
 * Aggregates multiple price breakdown collections into a single collection.
 *
 * Combines monetary values with matching operation keys and preserves
 * unique operations from each collection.
 */
class PriceAggregator
{
    /**
     * Create a new price aggregator instance.
     *
     * @param array $items The price breakdown collections to aggregate.
     */
    public function __construct(private array $items)
    {}

    /**
     * Aggregate all price breakdown collections.
     *
     * Removes initial prices, combines values with matching keys,
     * and moves the final price to the end of the resulting collection.
     *
     * @return PriceBreakdownCollection The aggregated price breakdown.
     */
    public function aggregator(): PriceBreakdownCollection
    {
        $result = PriceBreakdownCollection::make();

        foreach ($this->items as $item) {
            $item = $this->removeInitialPrice($item);

            foreach ($item as $key => $value) {

                if ($result->has($key)) {
                    $money = $result->get($key)->money->plus($value->money);

                    $result->put($key, PriceBreakdown::fromObject($money));
                } else {
                    $result->put($key, $value);
                }
            }
        }

        $this->moveFinalPriceToEndOfCollection($result);

        return $result;
    }

    /**
     * Remove the initial price entry from a collection.
     *
     * @param PriceBreakdownCollection $collection The collection to filter.
     *
     * @return PriceBreakdownCollection The collection without the initial price.
     */
    private function removeInitialPrice(PriceBreakdownCollection $collection)
    {
        return $collection->filter(
            fn ($value, $key) => $key !== PriceOperationType::INITIAL_PRICE->value
        );
    }

    /**
     * Move the final price entry to the end of the collection.
     *
     * @param PriceBreakdownCollection $collection The collection to modify.
     *
     * @return void
     */
    private function moveFinalPriceToEndOfCollection(PriceBreakdownCollection $collection)
    {
        $value = $collection->get(PriceOperationType::FINAL_PRICE->value);
        $collection->forget(PriceOperationType::FINAL_PRICE->value);
        $collection->put(PriceOperationType::FINAL_PRICE->value, $value);
    }
}