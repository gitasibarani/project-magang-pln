<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            // Add column if it doesn't exist
            if (!Schema::hasColumn('app_notifications', 'product_id')) {
                $table->foreignId('product_id')->nullable()->references('id')->on('products')->onDelete('cascade')->after('message');
            }
            if (!Schema::hasColumn('app_notifications', 'email_sent')) {
                $table->boolean('email_sent')->default(false)->after('is_read');
            }
            if (!Schema::hasColumn('app_notifications', 'email_sent_at')) {
                $table->timestamp('email_sent_at')->nullable()->after('email_sent');
            }
        });
    }

    public function down()
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('app_notifications', 'product_id')) {
                $table->dropForeignIdFor('products');
            }
            if (Schema::hasColumn('app_notifications', 'email_sent')) {
                $table->dropColumn('email_sent');
            }
            if (Schema::hasColumn('app_notifications', 'email_sent_at')) {
                $table->dropColumn('email_sent_at');
            }
        });
    }
};
