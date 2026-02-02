<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atividade extends Model
{
    // Campos que permitimos preencher via formulário
    protected $fillable = ['titulo', 'descricao', 'concluida'];
}