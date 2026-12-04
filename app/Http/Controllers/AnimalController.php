<?php
namespace App\Http\Controllers;
use App\Models\Animal;
use App\Models\Finca;
use App\Models\Potrero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AnimalController extends Controller {
 public function index(Request $request, Finca $finca){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $animales=Animal::where('finca_id',$finca->id)
   ->with(['potrero','movimientos.potreroOrigen','movimientos.potreroDestino','movimientos.usuario'])
   ->orderBy('codigo')->get();
  $potreros=$finca->potreros()->where('estado','activo')->orderBy('nombre')->get();
  return \Inertia\Inertia::render('Animales/Index',[
   'finca'=>$finca,'animales'=>$animales,'potreros'=>$potreros
  ]);
 }

 public function store(Request $request,Finca $finca){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $data=$request->validate(['potrero_id'=>['required','integer'],'codigo'=>['required','string','max:80','unique:animales,codigo'],'nombre'=>['nullable','string','max:120'],'especie'=>['required','string','max:80']]);
  DB::transaction(function() use($data,$finca){
   $potrero=Potrero::where('finca_id',$finca->id)->whereKey($data['potrero_id'])->lockForUpdate()->firstOrFail();
   $ocupacion=$potrero->animales()->where('estado','activo')->count();
   if($ocupacion >= $potrero->capacidad) throw ValidationException::withMessages(['potrero_id'=>'El potrero ya alcanzó su capacidad.']);
   Animal::create($data+['finca_id'=>$finca->id,'estado'=>'activo']);
  });
  return back()->with('success','Animal registrado.');
 }
 public function transfer(Request $request,Finca $finca,Animal $animal){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  abort_unless((int)$animal->finca_id===(int)$finca->id,404);
  $data=$request->validate(['potrero_destino_id'=>['required','integer'],'observacion'=>['nullable','string','max:1000']]);
  DB::transaction(function() use($request,$finca,$animal,$data){
   $animal=Animal::where('finca_id',$finca->id)->whereKey($animal->id)->lockForUpdate()->firstOrFail();
   $origen=$animal->potrero_id;
   $destino=Potrero::where('finca_id',$finca->id)->whereKey($data['potrero_destino_id'])->lockForUpdate()->firstOrFail();
   if((int)$origen===(int)$destino->id) throw ValidationException::withMessages(['potrero_destino_id'=>'El animal ya está en ese potrero.']);
   if(Animal::where('potrero_id',$destino->id)->where('estado','activo')->count()>=$destino->capacidad) throw ValidationException::withMessages(['potrero_destino_id'=>'No hay cupos disponibles.']);
   $animal->update(['potrero_id'=>$destino->id]);
   $animal->movimientos()->create(['potrero_origen_id'=>$origen,'potrero_destino_id'=>$destino->id,'user_id'=>$request->user()->id,'fecha_movimiento'=>now(),'observacion'=>$data['observacion']??null]);
  });
  return back()->with('success','Animal trasladado. Historial guardado.');
 }
}
