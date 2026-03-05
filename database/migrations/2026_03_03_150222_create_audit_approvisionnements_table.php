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
            
            $table->string('type_action'); // création, modification, suppression
            $table->timestamp('date_action')->useCurrent(); // date de l'action

            $table->string('nom_fournisseur');
            $table->string('design_produit');
            $table->integer('qteentree_ancien')->nullable();
            $table->integer('qteentree_nouv')->nullable();

            // Relation avec l'utilisateur
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps(); // created_at et updated_at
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