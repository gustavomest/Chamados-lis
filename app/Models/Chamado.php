<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chamado extends Model
{
  // app/Models/Chamado.php

protected $fillable = [
    'numero_os',
    'nome_solicitante', 
    'descricao', 
    'anexo_path', 
    'status',
    'resolucao'
];
}
