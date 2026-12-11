<script setup>
import { onMounted, ref } from 'vue';
import EventCard from './components/EventCard.vue';
import { getEvents } from './services/eventsApi.js';

const events = ref([]);
const loading = ref(true);
const error = ref('');

async function loadEvents() {
  try {
    events.value = await getEvents();
  } catch (cause) {
    error.value = `No se pudieron cargar los eventos. ${cause.message}`;
  } finally {
    loading.value = false;
  }
}

onMounted(loadEvents);
</script>

<template>
  <main>
    <h1>Próximos eventos</h1>
    <p v-if="loading" role="status">Cargando eventos…</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="events.length === 0">No hay eventos publicados.</p>
    <ul v-else>
      <li v-for="event in events" :key="event.id">
        <EventCard :event="event" />
      </li>
    </ul>
  </main>
</template>