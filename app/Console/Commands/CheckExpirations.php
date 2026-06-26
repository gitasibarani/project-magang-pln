<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\AppNotification;
use App\Models\User;
use App\Mail\ExpiringAssetNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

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
    protected $description = 'Update product statuses and create expiration notifications with email alerts';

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
            ->with(['user', 'category', 'location'])
            ->get();

        if ($expiring->isEmpty()) {
            $this->info('No expiring products found.');
            return Command::SUCCESS;
        }

        // Get today's existing similar notifications to avoid duplicates
        $existing = AppNotification::where('title', 'Barang akan segera expired')
            ->whereDate('created_at', $today)
            ->get(['message', 'product_id']);

        $existingProductIds = $existing->pluck('product_id')->toArray();
        $existingMessages = $existing->pluck('message')->toArray();

        // Get all admin users (assuming they have admin role)
        $adminUsers = User::role('admin')->get();
        
        // Fallback: if no admin users, get users with super admin or get all users
        if ($adminUsers->isEmpty()) {
            $adminUsers = User::get();
        }

        $toInsert = [];
        $emailsSent = 0;
        $emailsFailed = 0;

        foreach ($expiring as $product) {
            $msg = "{$product->name} akan expired pada " . Carbon::parse($product->expiration_date)->format('d M Y');

            // Check if notification already exists for this product today
            $alreadyNotified = in_array($product->id, $existingProductIds);

            if (!$alreadyNotified) {
                // Create in-app notification
                $notification = AppNotification::create([
                    'title' => 'Barang akan segera expired',
                    'message' => $msg,
                    'is_read' => false,
                    'product_id' => $product->id,
                    'email_sent' => false,
                ]);

                // Send emails to admin users
                foreach ($adminUsers as $admin) {
                    try {
                        Mail::to($admin->email)->send(new ExpiringAssetNotification($product));
                        $this->line("✓ Email sent to {$admin->email} for product: {$product->name}");
                        $emailsSent++;
                    } catch (\Exception $e) {
                        $this->error("✗ Failed to send email to {$admin->email}: " . $e->getMessage());
                        $emailsFailed++;
                    }
                }

                // Update notification to mark email as sent
                $notification->update([
                    'email_sent' => true,
                    'email_sent_at' => now(),
                ]);
            }
        }

        // Summary
        $this->info("========================================");
        $this->info("Expiration Check Summary");
        $this->info("========================================");
        $this->line("Products expiring within 30 days: {$expiring->count()}");
        $this->line("In-app notifications created: " . (count($toInsert) > 0 ? count($toInsert) : $expiring->count() - count($existingProductIds)));
        $this->line("Emails sent successfully: {$emailsSent}");
        $this->line("Emails failed: {$emailsFailed}");
        $this->info("========================================");

        return Command::SUCCESS;
    }
}
