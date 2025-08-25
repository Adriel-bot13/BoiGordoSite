<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/baseAdmin.css">
    <link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">
</head>

<body>
    <header>
        <?php require_once "_parts/_menu.php"; ?>
    </header>

    <?php
    spl_autoload_register(function ($class) {
        require_once "classes/{$class}.class.php";
    });

    $edtCategoria = new Categoria();

    if (filter_has_var(INPUT_POST, "idProduto")) {
        $edtProduto = new Produto();

        $idProduto = filter_input(INPUT_POST, "idProduto");
        $produto = $edtProduto->search("id_produto", $idProduto);
    }
    ?>

    <main class="container">
        <form action="dbProduto.php" method="post" class="row g3 mt-3">
            <input type="hidden" value="<?php echo $produto->id_produto ?? null; ?>" name="idProduto">
            <div class="col-md-6 mt-3">
                <label for="nome" name="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Digite o nome do produto" required
                    class="form-control" value="<?php echo $produto->nome ?? null ?>">
            </div>

            <div class="col-md-6 mt-3">
                <label for="categoria" name="categoria">Categoria</label>
                <select name="categoria" id="categoria" required class="form-select">
                    <option selected disabled>Selecione a Categoria...</option>
                    <?php
                    $categorias = $edtCategoria->all();
                    foreach ($categorias as $c):
                        var_dump($produto->id_categoria);
                        ?>
                        <option <?php echo isset($produto) && $produto->id_categoria == $c->id_categoria ? "selected" : "" ?>
                        value="<?php echo $c->id_categoria ?>"><?php echo $c->nome ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-1 mt-3">
                <button type="submit" id="btnGravar" name="btnGravar"
                    class="btn btn-outline-primary mt-3">Gravar</button>
            </div>
        </form>
    </main>
    <footer>
        <?php require_once "_parts/_footer.php"; ?>
    </footer>
</body>

</html>