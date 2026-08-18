<?php

session_start ();

require 'conexao.php';

$resultado = $conexao->query('SELECT * FROM trens ORDER BY prefixo_trem');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trens</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <span class="marca">Frota Ferroviária</span>
    </header>

    <main>
        <div class=titulo>
            <h1>Trens Cadastrados</h1>
            <a href="" class="botao botao-primario">Novo Trem</a>
        </div>

        <?php
            if($resultado->num_rows === 0):
        ?>
                <p class="vazio">Nenhum trem cadastrado.</p>
            <?php
                    else:
                ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Prefixo</th>
                                <th>Modelo</th>
                                <th>Ano</th>
                                <th>Capacidade</th>
                                <th>Situação</th>
                                <th colspan="2">Ações</th>
                            </tr>
                        </thead>
                    </table>
                
    </main>
    
</body>
</html>