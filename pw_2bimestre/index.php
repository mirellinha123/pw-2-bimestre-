<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Funkos-Stranger Things</title>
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
						<a class="nav-link active" href="index.php">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="incluir.php">Incluir</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>

	<main class="container my-5">
		<div class="row mb-4">
			<div class="col-12">
				<h1 class="arcade-title text-center">Coleção Funko Pop</h1>
			</div>
		</div>

		<header class="mb-4">
			<div class="row">
				<div class="col-12">
					<form action="#" method="post" class="mb-3">
						<div class="input-group">
							<input type="search" class="form-control arcade-input"
								placeholder="Digite o nome do funko..." id="busca" name="filtro">
							<button class="btn btn-arcade" type="submit">Pesquisar</button>
						</div>
					</form>
				</div>
			</div>
		</header>

		<?php
		try {
			include "conexao.php";

			$sql = "";
			if ($_SERVER["REQUEST_METHOD"] == "POST") {
				$filtro = $_POST["filtro"];
				$sql = "select * from funkos where produto like '%$filtro%' order by produto";
			} else {
				$sql = "select * from funkos order by produto";
			}

			$query = $conexao->query($sql);

			if ($query->num_rows > 0) {
				echo "<div class=\"table-responsive\">\n";
				echo "    <table class=\"table table-arcade table-hover\">\n";
				echo "        <thead>\n";
				echo "            <tr>\n";
				echo "                <th width=\"50px\">ID</th>\n";
				echo "                <th width=\"100px\">Código</th>\n";
				echo "                <th width=\"250px\">Produto</th>\n";
				echo "                <th width=\"100px\">Valor</th>\n";
				echo "                <th width=\"100px\">Imagem</th>\n";
				echo "                <th width=\"300px\" class=\"text-end\">Ações</th>\n";
				echo "            </tr>\n";
				echo "        </thead>\n";
				echo "        <tbody>\n";

				while ($dados = mysqli_fetch_array($query)) {
					$id = base64_encode($dados['id']);
					$imagem = !empty($dados['imagem']) ? $dados['imagem'] : "SemImagem.png";

					echo "            <tr>\n";
					echo "                <td>{$dados['id']}</td>\n";
					echo "                <td>{$dados['codigo']}</td>\n";
					echo "                <td>{$dados['produto']}</td>\n";
					echo "                <td>R$ " . number_format($dados['valor'], 2, ",", ".") . "</td>\n";
					echo "                <td>\n";
					echo "                    <a href=\"verproduto.php?id=$id\">\n";
					echo "                        <img src=\"img/$imagem\" class=\"foto-tabela\" alt=\"{$dados['produto']}\">\n";
					echo "                    </a>\n";
					echo "                </td>\n";
					echo "                <td class=\"text-end\">\n";
					echo "                    <a href=\"verproduto.php?id=$id\" class=\"btn btn-arcade btn-sm\">Ver</a>\n";
					echo "                    <a href=\"editar.php?id=$id\" class=\"btn btn-arcade btn-sm\">Editar</a>\n";
					echo "                    <a href=\"#\" class=\"btn btn-arcade btn-sm\" data-bs-toggle=\"modal\" data-bs-target=\"#excluirModal\" data-produto=\"$id\">Apagar</a>\n";
					echo "                </td>\n";
					echo "            </tr>\n";
				}

				echo "        </tbody>\n";
				echo "    </table>\n";
				echo "</div>\n";
			} else {
				echo "<div class=\"alert alert-info text-center\" role=\"alert\">\n";
				echo "    <h4>Nenhum funko encontrado!</h4>\n";
				echo "</div>\n";
			}
		} catch (Exception $e) {
			echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n";
			echo "    <h4>Erro:</h4>\n";
			echo "    <p>{$e->getMessage()}</p>\n";
			echo "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>\n";
			echo "</div>\n";
		}
		?>
	</main>

	<?php include "modal.php"; ?>

	<footer class="text-center py-4 mt-5">
		<p>STRANGER THINGS FUNKOS POPS</p>
	</footer>

	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/dialogo.js"></script>
</body>

</html>