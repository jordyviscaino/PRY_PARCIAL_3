<?php
require_once 'db.php';
$request = json_decode(file_get_contents('php://input'), true);

$id = $request["id"];

// Primero, obtenemos el nombre del usuario para la notificación
$query_select = "SELECT nombre FROM usuarios WHERE id = :id";
$stmt_select = $pdo->prepare($query_select);
$stmt_select->bindParam(":id", $id);
$stmt_select->execute();
$usuario = $stmt_select->fetch(PDO::FETCH_ASSOC);
$nombreUsuario = $usuario ? $usuario['nombre'] : 'Desconocido';

// Ahora, procedemos a eliminar
$query_delete = "DELETE FROM usuarios WHERE id = :id";
$stmt_delete = $pdo->prepare($query_delete);
$stmt_delete->bindParam(":id", $id);

try {
    $stmt_delete->execute();
   
    if ($stmt_delete->rowCount() > 0) {
        $notificacion = [
            'texto' => 'Usuario "' . htmlspecialchars($nombreUsuario) . '" ha sido eliminado.',
            'tipo' => 'danger'
        ];
         echo json_encode([
            "success" => true, 
            "message" => "Usuario eliminado correctamente",
            "notificacion" => $notificacion
        ]);

    } else {
        echo json_encode(["error" => "Usuario no encontrado o no se pudo eliminar"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode (["error" => "Error en la base de datos: " . $e->getMessage()]);
}


?>