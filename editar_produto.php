<?php
include 'conexao.php';

$id = $_GET['id'];
$sql = "SELECT * FROM produtos WHERE id=$id";
$result = $conn->query($sql);
$produto = $result->fetch_assoc();

if(isset($_POST['atualizar'])){
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    if($_FILES['imagem']['name']){
        $imagem = $_FILES['imagem']['name'];
        $tmp = $_FILES['imagem']['tmp_name'];
        $caminho = "imagens/" . $imagem;
        move_uploaded_file($tmp, $caminho);
        $sql = "UPDATE produtos SET nome='$nome', descricao='$descricao', preco='$preco', quantidade='$quantidade', imagem='$caminho' WHERE id=$id";
    } else {
        $sql = "UPDATE produtos SET nome='$nome', descricao='$descricao', preco='$preco', quantidade='$quantidade' WHERE id=$id";
    }

    if($conn->query($sql)){
        echo "<p style='color:green'>Produto atualizado!</p>";
        header("Refresh:1; url=listar_produtos.php");
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>

<h2>Editar Produto</h2>
<form method="POST" enctype="multipart/form-data">
    Nome: <input type="text" name="nome" value="<?php echo $produto['nome']; ?>" required><br><br>
    Descrição: <textarea name="descricao"><?php echo $produto['descricao']; ?></textarea><br><br>
    Preço: <input type="number" step="0.01" name="preco" value="<?php echo $produto['preco']; ?>" required><br><br>
    Quantidade: <input type="number" name="quantidade" value="<?php echo $produto['quantidade']; ?>" required><br><br>
    Imagem: <input type="file" name="imagem"><br><br>
    <button type="submit" name="atualizar">Atualizar Produto</button>
</form>

<br>
<a href="listar_produtos.php">Voltar à Lista</a>


<!DOCTYPE html>
<html>
<head>
    <title>Cadastro de Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" required><br><br>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" required><br><br>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea><br><br>

        <label>Imagem:</label>
        <input type="file" name="imagem" accept="image/*"><br><br>

        <input type="submit" value="Salvar Produto">
    </form>
    <br>
    <a href="listar_produtos.php">Ver Produtos</a>
</body>
</html>
