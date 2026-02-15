<?php

namespace App\Listeners;

use App\Events\RetryFetch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class FetchNewData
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
    public function handle(RetryFetch $event): void
    {
        //
    }
}
