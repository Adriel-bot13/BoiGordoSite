<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Animal</title>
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
    
    $edtLote = new Lote();
    $edtRaca = new Raca();
    $edtMae = new Animal();

    if (filter_has_var(INPUT_POST, "idAnimal")) {
        $edtAnimal = new Animal();

        $idAnimal = filter_input(INPUT_POST, "idAnimal");
        $animal = $edtAnimal->search("id_animal", $idAnimal);
    }
    ?>

    <main class="container">
        <form action="dbAnimal.php" method="post" class="row g3 mt-3">
            <input type="hidden" value="<?php echo $animal->id_animal ?? null; ?>" name="idAnimal">
            <div class="col-md-6 mt-3">
                <label for="id" name="id">Identificador</label>
                <input type="text" id="id" name="id" placeholder="Digite o identificador do animal" required
                    class="form-control" value="<?php echo $animal->identificador ?? null ?>">
            </div>

            <div class="col-md-6 mt-3">
                <label for="dataNascimento" name="dataNascimento">Data de Nascimento</label>
                <input type="date" id="dataNascimento" name="dataNascimento"
                    placeholder="Digite a data de nascimento do animal" required class="form-control"
                    value="<?php echo $animal->data_nascimento ?? null ?>">
            </div>

            <div class="col-md-3 mt-3">
                <label for="sexo" name="sexo">Sexo</label>
                <select name="sexo" id="sexo" required class="form-select">
                    <option selected disabled>Selecione o Sexo...</option>
                    <?php
                    $sexos = [
                        "F" => "Fêmea",
                        "M" => "Macho"
                    ];

                    foreach ($sexos as $valor => $rotulo):
                        ?>
                        <option <?php echo isset($animal) && $animal->sexo == $valor ? "selected" : "" ?> value="<?php echo $valor ?>">
                            <?php echo $rotulo ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 mt-3">
                <label for="mae" name="mae">Mãe</label>
                <select name="mae" id="mae" required class="form-select">
                    <option selected disabled>Selecione a Mãe...</option>
                    <?php
                    $maes = $edtMae->all();
                    foreach ($maes as $m):
                        if ($m->sexo == "F"):
                            ?>
                            <option <?php echo isset($animal) && $animal->id_mae == $m->id_animal ? "selected" : "" ?>
                                value="<?php echo $m->id_animal ?>"><?php echo $m->identificador ?></option>
                        <?php endif; endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 mt-3">
                <label for="lote" name="lote">Lote</label>
                <select name="lote" id="lote" required class="form-select">
                    <option selected disabled>Selecione o Lote...</option>
                    <?php
                    $lotes = $edtLote->all();
                    foreach ($lotes as $l):
                        ?>
                        <option <?php echo isset($animal) && $animal->id_lote == $l->id_lote ? "selected" : "" ?>
                            value="<?php echo $l->id_lote ?>"><?php echo $l->descricao ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 mt-3">
                <label for="raca" name="raca">Raça</label>
                <select name="raca" id="raca" required class="form-select">
                    <option selected disabled>Selecione a Raça...</option>
                    <?php
                    $racas = $edtRaca->all();
                    foreach ($racas as $r):
                        ?>
                        <option <?php echo isset($animal) && $animal->id_raca == $r->id_raca ? "selected" : "" ?>
                            value="<?php echo $r->id_raca ?>"><?php echo $r->nome ?></option>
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