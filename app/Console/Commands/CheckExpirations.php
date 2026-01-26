<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\AppNotification;
use Carbon\Carbon;

class CheckExpirations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:expirations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update product statuses and create expiration notifications';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = Carbon::today();
        $threshold = $today->copy()->addDays(30);

        // Update expired statuses in bulk
        Product::where('expiration_date', '<', $today)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        // Get products that will expire within threshold
        $expiring = Product::whereBetween('expiration_date', [$today, $threshold])
            ->where('status', 'active')
            ->get(['id', 'name', 'expiration_date']);

        if ($expiring->isEmpty()) {
            return Command::SUCCESS;
        }

        // Get today's existing similar notifications to avoid duplicates
        $existing = AppNotification::where('title', 'Barang akan segera expired')
            ->whereDate('created_at', $today)
            ->get(['message']);

        $existingMessages = $existing->pluck('message')->toArray();

        $toInsert = [];
        foreach ($expiring as $product) {
            $msg = "{$product->name} akan expired pada " . Carbon::parse($product->expiration_date)->format('d M Y');

            // only add if there's no existing message containing the product name
            $found = false;
            foreach ($existingMessages as $m) {
                if (strpos($m, $product->name) !== false) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $toInsert[] = [
                    'title' => 'Barang akan segera expired',
                    'message' => $msg,
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($toInsert)) {
            AppNotification::insert($toInsert);
        }

        return Command::SUCCESS;
    }
}
