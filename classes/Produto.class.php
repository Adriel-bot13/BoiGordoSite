<?php

class Produto extends CRUD {
    protected $table = "produto";
    private $id;
    private $nome;
    private $id_categoria;

    public function setId($id) {
        $this->id = $id;
    }
    public function setNome($nome) {
        $this->nome = $nome;
    }
    public function setIdCategoria($id_categoria) {
        $this->id_categoria = $id_categoria;
    }
    public function getId() {
        return $this->id;
    }
    public function getNome() {
        return $this->nome;
    }
    public function gerIdCategoria() {
        return $this->id_categoria;
    }

    public function add(){
        $sql = "INSERT INTO $this->table (nome, id_categoria) 
                VALUES (:nome, :id_categoria)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nome', $this->nome, PDO::PARAM_STR);
        $stmt->bindParam(':id_categoria', $this->id_categoria, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update(string $campo, int $id){
        $sql = "UPDATE $this->table SET nome =:nome, id_categoria =:id_categoria WHERE $campo=:id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':id_categoria', $this->id_categoria);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}