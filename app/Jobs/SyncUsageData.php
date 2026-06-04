<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Artisan;

class SyncUsageData implements ShouldQueue
{
    use Queueable;

    public mixed $month, $year;
    /**
     * Create a new job instance.
     */
    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year = $year;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Artisan::call('app:usage-sync', array_filter([
            'month' => $this->month,
            'year' => $this->year,
        ]));
    }
}
