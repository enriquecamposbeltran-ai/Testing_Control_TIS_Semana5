<?php
require 'api/config/db.php';

if($conn){
    echo "Conexion OK";
} else {
    echo "Error al conectar";
}
