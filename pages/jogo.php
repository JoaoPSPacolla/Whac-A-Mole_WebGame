<?php
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: ../index.php');
        exit;
    }
    
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerte a Toupeira - Jogo</title>
    <link rel="stylesheet" href="../css/variaveis.css">
    <link rel="stylesheet" href="../css/jogo.css">
    <script src="../js/modoNormal.js" defer></script>
    <script src="../js/menuJogo.js" defer></script>
    <script src="../js/alocacaoTabuleiro.js" defer></script>
    <script src="../js/estadoJogo.js" defer></script>
    <script src="../js/modoExplosivo.js" defer></script>

<body>
    <main class="paginaJogo">
        <header class="topbar">
            <div class="marca">
                <span>Acerte a toupeira!</span>
            </div>

            <nav class="linksNavegacao">
                <a href="home.php">Home</a>
                <a href="conta.php">Perfil</a>
                <a href="ranking.php">Ranking</a>
                <a href="historico.php">Histórico</a>
                <a href="../php/logout.php">Sair</a>
            </nav>
        </header>

    
        <div class="conteudoJogo">
            <div class="containerJogo">
                <div class="gradeJogo" id="gradeJogo">
                </div>
            </div>

            <div class="painelStatus">
                <div class="cartaoStatus">
                    <span class="rotuloStatus">Tempo Restante</span>
                    <strong id="timer"></strong>
                </div>

                <div class="cartaoStatus">
                    <span class="rotuloStatus">Pontuação</span>
                    <strong id="pontuacao">0</strong>
                </div>

                <div class="cartaoStatus">
                    <span class="rotuloStatus">Quantidade toupeiras</span>
                    <strong id="quantidadeToupeiras">0</strong>
                </div>

                <div class="cartaoStatus">
                    <span class="rotuloStatus">Próxima Meta</span>
                    <strong id="proximo">0</strong>
                </div>
                
                <div class="cartaoStatus">
                    <span class="rotuloStatus">Nível</span>
                    <strong id="nivel">1</strong>
                </div>
            </div>
        </div>
    </main>
</body>

</html>