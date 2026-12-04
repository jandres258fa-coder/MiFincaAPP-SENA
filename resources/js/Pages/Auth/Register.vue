<script setup>
import { useForm, Link } from '@inertiajs/vue3'
const form=useForm({name:'',email:'',password:'',password_confirmation:''})
function submit(){form.post('/registro')}
</script>
<template><main class="auth"><h1>🌱 MiFincaAPP</h1><h2>Crear cuenta</h2>
 <form @submit.prevent="submit" class="form" style="grid-template-columns:1fr">
  <label class="field">Nombre<input v-model="form.name" required></label><div v-if="form.errors.name" class="error">{{form.errors.name}}</div>
  <label class="field">Correo<input v-model="form.email" type="email" required></label><div v-if="form.errors.email" class="error">{{form.errors.email}}</div>
  <label class="field">Contraseña (mínimo 8 caracteres)<input v-model="form.password" type="password" required></label><div v-if="form.errors.password" class="error">{{form.errors.password}}</div>
  <label class="field">Confirmar contraseña<input v-model="form.password_confirmation" type="password" required></label>
  <button :disabled="form.processing">Crear cuenta</button>
 </form><p>¿Ya tienes cuenta? <Link href="/login">Iniciar sesión</Link></p>
</main></template>
