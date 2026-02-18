<?php
$host = "localhost";
$dbname = "xxxxxx";
$username = "xxxxxx";
$password = "xxxxxx";


try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}


function validarRut($rut) {
    if (!preg_match("/^[0-9]{1,8}[-][0-9kK]{1}$/", $rut)) {
        return false;
    }
    $rut = explode('-', $rut);
    $numero = $rut[0];
    $verificador = strtolower($rut[1]);

    $factor = 2;
    $suma = 0;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $suma += $factor * $numero[$i];
        $factor = ($factor == 7) ? 2 : $factor + 1;
    }

    $dv = 11 - ($suma % 11);
    if ($dv == 11) {
        $dv = 0;
    } elseif ($dv == 10) {
        $dv = 'k';
    }

    return $verificador == $dv;
}

// Validación del formulario
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['input-nombre']);
    $apellido = trim($_POST['input-apellido']);
    $rut = trim($_POST['input-rut']);
    $telefono = trim($_POST['input-telefono']);
    $email = trim($_POST['input-email']);
    $total = trim($_POST['input-total']);
    $serial = trim($_POST['input-serial']);
    $foto_nombre = "la_foto.png";

    // Validación de campos
    if (empty($nombre)) {
        $errores['nombre'] = "El nombre es obligatorio.";
    }

    if (empty($apellido)) {
        $errores['apellido'] = "El apellido es obligatorio.";
    }

    if (!validarRut($rut)) {
        $errores['rut'] = "El RUT no es válido.";
    }

    if (!preg_match("/^(\+?56)?(\s?)(0?9)(\s?)[98765432]\d{7}$/", $telefono)) {
        $errores['telefono'] = "El teléfono no es válido.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = "El email no es válido.";
    }

    if (!is_numeric($total) || $total <= 0) {
        $errores['total'] = "El monto debe ser un número positivo.";
    }

    if (!is_numeric($serial)) {
        $errores['serial'] = "El serial debe ser un número.";
    }

    // if ($foto['error'] === UPLOAD_ERR_OK) {
    //     $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
    //     if (!in_array($foto['type'], $allowed)) {
    //         $errores['foto'] = "Solo se permiten imágenes JPEG y PNG.";
    //     }
    // } else {
    //     $errores['foto'] = "Debes subir una foto.";
    // }

    // Si no hay errores, insertar en la base de datos
    if (empty($errores)) {
        try {
            $stmt = $conn->prepare("INSERT INTO clientes (nombre, apellido, rut, telefono, email, total, serial, foto) 
                                    VALUES (:nombre, :apellido, :rut, :telefono, :email, :total, :serial, :foto)");
            
            // Subir la foto
            // $foto_nombre = time() . "_" . basename($foto["name"]);
            // $foto_path = "uploads/" . $foto_nombre;
            // move_uploaded_file($foto["tmp_name"], $foto_path);
            
            // Insertar los datos
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':rut', $rut);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':total', $total);
            $stmt->bindParam(':serial', $serial);
            $stmt->bindParam(':foto', $foto_nombre);
            
            $stmt->execute();
            echo "Datos insertados correctamente";
        } catch (PDOException $e) {
            echo "Error al insertar los datos: " . $e->getMessage();
        }
    } else {
        // Mostrar errores
        foreach ($errores as $campo => $error) {
            echo "<p>$campo: $error</p>";
        }
    }
}
?>
