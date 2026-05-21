<?php

namespace Modules\Finance\Application\DTOs;

use Carbon\CarbonImmutable;

readonly class JournalEntryData
{
    /**
     * @param  array<int, array{account_id: string, debit?: numeric-string, credit?: numeric-string, memo?: string|null}>  $items
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $number,
        public CarbonImmutable $journalDate,
        public array $items,
        public ?string $sourceType = null,
        public ?string $sourceId = null,
        public ?string $description = null,
        public array $metadata = [],
        public ?int $actorId = null,
    ) {}
}
