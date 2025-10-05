<?php

use App\Models\Article;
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
        Schema::create('article_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Article::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(Client::class)->constrained()->onDelete("CASCADE");
            $table->enum("type", ['like', 'dislike', 'commentaire', 'vue']);
            $table->longText("contenu")->nullable(); // Pour les commentaires
            $table->timestamps();
            $table->index(['article_id', 'client_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_interactions');
    }
};
