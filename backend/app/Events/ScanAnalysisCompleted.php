<?php

namespace App\Events;

use App\Models\WasteScan;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ScanAnalysisCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public WasteScan $scan)
    {
    }
}
