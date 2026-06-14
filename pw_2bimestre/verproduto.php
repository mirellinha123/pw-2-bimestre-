<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Funko - Stranger Things</title>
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
        </div>
    </nav>


    <main class="container my-5">
        <div class="row">
            <div class="col-12">
                <h1 class="arcade-title text-center mb-4">Detalhes do Funko</h1>
            </div>
        </div>

        <?php
        try {
            include "conexao.php";

            if (isset($_GET['id']) && is_numeric(base64_decode($_GET['id']))) {
                $id = base64_decode($_GET['id']);
            } else {
                header("Location: index.php");
                exit();
            }

            $sql = "select * from funkos where id = $id";
            $query = $conexao->query($sql);

            if ($query->num_rows > 0) {
                $dados = $query->fetch_assoc();
                $produto = $dados["produto"];
                $codigo = $dados["codigo"];
                $descricao = $dados["descricao"];
                $dt = new DateTime($dados["data"], new DateTimeZone("America/Sao_Paulo"));
                $data = $dt->format("d/m/Y");
                $valor = "R$ " . number_format($dados["valor"], 2, ",", ".");
                $imagem = !empty($dados['imagem']) ? $dados['imagem'] : "SemImagem.png";
            } else {
                throw new Exception("Funko não encontrado!");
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
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="arcade-card arcade-card-red">
                        <img src="img/<?php echo $imagem; ?>" class="img-fluid mb-4" alt="<?php echo $produto; ?>"
                            style="border: 2px solid var(--vermelho-st);">

                        <h3 class="text-verde-neon mb-3"><?php echo $produto; ?></h3>

                        <div class="mb-3">
                            <p class="text-bege mb-2"><strong>Código:</strong> <?php echo $codigo; ?></p>
                            <p class="text-bege mb-2"><strong>Data:</strong> <?php echo $data; ?></p>
                            <p class="text-vermelho-st mb-2"><strong><?php echo $valor; ?></strong></p>
                        </div>

                        <div class="mb-4">
                            <p class="text-bege"><strong>Descrição:</strong></p>
                            <p class="text-bege"><?php echo $descricao; ?></p>
                        </div>

                        <a href="index.php" class="btn btn-arcade w-100">Voltar</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="text-center py-4 mt-5">
        <p>STRANGER THINGS FUNKOS POPS</p>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>