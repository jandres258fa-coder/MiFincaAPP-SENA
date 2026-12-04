<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Layout from '../Layout.vue'
const props=defineProps({fincas:{type:Array,default:()=>[]}})
const nombre=ref(''), municipio=ref(''), departamento=ref(''), direccion=ref('')
const totalPotreros=computed(()=>props.fincas.reduce((n,f)=>n+(f.potreros?.length||0),0))
function crear(){router.post('/fincas',{nombre:nombre.value,municipio:municipio.value,departamento:departamento.value,direccion:direccion.value},{onSuccess:()=>{nombre.value='';municipio.value='';departamento.value='';direccion.value=''}})}
</script>
<template><Layout>
 <h1>Fincas y potreros</h1><p class="muted">Organiza tus fincas, usuarios, potreros y animales.</p>
 <section class="stats"><article class="stat"><span>Mis fincas</span><h2>{{fincas.length}}</h2></article><article class="stat"><span>Potreros</span><h2>{{totalPotreros}}</h2></article><article class="stat"><span>Plataforma</span><h2>Activa</h2></article></section>
 <section class="panel"><h2>Registrar finca</h2><form class="form" @submit.prevent="crear">
  <label class="field">Nombre de la finca<input v-model="nombre" required maxlength="150"></label>
  <label class="field">Municipio<input v-model="municipio" required maxlength="120"></label>
  <label class="field">Departamento<input v-model="departamento" required maxlength="120"></label>
  <label class="field">Dirección (opcional)<input v-model="direccion" maxlength="255"></label>
  <button>Guardar finca</button>
 </form></section>
 <section class="panel"><h2>Mis fincas</h2><p v-if="!fincas.length" class="muted">Todavía no tienes fincas registradas.</p>
  <div v-else class="cards"><article v-for="f in fincas" :key="f.id" class="farm"><div><h3>{{f.nombre}}</h3><p class="muted">{{f.municipio}}, {{f.departamento}}</p><span class="badge">{{f.potreros?.length||0}} potreros · {{f.estado}}</span></div><div class="farm-links"><a :href="`/fincas/${f.id}/potreros`">Ver potreros →</a><a :href="`/fincas/${f.id}/animales`">Ver animales →</a></div></article></div>
 </section>
</Layout></template>
