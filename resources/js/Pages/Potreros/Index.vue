<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Layout from '../Layout.vue'
const props=defineProps({finca:Object,potreros:Array})
const nombre=ref(''),capacidad=ref(1)
function crear(){router.post(`/fincas/${props.finca.id}/potreros`,{nombre:nombre.value,capacidad:capacidad.value},{onSuccess:()=>{nombre.value='';capacidad.value=1}})}
</script>
<template><Layout><a href="/fincas">← Volver a fincas</a><h1>Potreros: {{finca.nombre}}</h1>
 <section class="panel"><h2>Registrar potrero</h2><form class="form" @submit.prevent="crear"><label class="field">Nombre<input v-model="nombre" required></label><label class="field">Capacidad máxima<input v-model.number="capacidad" type="number" min="1" required></label><button>Guardar potrero</button></form></section>
 <section class="panel"><h2>Lista de potreros</h2><p v-if="!potreros.length" class="muted">No hay potreros registrados.</p><div v-for="p in potreros" :key="p.id" class="farm"><strong>{{p.nombre}}</strong><span>{{p.animales_count}} / {{p.capacidad}} animales</span></div></section>
</Layout></template>
