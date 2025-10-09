<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dons', function (Blueprint $table) {
            $table->string('cinetpay_transaction_id')->nullable()->after('transaction_id');
            $table->string('payment_token')->nullable()->after('cinetpay_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('dons', function (Blueprint $table) {
            $table->dropColumn(['cinetpay_transaction_id', 'payment_token']);
            $table->timestamp('date_heure_don')->useCurrent()->change();
        });
    }
};
