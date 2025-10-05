<?php

use App\Models\CategorieArticle;
use App\Models\Employe;
use App\Models\StatutArticle;
use App\Models\TypeArticle;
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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            // foreign id
            $table->foreignIdFor(StatutArticle::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(CategorieArticle::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(Employe::class)->constrained()->onDelete("CASCADE");
            // other properties
            $table->string("titre");
            $table->string("subtitle");
            $table->string("slug")->unique();
            $table->longText("description");
            $table->string("image")->nullable();
            $table->index(['statut_article_id', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
