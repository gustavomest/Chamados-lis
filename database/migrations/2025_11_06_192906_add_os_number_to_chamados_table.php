<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('chamados', function (Blueprint $table) {
        // Adiciona a nova coluna 'numero_os'
        // Pode ser nulo (nullable) e será adicionado depois da coluna 'id'
        $table->string('numero_os')->nullable()->after('id'); 
    });
}

public function down(): void
{
    Schema::table('chamados', function (Blueprint $table) {
        // Lógica para reverter (remover a coluna)
        $table->dropColumn('numero_os');
    });
}
};
