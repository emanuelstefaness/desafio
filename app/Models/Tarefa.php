<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'descricao', 'concluida'];

    // Opcional: método para verificar se a tarefa está concluída
    public function isConcluida()
    {
        return $this->concluida;
    }
}
