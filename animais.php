<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="css/baseAdmin.css">
    <link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">
    <title>Animais</title>
</head>

<body>
    <header>
        <?php require_once "_parts/_menu.php" ?>
    </header>
    <main class="container mt-3">
        <div class="mt-3 mb-3">
            <h3>Animais</h3>
            <a href="gerAnimal.php" class="btn btn-outline-success">Novo Animal</a>
        </div>

        <table class="table table-striped table-hover">
            <thead class="table-secondary">
                <tr>
                    <th class="col">#</th>
                    <th class="col">Identificador</th>
                    <th class="col">Mãe</th>
                    <th class="col">Nascimento</th>
                    <th class="col">Sexo</th>
                    <th class="col">Raça</th>
                    <th class="col">Lote</th>
                    <th class="col text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                spl_autoload_register(function ($class) {
                    require_once "classes/{$class}.class.php";
                });

                $animal = new Animal();
                $animais = $animal->sp_exibir("exibir_animal()");

                if ($animais) {
                    foreach ($animais as $a) : ?>   
                        <tr>
                            <td><?php echo $a->id_animal ?></td>
                            <td><?php echo $a->identificador ?></td>
                            <td><?php echo $a->Mãe ?></td>
                            <td><?php echo $a->data_nascimento ?></td>
                            <td><?php echo $a->sexo ?></td>
                            <td><?php echo $a->nome ?></td>
                            <td><?php echo $a->descricao ?></td>
                            <td class="text-center d-flex gap-1 justify-content-center">
                                <form action="<?php echo htmlspecialchars("gerAnimal.php") ?>" method="post" class="d-flex text-center">
                                    <input type="hidden" name="idAnimal" value="<?php echo $a->id_animal ?>">
                                    <button name="btnEditar" class="btn btn-primary btn-sm" type="submit"
                                        onclick="return confirm('Tem certeza que deseja editar o animal?');">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </form>
                                <form action="<?php echo htmlspecialchars("dbAnimal.php") ?>" method="post" class="d-flex">
                                    <input type="hidden" name="idAnimal" value="<?php echo $a->id_animal ?>">
                                    <button name="btnDeletar" class="btn btn-danger btn-sm" type="submit"
                                        onclick="return confirm('Tem certeza que deseja deletar o animal?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach;
                }
                ?>
            </tbody>
        </table>
    </main>
    <footer>
        <?php require_once "_parts/_footer.php" ?>
    </footer>
</body>

</html>