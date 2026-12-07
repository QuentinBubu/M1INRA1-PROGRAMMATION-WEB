<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produit_prix_historique', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produit_id');
            $table->decimal('prix_ht', 10, 2);
            $table->unsignedTinyInteger('ppromo')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('produit_id')
                ->references('id_p')
                ->on('produit')
                ->cascadeOnDelete();

            $table->index('produit_id');
        });

        // Historique initial pour les produits déjà présents.
        $produits = DB::table('produit')->get(['id_p', 'prix_ht', 'ppromo']);

        if ($produits->isNotEmpty()) {
            DB::table('produit_prix_historique')->insert(
                $produits->map(fn ($produit) => [
                    'produit_id' => $produit->id_p,
                    'prix_ht' => $produit->prix_ht,
                    'ppromo' => $produit->ppromo,
                    'created_at' => now(),
                ])->all()
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produit_prix_historique');
    }
};
