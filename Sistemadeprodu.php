<?php

$arquivo = "produtos.txt";

$opcao = $_POST['opcao'] ?? '';

function lerProdutos($arquivo) {
    $produtos = [];
    if(file_exists($arquivo)) {
        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);
        foreach($linhas as $linha) {
            $dados = explode(";", $linha);
            $produtos[] = [
                'nome' => $dados[0],
                'categoria' => $dados[1],
                'quantidade' => $dados[2],
                'preco' => $dados[3]
            ];
        }
    }
    return $produtos;
}

$produtos = lerProdutos($arquivo);

if($opcao == "salvar" && count($produtos) < 10) {
    $novoProduto = $_POST['nome'] . ";" . $_POST['categoria'] . ";" . $_POST['quantidade'] . ";" . $_POST['preco'] . "\n";
    file_put_contents($arquivo, $novoProduto, FILE_APPEND);
    echo "Produto cadastrado com sucesso!<br>";
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sistema de Produtos</title>
</head>
<body>
<h1>Sistema de Controle de Produtos</h1>

<?php

switch($opcao) {

case "listar":
    if(count($produtos) == 0) {
        echo "Não há produtos cadastrados.<br>";
    } else {
        foreach($produtos as $p) {
            $total = $p['quantidade'] * $p['preco'];
            echo "<hr>";
            echo "Nome: " . $p['nome'] . "<br>";
            echo "Categoria: " . $p['categoria'] . "<br>";
            echo "Quantidade: " . $p['quantidade'] . "<br>";
            echo "Preço: " . $p['preco'] . "<br>";
            echo "Valor em estoque: " . $total . "<br>";
        }
    }
break;

case "buscar":
    $busca = $_POST['busca'];
    $encontrado = false;
    foreach($produtos as $p) {
        if($p['nome'] == $busca) {
            echo "Produto encontrado:<br>";
            echo "Nome: " . $p['nome'] . "<br>";
            echo "Categoria: " . $p['categoria'] . "<br>";
            echo "Quantidade: " . $p['quantidade'] . "<br>";
            echo "Preço: " . $p['preco'] . "<br>";
            $encontrado = true;
        }
    }
    if(!$encontrado) {
        echo "Produto não encontrado.<br>";
    }
break;

case "estoque_baixo":
    $tem = false;
    foreach($produtos as $p) {
        if($p['quantidade'] < 5) {
            echo "Produto: " . $p['nome'] . "<br>";
            echo "Quantidade: " . $p['quantidade'] . "<br><br>";
            $tem = true;
        }
    }
    if(!$tem) {
        echo "Não existem produtos com estoque baixo.<br>";
    }
break;

case "valor_total":
    $totalGeral = 0;
    foreach($produtos as $p) {
        $totalGeral += $p['quantidade'] * $p['preco'];
    }
    echo "Valor total do estoque: " . $totalGeral . "<br>";
break;

}

?>

<hr>

<h3>Cadastrar Produto</h3>
<form method="post">
Nome:<br>
<input type="text" name="nome" required><br><br>
Categoria:<br>
<input type="text" name="categoria" required><br><br>
Quantidade:<br>
<input type="number" name="quantidade" required><br><br>
Preço:<br>
<input type="number" step="0.01" name="preco" required><br><br>
<button name="opcao" value="salvar">Cadastrar</button>
</form>

<hr>

<h3>Buscar Produto</h3>
<form method="post">
Nome do produto:<br>
<input type="text" name="busca" required>
<button name="opcao" value="buscar">Buscar</button>
</form>

<hr>

<form method="post">
<button name="opcao" value="listar">Listar Produtos</button>
<button name="opcao" value="estoque_baixo">Produtos com Estoque Baixo</button>
<button name="opcao" value="valor_total">Valor Total do Estoque</button>
</form>

</body>
</html>