<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Filme extends Model
{
    protected $table = 'filmes';
    protected $fillable = ['nome', 'ano', 'genero', 'diretor'];
}