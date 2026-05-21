<?php

namespace Modules\Sales\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Finance\Application\Listeners\CreateJournalForInvoice;
use Modules\Inventory\Application\Listeners\RecordStockForInvoice;
use Modules\Sales\Domain\Events\InvoiceCreated;

class SalesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(InvoiceCreated::class, RecordStockForInvoice::class);
        Event::listen(InvoiceCreated::class, CreateJournalForInvoice::class);
    }
}
