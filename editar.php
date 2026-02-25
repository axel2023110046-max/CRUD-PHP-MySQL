<?php
    require __DIR__ . '/includes/funciones.php';
    
    // 1. Obtener el ID de la URL y cargar los datos actuales
    $id = $_GET['id'];
    if (!$id) {
        header('Location: index.php');
    }
    $usuario = obtener_usuario_por_id($id);

    // 2. Procesar el formulario cuando se envía
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        editar_usuario($_POST);
        header('Location: index.php');
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
    <a href="index.php">Inicio</a>
</nav>

<div class="container">
    <h2>Editar Usuario: <?php echo $usuario['nombre'] . " " . $usuario['apellido']; ?></h2>
    
    <form method="POST" id="formulario">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

        <label>Nombre:</label>
        <input name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
        
        <label>Apellido:</label>
        <input name="apellido" value="<?php echo $usuario['apellido']; ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>
        
        <label>Teléfono:</label>
        <input name="telefono" value="<?php echo $usuario['telefono']; ?>">
        
        <label>Dirección:</label>
        <input name="direccion" value="<?php echo $usuario['direccion']; ?>">
        
        <label>Ciudad:</label>
        <input name="ciudad" value="<?php echo $usuario['ciudad']; ?>">
        
        <label>País:</label>
        <input name="pais" value="<?php echo $usuario['pais']; ?>">
        
        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha" value="<?php echo $usuario['fecha_nacimiento']; ?>">
        
        <label>Género:</label>
        <select name="genero">
            <option value="Masculino" <?php echo ($usuario['genero'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
            <option value="Femenino" <?php echo ($usuario['genero'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
        </select>
        
        <button type="submit">Guardar Cambios</button>
        <a href="index.php" style="margin-left: 10px;">Cancelar</a>
    </form>
</div>

<script src="js/validar.js"></script>

</body>
</html>