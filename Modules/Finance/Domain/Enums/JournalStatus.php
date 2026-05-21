<?php

namespace Modules\Finance\Domain\Enums;

use BenSampo\Enum\Enum;

final class JournalStatus extends Enum
{
    public const Draft = 'draft';

    public const Posted = 'posted';

    public const Reversed = 'reversed';
}
