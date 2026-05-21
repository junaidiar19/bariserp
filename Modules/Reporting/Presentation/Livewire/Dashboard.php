<?php

namespace Modules\Reporting\Presentation\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    /**
     * @return array<string, int|string>
     */
    public function metrics(): array
    {
        return [
            'tenant' => (string) tenant('id'),
            'openInvoices' => 0,
            'stockAlerts' => 0,
            'pendingPayables' => 0,
            'queuedJobs' => 0,
        ];
    }

    public function render(): View
    {
        return view('reporting::dashboard', [
            'metrics' => $this->metrics(),
        ])->layout('layouts.erp');
    }
}
