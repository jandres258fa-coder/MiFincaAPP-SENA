<script setup>
import { useForm, Link } from '@inertiajs/vue3'
const form=useForm({email:'',password:'',remember:false})
function submit(){form.post('/login')}
</script>
<template><main class="auth"><h1>🌱 MiFincaAPP</h1><h2>Iniciar sesión</h2><p class="muted">Ingresa con tu correo y contraseña.</p>
 <form @submit.prevent="submit" class="form" style="grid-template-columns:1fr">
  <label class="field">Correo<input v-model="form.email" type="email" required></label><div v-if="form.errors.email" class="error">{{form.errors.email}}</div>
  <label class="field">Contraseña<input v-model="form.password" type="password" required></label>
  <label><input v-model="form.remember" type="checkbox" style="width:auto"> Recordarme</label>
  <button :disabled="form.processing">Entrar</button>
 </form><p>¿No tienes cuenta? <Link href="/registro">Crear cuenta</Link></p>
</main></template>
