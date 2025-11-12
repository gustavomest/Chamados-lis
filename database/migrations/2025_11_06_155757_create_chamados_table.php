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
    Schema::create('chamados', function (Blueprint $table) {
        // "Numero chamado" - Será o ID automático
        $table->id(); 

        // "Nome de quem Abriu o chamado"
        $table->string('nome_solicitante'); 

        // "Descrição"
        $table->text('descricao'); 

        // "Anexo de imagem" - Vamos salvar apenas o caminho do arquivo
        $table->string('anexo_path')->nullable(); // nullable = pode ficar em branco

        // "Status"
        $table->string('status')->default('Aberto'); // Valor padrão será "Aberto"

        // "Data" - O Laravel cuida disso automaticamente
        $table->timestamps(); // Cria os campos created_at (data de criação) e updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chamados');
    }
};
