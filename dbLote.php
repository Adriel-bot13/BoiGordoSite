<?php
 spl_autoload_register(function($class){
    require_once "classes/{$class}.class.php";
});

//Criando uma instancia da classe Lote
$lote = new Lote();

if (filter_has_var(INPUT_POST,"btnGravar")):
    $lote->setDescricao(filter_input(INPUT_POST,"descricao", FILTER_SANITIZE_STRING));
    $idLote = intval(filter_input(INPUT_POST, 'idLote'));

    if (empty($idLote)):
        if ($lote->add()){
            echo"a";
            echo "<script>window.alert('Lote adicionado com sucesso.');window.location.href='lotes.php'</script>";
        }
        else{
            echo"<script>window.alert('Erro ao adicionar a lote.');window.open(document.,'_self');</script>";
        }
    else:
        if ($lote->update('id_lote', $idLote)) {
            echo "<script>window.alert('Lote alterado com sucesso.');window.location.href='lotes.php';</script>";
        } else {
            echo "<script>window.alert('Erro ao alterar lote.');window.open(document.referrer,'_self');</script>";
        }
    endif;

elseif (filter_has_var(INPUT_POST, "btnDeletar")):
    $idLote = intval(filter_input(INPUT_POST, "idLote"));
    if ($lote->delete("id_lote", $idLote)):
        header("location:lotes.php");
    else:
        echo "<script> window.alert('Erro ao deletar.'); window.open(document.referrer, '_self');</script>";
    endif;
endif;