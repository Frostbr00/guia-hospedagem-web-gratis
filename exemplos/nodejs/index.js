const express = require('express');
const app = express();

// A porta deve vir de uma variável de ambiente, pois plataformas
// como Render e Railway definem essa porta automaticamente.
const PORT = process.env.PORT || 3000;

app.get('/', (req, res) => {
  res.send('API Node.js funcionando corretamente!');
});

app.listen(PORT, () => {
  console.log(`Servidor rodando na porta ${PORT}`);
});
