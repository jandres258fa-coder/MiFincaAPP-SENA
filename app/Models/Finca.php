<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Finca extends Model {
 protected $fillable=['nombre','municipio','departamento','direccion','estado'];
 public function usuarios(): BelongsToMany { return $this->belongsToMany(User::class,'finca_usuario')->withTimestamps(); }
 public function potreros(): HasMany { return $this->hasMany(Potrero::class); }
 public function animales(): HasMany { return $this->hasMany(Animal::class); }
}
