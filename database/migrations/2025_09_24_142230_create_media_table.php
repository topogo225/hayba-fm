<?php

use App\Models\CategorieMedia;
use App\Models\Employe;
use App\Models\StatutMedia;
use App\Models\TypeMedia;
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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            // foreign id
            $table->foreignIdFor(TypeMedia::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(StatutMedia::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(CategorieMedia::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(Employe::class)->constrained()->onDelete("CASCADE");
            // other properties
            $table->string("titre");
            $table->string("subtitle");
            $table->string("slug")->unique();
            $table->longText("description");
            $table->string("url");
            $table->index(['statut_media_id', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
