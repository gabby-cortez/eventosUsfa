<script setup>
defineProps({
  event: { type: Object, required: true },
});
</script>

<template>
  <article>
    <h2>{{ event.title }}</h2>
    <p>{{ event.description }}</p>
    <dl>
      <dt>Lugar</dt>
      <dd>{{ event.venue }}</dd>
      <dt>Capacidad</dt>
      <dd>{{ event.capacity }} personas</dd>
    </dl>
  </article>
</template>