const express = require('express');
const mysql = require('mysql2');
const bodyParser = require('body-parser');
const cors = require('cors');

const app = express();
const port = 3000;

// Middlewares
app.use(cors());
app.use(bodyParser.json());

// Conexão com MySQL
const db = mysql.createConnection({
  host: 'localhost',
  user: 'root',      // seu usuário
  password: '',      // sua senha
  database: 'loja1'
});

db.connect(err => {
  if (err) {
    console.error('Erro ao conectar no MySQL:', err);
  } else {
    console.log('Conectado ao MySQL!');
  }
});

// Rota para listar produtos
app.get('/produtos', (req, res) => {
  db.query('SELECT * FROM produtos', (err, results) => {
    if (err) {
      res.status(500).json({ error: err });
    } else {
      res.json(results);
    }
  });
});

// Rota para cadastrar produto
app.post('/produtos', (req, res) => {
  const { nome, preco, quantidade } = req.body;
  if (!nome || !preco || !quantidade) {
    return res.status(400).json({ error: 'Preencha todos os campos' });
  }

  db.query(
    'INSERT INTO produtos (nome, preco, quantidade) VALUES (?, ?, ?)',
    [nome, preco, quantidade],
    (err, results) => {
      if (err) {
        res.status(500).json({ error: err });
      } else {
        res.json({ message: 'Produto cadastrado!', id: results.insertId });
      }
    }
  );
});

// Iniciando servidor
app.listen(port, () => {
  console.log(`Servidor rodando em http://localhost:${port}`);
});
