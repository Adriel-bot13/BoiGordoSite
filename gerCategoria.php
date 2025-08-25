<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/baseAdmin.css">
    <link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">
    <title>Gerenciar Categoria</title>
</head>
<body>
    <header>
        <?php require_once "_parts/_menu.php" ?>
    </header>

    <main>
        <?php
        spl_autoload_register(function ($class) {
            require_once "classes/{$class}.class.php";
        });

        if (filter_has_var(INPUT_POST, "idCategoria")){
            $edtCategoria = new Categoria;
            $idCategoria = intval(filter_input(INPUT_POST, "idCategoria"));
            $categoria = $edtCategoria->search("id_categoria", $idCategoria);
        }
        ?>
        <form action="dbCategoria.php" method="post" class="container mt-3 col-6">

            <input type="hidden" value="<?php echo $categoria->id_categoria ?? null;?>" name="idCategoria">
            <div class="mt-3">
                <!-- Rotulo -->
                <label for="nome" class="form-laber">Nome</label>
                <!-- Caixa de texto -->
                <input type="text" name="nome" id="nome"
                placeholder="Digite o nome da categoria" class="form-control" required value="<?php echo $categoria->nome ?? null; ?>">
            </div>
            <div class="mt-3">
                <button type="submit" name="btnGravar" id="btnGravar" class="btn btn-outline-primary">Gravar</button>
            </div>
        </form>
    </main>
    
    <footer>
        <?php require_once "_parts/_footer.php"; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" ></script>
</body>
</html>