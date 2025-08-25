<?php
spl_autoload_register(function ($class) {
    require_once "classes/{$class}.class.php";
});

$produto = new Produto();

if (filter_has_var(INPUT_POST, "btnGravar")):
    $produto->setNome(filter_input(INPUT_POST, "nome"));
    $produto->setIdCategoria(filter_input(INPUT_POST, "categoria"));

    $idProduto = filter_input(INPUT_POST, 'idProduto');

    if (empty($idProduto)):
        if ($produto->add()) {
            echo "<script>window.alert('Produto adicionado com sucesso.');window.location.href='produtos.php'</script>";
        } else {
            echo "<script>window.alert('Erro ao adicionar a produto.');window.open(document.,'_self');</script>";
        }
    else:
        if ($produto->update('id_produto', $idProduto)) {
            echo "<script>window.alert('Produto alterado com sucesso.');window.location.href='produtos.php';</script>";
        } else {
            echo "<script>window.alert('Erro ao alterar produto.');window.open(document.referrer,'_self');</script>";
        }
    endif;

elseif (filter_has_var(INPUT_POST, "btnDeletar")):
    $idProduto = intval(filter_input(INPUT_POST, "idProduto"));
    if ($produto->delete("id_produto", $idProduto)):
        header("location:produtos.php");
    else:
        echo "<script> window.alert('Erro ao deletar.'); window.open(document.referrer, '_self');</script>";
    endif;
endif;
?>