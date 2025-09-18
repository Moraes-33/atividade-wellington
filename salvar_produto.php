<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';

    $quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : 0;

    $preco = isset($_POST['preco']) ? floatval(str_replace(',', '.', $_POST['preco'])) : 0.0;

    if (empty($nome) || $quantidade <= 0 || $preco <= 0) {

        header('Location: index.php');
        exit(); 
    }
    
    $arquivo = 'estoque.json';
    $dadosAtuais = [];

    if (file_exists($arquivo)) {
        $conteudoJson = file_get_contents($arquivo);

        if (!empty($conteudoJson)) {
            $dadosAtuais = json_decode($conteudoJson, true);
        }
    }

    $dadosAtuais[] = [
        'nome'      => $nome,
        'quantidade' => $quantidade,
        'preco'     => $preco
    ];

    $novoConteudoJson = json_encode($dadosAtuais, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    file_put_contents($arquivo, $novoConteudoJson);

    header('Location: index.php');
    exit(); 

} else {
    
 header('Location: index.php');
    exit();
}
?>