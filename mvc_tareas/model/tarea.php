<?php
    class Tarea{
        private $conn;

        public function __construct()
        {
            $this->conn = new mysqli("localhost","usrtareas","Sonx2897","homework_db");
        }

        public function obtenerTareas(){
            $result = $this->conn->query("SELECT * from tareas");
            return $result->fetch_all(MYSQLI_ASSOC);    
        }

        public function agregarTareas($descripcion){
            $smt = $this->conn->prepare("INSERT INTO tareas (descripcion) VALUES (?)");
            $smt->bind_param("s",$descripcion);
            $smt->execute();
        }

        public function completarTarea($id){
            $smt = $this->conn->prepare("UPDATE tareas SET completada=1 WHERE idtareas=?");
            $smt->bind_param("i",$id);
            $smt->execute();
        }
    }
?>