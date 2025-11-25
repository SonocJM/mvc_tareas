<?php 
    require_once "./controller/TareaController.php";

    $controller = new TareaController();

    if(isset($_GET['action'])){
        if($_GET['action'] == 'agregar' && !empty($_POST['descripcion'])){
                $controller->agregar($_POST['descripcion']);
        }elseif ($_GET['action'] == 'completar' && isset($_GET['id'])){
            $controller->completar($_GET['id']);
        }
    }else {
        $controller->listar();
    }
?>