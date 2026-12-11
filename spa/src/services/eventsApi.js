const endpoint = 'http://127.0.0.1:8000/api/events';

export async function getEvents() {
  const response = await fetch(endpoint);
  if (!response.ok) throw new Error(`HTTP ${response.status}`);
  const json = await response.json();
  return json.data; // La API envuelve la lista dentro de "data".
}