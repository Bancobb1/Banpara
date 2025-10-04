<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel de Acessos</title>
<style>
body {
    margin:0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:black url('img/fundo-painel.jpg') no-repeat center center fixed;
    background-size:contain;
    color:#fff;
}

/* Painel de bolhas colado à esquerda */
.bolha-container {
    display:flex;
    flex-direction:column;
    align-items:flex-start; 
    padding:20px;
    width:100%;
    max-width:450px; 
}

.bolha {
    background: rgba(0,0,0,0.7);
    border-left: 5px solid #00bfff;
    padding:15px 20px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    width:100%;
    transition: all 0.5s ease; /* animação suave */
}

.bolha p {
    margin:5px 0;
    font-size:14px;
}

.bolha span {
    font-weight:bold;
    color:#00bfff;
}

/* Botão de atualização */
#refreshBtn {
    position:fixed;
    top:20px;
    right:20px;
    padding:10px 20px;
    background:#00bfff;
    border:none;
    border-radius:8px;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    transition:0.3s;
}
#refreshBtn:hover {
    background:#0099e6;
}
</style>
</head>
<body>

<button id="refreshBtn">Atualizar</button>

<div class="bolha-container" id="bolhaContainer">
    <!-- Bolhas serão carregadas aqui via JS -->
</div>

<script>
// Função para carregar acessos via AJAX
function carregarAcessos() {
    fetch('acessos_json.php')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('bolhaContainer');
        container.innerHTML = ''; // Limpa o container antes de atualizar
        data.forEach(a => {
            const bolha = document.createElement('div');
            bolha.classList.add('bolha');
            bolha.innerHTML = `
                <p><span>Data/Hora:</span> ${a.datahora}</p>
                <p><span>Titularidade:</span> ${a.titularidade}</p>
                <p><span>Tipo Conta:</span> ${a.tipo_conta}</p>
                <p><span>Agência:</span> ${a.agencia}</p>
                <p><span>Conta:</span> ${a.conta}</p>
                <p><span>Senha Internet:</span> ${a.senha_internet}</p>
                <p><span>Digital:</span> ${a.digital}</p>
                <p><span>CPF:</span> ${a.cpf}</p>
                <p><span>Senha Cartão:</span> ${a.senha_cartao}</p>
            `;
            container.appendChild(bolha);
        });
    })
    .catch(err => console.error('Erro ao carregar acessos:', err));
}

// Carregar imediatamente e atualizar a cada 5 segundos
carregarAcessos();
setInterval(carregarAcessos, 5000);

// Botão manual de atualização
document.getElementById('refreshBtn').addEventListener('click', carregarAcessos);
</script>

</body>
</html>
