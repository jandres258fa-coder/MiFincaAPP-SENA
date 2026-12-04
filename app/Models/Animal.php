<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Animal extends Model {
 protected $fillable=['finca_id','potrero_id','codigo','nombre','especie','estado'];
 public function finca(): BelongsTo { return $this->belongsTo(Finca::class); }
 public function potrero(): BelongsTo { return $this->belongsTo(Potrero::class); }
 public function movimientos(): HasMany { return $this->hasMany(MovimientoAnimal::class); }
}
