<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpiringAssetNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Product $product)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⚠️ Pemberitahuan: Aset '{$this->product->name}' akan segera expired",
        );
    }

    public function content(): Content
    {
        // Ensure dates are properly cast to Carbon instances
        $expiration = $this->product->expiration_date;
        if (is_string($expiration)) {
            $expiration = \Carbon\Carbon::parse($expiration);
        }

        return new Content(
            view: 'emails.expiring-asset',
            with: [
                'product' => $this->product,
                'daysRemaining' => $expiration
                    ? now()->diffInDays($expiration, false)
                    : null,
            ],
        );
    }
}
