<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class MovimientoAnimal extends Model {
 protected $table='movimientos_animales';
 protected $fillable=['animal_id','potrero_origen_id','potrero_destino_id','user_id','fecha_movimiento','observacion'];
 protected function casts(): array { return ['fecha_movimiento'=>'datetime']; }
 public function animal(): BelongsTo { return $this->belongsTo(Animal::class); }
 public function usuario(): BelongsTo { return $this->belongsTo(User::class,'user_id'); }

 public function potreroOrigen(){ return $this->belongsTo(Potrero::class,'potrero_origen_id'); }
 public function potreroDestino(){ return $this->belongsTo(Potrero::class,'potrero_destino_id'); }}
