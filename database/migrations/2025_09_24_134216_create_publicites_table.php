<?php

use App\Models\Employe;
use App\Models\Partenaire;
use App\Models\TypePublicite;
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
        Schema::create('publicites', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Partenaire::class)->constrained()->onDelete("CASCADE");
            $table->foreignIdFor(Employe::class)->constrained()->onDelete("CASCADE");
            $table->string("titre");
            $table->text("description");
            $table->string("fichier");
            $table->date('date_debut');
            $table->date('date_fin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicites');
    }
};
