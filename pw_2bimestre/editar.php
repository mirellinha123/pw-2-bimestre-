<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Funko - Stranger Things</title>
    <link rel="icon" type="image/icon" href="img/favicon.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-arcade sticky-top">
        <div class="container">
            <a class="navbar-brand arcade-title flicker" href="index.php">Stranger Things</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
    </nav>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <h1 class="arcade-title text-center mb-4">Editar Funko</h1>

                <?php
                try {
                    include "conexao.php";

                    if (isset($_GET['id']) && is_numeric(base64_decode($_GET['id']))) {
                        $id = base64_decode($_GET['id']);
                    } else {
                        throw new Exception("Funko não existe!");
                    }

                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                        $sql = "select * from funkos where id = $id";
                        $resultado = $conexao->query($sql);
                        $dados = $resultado->fetch_assoc();

                        $codigo = $dados['codigo'];
                        $produto = $dados['produto'];
                        $descricao = $dados['descricao'];
                        $dt = new DateTime($dados['data'], new DateTimeZone("America/Sao_Paulo"));
                        $data = $dt->format("Y-m-d");
                        $valor = $dados['valor'];
                    } else {
                        $codigo = $_POST['codigo'];
                        $produto = $_POST['produto'];
                        $descricao = $_POST['descricao'];
                        $data = $_POST['data'];
                        $valor = $_POST['valor'];

                        $sql = "update funkos set produto='" . htmlspecialchars($produto) .
                            "', descricao='" . htmlspecialchars($descricao) .
                            "', data='$data', valor=$valor, codigo=$codigo where id=$id";

                        $resultado = $conexao->query($sql);

                        echo "<div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">\n";
                        echo "    <h4>Sucesso!</h4>\n";
                        echo "    <p>Funko atualizado com sucesso!</p>\n";
                        echo "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>\n";
                        echo "    <a href=\"index.php\" class=\"btn btn-arcade mt-3\">Voltar</a>\n";
                        echo "</div>\n";
                    }
                } catch (Exception $e) {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n";
                    echo "    <h4>Erro:</h4>\n";
                    echo "    <p>{$e->getMessage()}</p>\n";
                    echo "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>\n";
                    echo "    <a href=\"index.php\" class=\"btn btn-arcade mt-3\">Voltar</a>\n";
                    echo "</div>\n";
                }
                ?>

                <?php if (!empty($codigo)): ?>
                    <?php $id_encoded = base64_encode($id); ?>
                    <form name="produto" id="formProduto" action="editar.php?id=<?= $id_encoded; ?>" method="post"
                        class="arcade-card arcade-card-red">
                        <div class="mb-3">
                            <label for="codigo" class="form-label text-verde-neon">Código:</label>
                            <input type="number" class="form-control arcade-input" id="codigo" name="codigo"
                                value="<?php echo $codigo; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="produto" class="form-label text-verde-neon">Produto:</label>
                            <input type="text" class="form-control arcade-input" id="produto" name="produto"
                                value="<?php echo $produto; ?>" maxlength="80" required>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label text-verde-neon">Descrição:</label>
                            <textarea class="form-control arcade-input" id="descricao" name="descricao" rows="4"
                                required><?php echo $descricao; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="data" class="form-label text-verde-neon">Data:</label>
                            <input type="date" class="form-control arcade-input" id="data" name="data"
                                value="<?php echo $data; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="valor" class="form-label text-verde-neon">Valor (R$):</label>
                            <input type="number" class="form-control arcade-input" id="valor" name="valor"
                                value="<?php echo $valor; ?>" step="0.01" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-arcade flex-grow-1 text-uppercase">Atualizar</button>
                            <button type="button" class="btn btn-arcade-green flex-grow-1 text-uppercase"
                                id="btnLimpar">Limpar</button>
                            <a href="index.php" class="btn btn-arcade flex-grow-1 text-uppercase">Cancelar</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 mt-5">
        <p>STRANGER THINGS FUNKOS POPS</p>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('btnLimpar').addEventListener('click', function () {
            document.getElementById('formProduto').reset();
        });
    </script>
</body>

</html>