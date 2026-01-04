<?php

namespace Controllers;

use Model\AdminCita;
use MVC\Router;


class AdminController {

    publiC static function index(Router $router){

        session_start();

        isAdmin();

        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $fechas = explode('-', $fecha); 
       
        if( !checkdate( $fechas[1], $fechas[2],$fechas[0])){
            header('Location: /404');
        };

  
        // Consultar la base de datos
        $consulta  = "SELECT citas.id, citas.hora, ";
        $consulta .= "CONCAT(usuarios.nombre, ' ', usuarios.apellido) AS cliente, ";
        $consulta .= "usuarios.email, usuarios.telefono, ";
        $consulta .= "servicios.nombre AS servicio, servicios.precio ";
        $consulta .= "FROM citas ";
        $consulta .= "LEFT OUTER JOIN usuarios ON citas.usuarioID = usuarios.id ";
        $consulta .= "LEFT OUTER JOIN citaservicios ON citas.id = citaservicios.citasId ";
        $consulta .= "LEFT OUTER JOIN servicios ON servicios.id = citaservicios.serviciosId ";
        $consulta .= "WHERE fecha = '${fecha}'";
        

        $citas = AdminCita::SQL($consulta);

        $router->render('admin/index',[
            'nombre'=> $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);
    }
}
