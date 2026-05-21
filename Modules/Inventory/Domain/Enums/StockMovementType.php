<?php

namespace Modules\Inventory\Domain\Enums;

use BenSampo\Enum\Enum;

final class StockMovementType extends Enum
{
    public const In = 'in';

    public const Out = 'out';

    public const Adjustment = 'adjustment';

    public const Transfer = 'transfer';
}
