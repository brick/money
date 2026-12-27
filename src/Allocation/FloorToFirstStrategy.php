<?php

declare(strict_types=1);

namespace Brick\Money\Allocation;

use Brick\Math\BigInteger;

use function array_keys;

/**
 * @internal
 */
final readonly class FloorToFirstStrategy extends AbstractFloorAbsorbStrategy
{
    /**
     * @pure
     */
    public function __construct(
        private bool $skipZeroRatios = false,
    ) {
    }

    protected function prioritizeIndices(BigInteger $amountInSteps, array $ratios): array
    {
        if (! $this->skipZeroRatios) {
            return array_keys($ratios);
        }

        // There are fewer remainder steps than non-zero ratios, so zero ratios are never reached.
        $nonZero = [];
        $zero = [];

        foreach ($ratios as $index => $ratio) {
            if ($ratio->isZero()) {
                $zero[] = $index;
            } else {
                $nonZero[] = $index;
            }
        }

        if ($nonZero === [] || $zero === []) {
            return array_keys($ratios);
        }

        return [...$nonZero, ...$zero];
    }
}
