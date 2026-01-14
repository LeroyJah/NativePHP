<?php

namespace App\Listeners;

use App\Events\BarCodeScanned;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ReadBarCodeResult
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BarCodeScanned $event): void
    {
        //
    }
}
