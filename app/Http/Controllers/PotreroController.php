<?php
namespace App\Http\Controllers;
use App\Models\Finca;
use Illuminate\Http\Request;
use Inertia\Inertia;
class PotreroController extends Controller {
 public function index(Request $request,Finca $finca){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $potreros=$finca->potreros()->withCount(['animales'=>fn($q)=>$q->where('estado','activo')])->orderBy('nombre')->get();
  return Inertia::render('Potreros/Index',['finca'=>$finca,'potreros'=>$potreros]);
 }
 public function store(Request $request,Finca $finca){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $data=$request->validate(['nombre'=>['required','string','max:120'],'capacidad'=>['required','integer','min:1']]);
  $finca->potreros()->create($data+['estado'=>'activo']);
  return back()->with('success','Potrero registrado.');
 }
}
