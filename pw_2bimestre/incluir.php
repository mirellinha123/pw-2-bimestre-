<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Funko</title>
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
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="incluir.php">Incluir</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <h1 class="arcade-title text-center mb-4">Adicionar <br> Novo Funko</h1>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    try {
                        include "conexao.php";

                        $codigo = $_POST['codigo'];
                        $produto = $_POST['produto'];
                        $descricao = $_POST['descricao'];
                        $data = $_POST['data'];
                        $valor = $_POST['valor'];
                        $target_dir = "img/";
                        $arquivo = basename($_FILES["foto"]["name"]);
                        $target_file = $target_dir . $arquivo;

                        $sql = "insert into funkos (codigo, produto, descricao, data, valor, imagem) 
                                values ('$codigo', '$produto', '$descricao', '$data', $valor, '$arquivo')";

                        $resultado = $conexao->query($sql);

                        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                            echo "<div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">\n";
                            echo "    <h4>Sucesso!</h4>\n";
                            echo "    <p>Funko adicionado com sucesso!</p>\n";
                            echo "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>\n";
                            echo "    <a href=\"index.php\" class=\"btn btn-arcade mt-3\">Voltar</a>\n";
                            echo "</div>\n";
                        } else {
                            throw new Exception("Erro ao fazer upload da imagem.");
                        }
                    } catch (Exception $e) {
                        echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n";
                        echo "    <h4>Erro:</h4>\n";
                        echo "    <p>{$e->getMessage()}</p>\n";
                        echo "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>\n";
                        echo "</div>\n";
                    }
                }
                ?>

                <form name="produto" action="incluir.php" method="post" enctype="multipart/form-data"
                    class="arcade-card arcade-card-red">
                    <div class="mb-3">
                        <label for="codigo" class="form-label text-verde-neon">Código:</label>
                        <input type="number" class="form-control arcade-input" id="codigo" name="codigo" required>
                    </div>

                    <div class="mb-3">
                        <label for="produto" class="form-label text-verde-neon">Produto:</label>
                        <input type="text" class="form-control arcade-input" id="produto" name="produto" maxlength="80"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label text-verde-neon">Descrição:</label>
                        <textarea class="form-control arcade-input" id="descricao" name="descricao" rows="4"
                            required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="data" class="form-label text-verde-neon">Data:</label>
                        <input type="date" class="form-control arcade-input" id="data" name="data" required>
                    </div>

                    <div class="mb-3">
                        <label for="valor" class="form-label text-verde-neon">Valor (R$):</label>
                        <input type="number" class="form-control arcade-input" id="valor" name="valor" step="0.01"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label text-verde-neon">Imagem:</label>
                        <input type="file" class="form-control arcade-input" id="imagemnova" name="foto"
                            accept="image/*" required>
                    </div>

                    <div class="mb-3">
                        <p class="text-verde-neon">Pré-visualização:</p>
                        <img src="img/SemImagem.png" id="preview" class="img-fluid img-thumbnail" alt="sem imagem"
                            style="border: 2px solid var(--verde-neon); width: 200px;">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-arcade flex-grow-1 text-uppercase">Adicionar</button>
                        <button type="reset" class="btn btn-arcade-green flex-grow-1 text-uppercase">Limpar</button>
                        <a href="index.php" class="btn btn-arcade flex-grow-1 text-uppercase">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 mt-5">
        <p>STRANGER THINGS FUNKOS POPS</p>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('imagemnova').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>

</html>