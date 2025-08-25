<?php
spl_autoload_register(function ($class) {
    require_once "classes/{$class}.class.php";
});

$animal = new Animal();

if (filter_has_var(INPUT_POST, "btnGravar")):
    $animal->setIdentificador(filter_input(INPUT_POST, "id"));
    $animal->setDataNascimento(filter_input(INPUT_POST, "dataNascimento"));
    $animal->setSexo(filter_input(INPUT_POST, "sexo"));
    $animal->setIdMae(filter_input(INPUT_POST, "mae"));
    $animal->setIdRaca(filter_input(INPUT_POST, "raca"));
    $animal->setIdLote(filter_input(INPUT_POST, "lote"));

    $idAnimal = filter_input(INPUT_POST, 'idAnimal');

    if (empty($idAnimal)):
        if ($animal->add()) {
            echo "<script>window.alert('Animal adicionado com sucesso.');window.location.href='animais.php'</script>";
        } else {
            echo "<script>window.alert('Erro ao adicionar a animal.');window.open(document.,'_self');</script>";
        }
    else:
        if ($animal->update('id_animal', $idAnimal)) {
            echo "<script>window.alert('Animal alterado com sucesso.');window.location.href='animais.php';</script>";
        } else {
            echo "<script>window.alert('Erro ao alterar animal.');window.open(document.referrer,'_self');</script>";
        }
    endif;

elseif (filter_has_var(INPUT_POST, "btnDeletar")):
    $idAnimal = intval(filter_input(INPUT_POST, "idAnimal"));
    if ($animal->delete("id_animal", $idAnimal)):
        header("location:animais.php");
    else:
        echo "<script> window.alert('Erro ao deletar.'); window.open(document.referrer, '_self');</script>";
    endif;
endif;
?>