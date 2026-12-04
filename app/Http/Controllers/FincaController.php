<?php
namespace App\Http\Controllers;
use App\Models\Finca;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FincaController extends Controller {
 public function index(Request $request){
  $fincas=$request->user()->fincas()->withCount('potreros')->with('potreros')->orderBy('nombre')->get();
  return Inertia::render('Fincas/Index',['fincas'=>$fincas]);
 }
 public function store(Request $request){
  $data=$request->validate(['nombre'=>['required','string','max:150'],'municipio'=>['required','string','max:120'],'departamento'=>['required','string','max:120'],'direccion'=>['nullable','string','max:255']]);
  $finca=Finca::create($data+['estado'=>'activa']); $finca->usuarios()->attach($request->user()->id);
  return back()->with('success','Finca creada correctamente.');
 }
 public function update(Request $request,Finca $finca){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $data=$request->validate(['nombre'=>['required','string','max:150'],'municipio'=>['required','string','max:120'],'departamento'=>['required','string','max:120'],'direccion'=>['nullable','string','max:255'],'estado'=>['required',Rule::in(['activa','inactiva'])]]);
  $finca->update($data); return back()->with('success','Finca actualizada.');
 }
 public function assignUser(Request $request,Finca $finca,User $user){
  abort_unless($request->user()->fincas()->whereKey($finca->id)->exists(),403);
  $finca->usuarios()->syncWithoutDetaching([$user->id]); return back()->with('success','Usuario asignado.');
 }
}
