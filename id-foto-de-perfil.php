<?php

// Iniciar sesión
session_start();

// Verificar si hay sesión iniciada
if (isset($_SESSION['usuario_id'])) {
    $idUsuario = $_SESSION['usuario_id'];

    // Conectarse a la base de datos
    $db = new mysqli('localhost', 'usuario_db', 'contrasena_db', 'nombre_db');

    // Consultar foto de perfil en la base de datos
    $sql = "SELECT foto_perfil FROM usuarios WHERE id_usuario = '$idUsuario'";
    $resultado = $db->query($sql);

    if ($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();
        $fotoPerfil = $fila['foto_perfil'];
