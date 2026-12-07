<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table): void {
            $table->decimal('tva', 10, 2)->default(0)->after('total_ht');
            $table->decimal('frais_livraison', 10, 2)->default(0)->after('tva');
            $table->decimal('total_ttc', 10, 2)->default(0)->after('frais_livraison');
        });

        DB::statement('UPDATE commandes SET tva = ROUND(total_ht * 0.20, 2), frais_livraison = 4.99, total_ttc = ROUND(total_ht + tva + frais_livraison, 2)');
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table): void {
            $table->dropColumn(['tva', 'frais_livraison', 'total_ttc']);
        });
    }
};
