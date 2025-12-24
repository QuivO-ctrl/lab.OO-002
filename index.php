<?php 

// blueprint
class Produto{

    public static $preco = 2;
    public $quantidade = 3;
    public $total = 0;

    public function calcula_total() {
        $this->total = 10 * 20;
        
    }
    public static function gera_id() {
        return rand(min: 0,max: 9999);
    }

    function ler() {
        $this->calcula_total();
        return $this->total;
    }
}

$livro = new Produto();

$livro->calcula_total();
echo $livro->ler();

?>