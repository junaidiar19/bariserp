<?php

namespace Modules\Sales\Domain\Enums;

use BenSampo\Enum\Enum;

final class InvoiceStatus extends Enum
{
    public const Draft = 'draft';

    public const Posted = 'posted';

    public const Paid = 'paid';

    public const Cancelled = 'cancelled';
}
