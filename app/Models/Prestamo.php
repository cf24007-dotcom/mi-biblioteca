<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model {
    protected $table = 'prestamos';
    protected $fillable = ['fecha_prestamo', 'fecha_devolucion', 'estado', 'user_id', 'libro_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function libro() {
        return $this->belongsTo(Libro::class);
    }
}