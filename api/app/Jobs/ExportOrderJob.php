<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Queue\Attributes\Tries;

#[Tries(3)]
class ExportOrderJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = Http::post(config('services.external.url'), [
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'total_amount' => $this->order->total_amount,
        ])->throw();

        Log::build([
            'driver' => 'single',
            'path' => storage_path('logs/jobs.log'),
        ])->info('Execute: Export Order Job' .  json_encode($response->json(), JSON_PRETTY_PRINT));
    }
}
