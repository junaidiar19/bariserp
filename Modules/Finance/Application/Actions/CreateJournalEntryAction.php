<?php

namespace Modules\Finance\Application\Actions;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Modules\Finance\Application\DTOs\JournalEntryData;
use Modules\Finance\Domain\Enums\JournalStatus;
use Modules\Finance\Infrastructure\Models\Journal;

class CreateJournalEntryAction
{
    public function execute(JournalEntryData $data): Journal
    {
        $this->ensureBalanced($data);

        return DB::connection('tenant')->transaction(function () use ($data): Journal {
            $journal = Journal::create([
                'number' => $data->number,
                'journal_date' => $data->journalDate,
                'source_type' => $data->sourceType,
                'source_id' => $data->sourceId,
                'status' => JournalStatus::Posted,
                'description' => $data->description,
                'metadata' => $data->metadata,
                'created_by' => $data->actorId,
                'updated_by' => $data->actorId,
            ]);

            foreach ($data->items as $item) {
                $journal->items()->create([
                    'account_id' => $item['account_id'],
                    'debit' => $item['debit'] ?? '0',
                    'credit' => $item['credit'] ?? '0',
                    'memo' => $item['memo'] ?? null,
                    'created_by' => $data->actorId,
                    'updated_by' => $data->actorId,
                ]);
            }

            return $journal->load('items');
        });
    }

    protected function ensureBalanced(JournalEntryData $data): void
    {
        $debit = collect($data->items)->sum(fn (array $item): float => (float) ($item['debit'] ?? 0));
        $credit = collect($data->items)->sum(fn (array $item): float => (float) ($item['credit'] ?? 0));

        if (round($debit, 2) !== round($credit, 2)) {
            throw new InvalidArgumentException('Journal entry must be balanced.');
        }
    }
}
