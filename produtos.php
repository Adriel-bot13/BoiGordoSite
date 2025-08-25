<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/baseAdmin.css">
    <title>Produtos</title>
    <link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">
</head>
<body>
    <header>
        <?php require_once "_parts/_menu.php" ?>
    </header>

    <main class="container mt-3">
        <div class="mt-3 mb-3">
            <h3>Produtos</h3>
            <a href="gerProduto.php" class="btn btn-outline-success">Novo Produto</a>
        </div>

        <table class="table table-striped table-hover">
            <thead class="table-secondary">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Categoria</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    spl_autoload_register(function ($class) {
                        require_once "classes/{$class}.class.php";
                    });
                    $p = new Produto();
                    $produtos = $p->sp_exibir("exibir_produto()");
                    foreach ($produtos as $produto):
                ?>
                    <tr>
                        <td><?php echo $produto->id_produto?></td>
                        <td><?php echo $produto->nome_produto?></t>
                        <td><?php echo $produto->nome_categoria?></t>
                        <td class="text-center d-flex gap-1 justify-content-center">
                            <form action="<?php echo htmlspecialchars("gerProduto.php") ?>" method="post" class="d-flex">
                                <input type="hidden" name="idProduto" value="<?php echo $produto->id_produto?>">
                                <button name="btnEditar" class="btn btn-primary btn-sm" type="submit" onclick="return confirm('Tem certeza que deseja editar o produto?');">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </form>
                            <form action="<?php echo htmlspecialchars("dbProduto.php") ?>" method="post" class="d-flex">
                                <input type="hidden" name="idProduto" value="<?php echo $produto->id_produto?>">
                                <button name="btnDeletar" class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Tem certeza que deseja deletar o produto?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <?php require_once "_parts/_footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" ></script>
</body>
</html>