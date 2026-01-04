<?php

namespace Controllers;

use Model\Cita;
use Model\Servicio;
use Model\CitaServicio;

class APIController {
    publiC static function index(){
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }

    publiC static function guardar(){

        //Almacena la cita y devuelve el ID
        $cita = new Cita($_POST); //$_POST['nombre']
        $resultado = $cita->guardar();

        $id = $resultado['id'];

        // Almacena las citas y el servicios
        // Almacena los servicios con el ID de la cita
        $idServicios = explode(",", $_POST['servicios']);
        foreach ( $idServicios as $idServicio){
            $args = [
                'citasId' => $id,
                'serviciosId' => $idServicio
            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }

        // Retornamos una respuesta
        echo json_encode( ['resultado' => $resultado]);
    }

    public static function eliminar(){

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'];
            $cita = Cita::find($id);
            $cita->eliminar();
            header('Location:' . $_SERVER['HTTP_REFERER']);// regresa a la pagina anterior
            
        }
      
        echo "eliminando";
    }
}