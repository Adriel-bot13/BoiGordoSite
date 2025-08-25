<?php

class Animal extends CRUD {
    protected $table = "animal";
    private $id;
    private $identificador;
    private $data_nascimento;
    private $sexo;
    private $id_raca;
    private $id_mae;
    private $id_lote;

    public function setId($id) {
        $this->id = $id;
    }
    public function setIdentificador($identificador) {
        $this->identificador = $identificador;
    }
    public function setDataNascimento($data_nascimento) {
        $this->data_nascimento = $data_nascimento;
    }
    public function setSexo($sexo) {
        $this->sexo = $sexo;
    }
    public function setIdRaca($id_raca) {
        $this->id_raca = $id_raca;
    }
    public function setIdMae($id_mae) {
        $this->id_mae = $id_mae;
    }
    public function setIdLote($id_lote) {
        $this->id_lote = $id_lote;
    }
    public function getId() {
        return $this->id;
    }
    public function getIdentificador() {
        return $this->identificador;
    }
    public function getDataNascimento() {
        return $this->data_nascimento;
    }
    public function getSexo() {
        return $this->sexo;
    }
    public function getIdRaca() {
        return $this->id_raca;
    }
    public function getIdMae() {
        return $this->id_mae;
    }
    public function getIdLote() {
        return $this->id_lote;
    }

    public function add(){
        $sql = "INSERT INTO $this->table (identificador, data_nascimento, sexo, id_raca, id_mae, id_lote) 
                VALUES (:identificador, :data_nascimento, :sexo, :id_raca, :id_mae, :id_lote)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':identificador', $this->identificador, PDO::PARAM_STR);
        $stmt->bindParam(':data_nascimento', $this->data_nascimento, PDO::PARAM_STR);
        $stmt->bindParam(':sexo', $this->sexo, PDO::PARAM_STR);
        $stmt->bindParam(':id_raca', $this->id_raca, PDO::PARAM_INT);
        $stmt->bindParam(':id_mae', $this->id_mae, PDO::PARAM_INT);
        $stmt->bindParam(':id_lote', $this->id_lote, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function update(string $campo, int $id){
        $sql = "UPDATE $this->table SET identificador=:identificador, data_nascimento=:data_nascimento, sexo=:sexo, id_raca=:id_raca, id_mae=:id_mae, id_lote=:id_lote WHERE $campo=:id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':identificador', $this->identificador);
        $stmt->bindParam(':data_nascimento', $this->data_nascimento);
        $stmt->bindParam(':sexo', $this->sexo);
        $stmt->bindParam(':id_raca', $this->id_raca, PDO::PARAM_INT);
        $stmt->bindParam(':id_mae', $this->id_mae, PDO::PARAM_INT);
        $stmt->bindParam(':id_lote', $this->id_lote, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}