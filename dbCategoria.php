<?php
 spl_autoload_register(function($class){
    require_once "classes/{$class}.class.php";
});

//Criando uma instancia da classe Categoria
$categoria = new Categoria();

if (filter_has_var(INPUT_POST,"btnGravar")):
    $categoria->setNome(filter_input(INPUT_POST,"nome", FILTER_SANITIZE_STRING));
    $idCategoria = intval(filter_input(INPUT_POST, 'idCategoria'));

    if (empty($idCategoria)):
        if ($categoria->add()){
            echo "<script>window.alert('Categoria adicionada com sucesso.');window.location.href='categorias.php'</script>";
        }
        else{
            echo"<script>window.alert('Erro ao adicionar a categoria.');window.open(document.,'_self');</script>";
        }
    else:
        if ($categoria->update('id_categoria', $idCategoria)) {
            echo "<script>window.alert('Categoria alterada com sucesso.');window.location.href='categorias.php';</script>";
        } else {
            echo "<script>window.alert('Erro ao alterar categoria.');window.open(document.referrer,'_self');</script>";
        }
    endif;

elseif (filter_has_var(INPUT_POST, "btnDeletar")):
    $idCategoria = intval(filter_input(INPUT_POST, "idCategoria"));
    if ($categoria->delete("id_categoria", $idCategoria)):
        header("location:categorias.php");
    else:
        echo "<script> window.alert('Erro ao deletar.'); window.open(document.referrer, '_self');</script>";
    endif;
endif;