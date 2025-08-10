<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prestamo extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "prestamos";
    protected $fillable = ["usuario_id", "book_id", "fecha_prestamo","fecha_limite"];


    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
