<?php 
require_once '../config.php';
require_once 'session_handle.php';
checkSession();

header('Content-Type: application/json');

try {
$sql = $conn->prepare("SELECT DISTINCT Ap_Paterno AS AP FROM clientes") ;


$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC) ;

echo json_encode($result) ;
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error al obtener los apeliidos: ' . $e->getMessage()]);
}
try {
$sql = $conn->prepare("SELECT DISTINCT Ap_Materno FROM clientes") ;


$sql->execute();
$result2 = $sql->fetchAll(PDO::FETCH_ASSOC) ;
echo json_encode( $result);
echo json_encode($result2) ;
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error al obtener los apeliidos: ' . $e->getMessage()]);
}
 $combinados = array_merge($result,$result2);
 $listApellidos= array_unique($combinados);
 $listApellidos= array_values($listApellidos);
 echo json_encode($listApellidos) ;
?>