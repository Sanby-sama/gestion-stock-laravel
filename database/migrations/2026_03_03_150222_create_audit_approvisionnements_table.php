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
        Schema::create('audit_approvisionnements', function (Blueprint $table) {
            $table->id();
            $table->string('type_action');
            $table->timestamp('date_action');
            $table->string('nom_fournisseur');
            $table->string('design_produit');
            $table->integer('qteentree_ancien')->nullable();
            $table->integer('qteentree_nouv')->nullable();
            $table->string('utilisateur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_approvisionnements');
    }
};
