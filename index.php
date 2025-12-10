<?php 

// blueprint / molde / padrão / fábrica de objetos
class Produto{

    public $preco = 2;
    public $cor = "verde";
    public $total = 0;

    function calcula_total() {

    }
}

$livro = new Produto(); // Instanciação
/* echo "livro " . $livro->preco;
echo "<br>"; */
$livro->preco = 10; // não afeta o molde padrão

$celular = new Produto(); // Instanciação
echo "celular " . $celular->preco;
?>