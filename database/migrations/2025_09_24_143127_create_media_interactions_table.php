<?php

use App\Models\Client;
use App\Models\Media;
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
        Schema::create('media_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Media::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(Client::class)->constrained()->onDelete("CASCADE");
            $table->enum("type", ['like', 'dislike', 'commentaire', 'vue']);
            $table->longText("contenu")->nullable(); // Pour les commentaires
            // Un client ne peut avoir qu'une interaction de chaque type par média
            $table->index(['media_id', 'client_id', 'type']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_interactions');
    }
};
