<?php

use App\Models\Client;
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
        Schema::create('dons', function (Blueprint $table) {
            $table->id();
            // foreign id
            $table->foreignIdFor(Client::class)->constrained()->onDelete("CASCADE");
            // other properties
            $table->decimal("montant", 10, 2);
            $table->string('moyen_paiement');
            $table->date("date_dons");
            $table->string('devise')->default('XOF');
            $table->string('reference')->unique();
            $table->string('statut')->default('en_attente');
            $table->timestamp('date_confirmation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dons');
    }
};
