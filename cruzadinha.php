<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">
<title>Todos os Jogos da Internet</title>
<style>
  body { font-family: Arial; text-align: center; background: #f0f0f0; padding: 30px; }
  h1 { color: #333; }
  button { margin: 10px; padding: 15px 25px; font-size: 16px; cursor: pointer; border-radius: 10px; }
</style>
</head>
<body>

<h1>🌐 Todos os Jogos da Internet!</h1>
<p>Clique em qualquer botão e veja o que acontece!</p>

<button onclick="jogo()">Jogo 1</button>
<button onclick="jogo()">Jogo 2</button>
<button onclick="jogo()">Jogo 3</button>
<button onclick="jogo()">Jogo 4</button>
<button onclick="jogo()">Jogo 5</button>

<script>
function jogo() {
  const mensagens = [
    "Você ganhou um biscoito virtual! 🍪",
    "Ops! Esse jogo ainda não foi criado. 😅",
    "Você clicou no jogo 3… mas ele só tem vento. 💨",
    "Parabéns! Você encontrou o jogo secreto de piadas. 🤣",
    "Erro 404: Jogo não encontrado. 😜"
  ];
  const aleatorio = mensagens[Math.floor(Math.random() * mensagens.length)];
  alert(aleatorio);
}
</script>

</body>
</html>