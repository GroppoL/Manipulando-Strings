 <!-- Atividade feita por Victor Luiz e Lívia Groppo -->

<?php
class Usuario {
    public $nome;
    public $email;
    public $frase;

    public function __construct($nome, $email, $frase) {
    //1. Nome formatado
        $this->nome = ucwords(strtolower($nome));
    $this->email = $email;
    //6. Frase invertida
        $this->frase = $frase;
    }

    public function mostrarInformacao() {
        echo "<h2>Informações do Usuario</h2>";
        //3. Primeiro nome 
            $p = explode(" ", $this->nome)[0];
        echo "<div class='resultado'>";
        echo "<p><strong>Nome:</strong> {$this->nome}</p>";
            //EXTRA
            echo "<p>Nome em MAIÚSCULO: ".strtoupper($this->nome)."</p>";
        echo "<p>Primeiro nome: {$p}</p>";
        //2. Quantidade de caracteres
            echo "<p>Quantidade de caracteres: " . strlen($this->nome) . "</p>";
        echo "<p><strong>Email:</strong> {$this->email}</p>";
        //4. Email verificado
            echo "<p>".(strpos($this->email,"@")!==false?"Email válido!":"Email inválido!")."</p>";
        echo "<p><strong>Frase:</strong> {$this->frase}</p>";
            //EXTRA
            echo "<p>10 primeiros caracteres: ".substr($this->frase,0,01)."</p>";
            //EXTRA
            echo "<p>Quantidade da letra 'a': ".substr_count($this->frase,"a")."</p>";
        //5.    Censura automática
            echo  "<p>Frase modificada: ".str_replace("tecnologia","programação",$this->frase)."</p>";
        //6. Frase invertida
            echo "<p>Frase invertida: ".strrev($this->frase)."</p>";
            //EXTRA
            echo "<p>Frase repetida: ".str_repeat($this->frase,3)."</p>";
        //7. Comparação de palavras
            echo  "<p>".(strcasecmp($p,"admin")===0?"Usuário administrador detectado!":"Usuário comum")."</p>";
        echo "</div>";



    }
}

?>
