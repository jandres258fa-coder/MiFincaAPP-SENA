<script setup>
import { Link, usePage, router } from '@inertiajs/vue3'
const page=usePage()
</script>
<template>
 <header class="top">
  <div class="brand">🌱 MiFincaAPP</div>
  <nav class="nav">
   <Link href="/inicio">Inicio</Link><Link href="/fincas">Fincas</Link>
   <span v-if="page.props.auth?.user">{{ page.props.auth.user.name }}</span>
   <button v-if="page.props.auth?.user" @click="router.post('/logout')">Salir</button>
  </nav>
 </header>
 <div class="wrap">
  <div v-if="page.props.flash?.success" class="success">{{ page.props.flash.success }}</div>
  <slot />
 </div>
</template>
