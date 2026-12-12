const res = await fetch('https://chat.nivapress.com/api/v1/messages', {
  method: 'POST',
  headers: {
    'Authorization': 'Bearer YOUR_WSK_API_KEY',
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  body: JSON.stringify({ to: '919876543210', text: 'Hello from NivaPress API!', type: 'text' }),
});
console.log(await res.json());
