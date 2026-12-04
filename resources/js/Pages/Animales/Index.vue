<script setup>
import { reactive } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
const props = defineProps({ finca:Object, animales:Array, potreros:Array })
const nuevo = useForm({ codigo:'', nombre:'', especie:'Bovino', potrero_id:'', })
const transferencias = reactive({})
function getTransfer(id){ if(!transferencias[id]) transferencias[id]={potrero_destino_id:'',observacion:''}; return transferencias[id] }
function registrar(){ nuevo.post(route('animals.store', props.finca.id), { onSuccess:()=>nuevo.reset('codigo','nombre','potrero_id') }) }
function trasladar(animal){
 const form=transferencias[animal.id]
 if(!form?.potrero_destino_id) return
 useForm({potrero_destino_id:form.potrero_destino_id, observacion:form.observacion||''})
  .post(route('animals.transfer',[props.finca.id,animal.id]))
}
</script>
<template>
 <Head title="Animales" />
 <main class="page">
  <header class="top">
   <div><p class="eyebrow">MiFincaAPP / Finca</p><h1>Animales</h1><p>{{ finca.nombre }}</p></div>
   <Link :href="route('fincas.index')" class="link">Volver a fincas</Link>
  </header>
  <section class="panel">
   <h2>Registrar animal</h2>
   <form @submit.prevent="registrar" class="form">
    <label>Código<input v-model="nuevo.codigo" required maxlength="80"></label>
    <label>Nombre (opcional)<input v-model="nuevo.nombre" maxlength="120"></label>
    <label>Especie<input v-model="nuevo.especie" required maxlength="80"></label>
    <label>Potrero<select v-model="nuevo.potrero_id" required><option value="">Selecciona</option><option v-for="p in potreros" :key="p.id" :value="p.id">{{p.nombre}}</option></select></label>
    <button :disabled="nuevo.processing">Guardar animal</button>
   </form>
   <p v-for="e in nuevo.errors" :key="e" class="error">{{e}}</p>
  </section>
  <section class="panel">
   <h2>Animales registrados ({{ animales.length }})</h2>
   <p v-if="!animales.length">Todavía no hay animales registrados.</p>
   <article v-for="a in animales" :key="a.id" class="animal">
    <div><strong>{{a.codigo}} — {{a.nombre || 'Sin nombre'}}</strong><p>{{a.especie}} · Potrero actual: {{a.potrero?.nombre || 'Sin potrero'}}</p></div>
    <div class="move">
     <label>Trasladar a<select v-model="getTransfer(a.id).potrero_destino_id"><option value="">Selecciona potrero</option><option v-for="p in potreros" :key="p.id" :value="p.id" :disabled="p.id===a.potrero_id">{{p.nombre}}</option></select></label>
     <label>Observación<input v-model="getTransfer(a.id).observacion" placeholder="Motivo del traslado"></label>
     <button type="button" @click="trasladar(a)">Trasladar</button>
    </div>
    <details><summary>Ver historial de movimientos</summary>
     <p v-if="!a.movimientos?.length">No hay movimientos anteriores.</p>
     <ul><li v-for="m in a.movimientos" :key="m.id">{{new Date(m.fecha_movimiento).toLocaleString('es-CO')}} — {{m.potrero_origen?.nombre || 'Ingreso'}} → {{m.potrero_destino?.nombre || 'Destino'}} <span v-if="m.observacion">({{m.observacion}})</span></li></ul>
    </details>
   </article>
  </section>
 </main>
</template>
<style scoped>
.page{max-width:1100px;margin:auto;padding:28px;color:#17382b;font-family:Segoe UI,Arial,sans-serif}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}.eyebrow{color:#16804e;font-weight:700}.panel{background:white;border:1px solid #d5e3d9;border-radius:14px;padding:22px;margin:18px 0;box-shadow:0 4px 18px #153b2410}.form{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px}.form label,.move label{display:grid;gap:6px;font-weight:600}.form input,.form select,.move input,.move select{padding:10px;border:1px solid #a9c5b2;border-radius:8px;min-width:0}.button,button{background:#176b45;color:white;border:0;padding:11px 16px;border-radius:8px;font-weight:700;cursor:pointer}.animal{padding:16px 0;border-top:1px solid #dce8df}.move{display:flex;gap:12px;flex-wrap:wrap;align-items:end;margin:12px 0}.move label{min-width:180px}.link{color:#176b45}.error{color:#a32323}.animal details{margin-top:10px}h1{margin:0}h2{margin-top:0}@media(max-width:600px){.page{padding:14px}.top{align-items:flex-start;flex-direction:column}.move{display:grid}}
</style>
