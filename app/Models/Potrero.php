<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Potrero extends Model {
 protected $fillable=['finca_id','nombre','capacidad','estado'];
 public function finca(): BelongsTo { return $this->belongsTo(Finca::class); }
 public function animales(): HasMany { return $this->hasMany(Animal::class); }
}
