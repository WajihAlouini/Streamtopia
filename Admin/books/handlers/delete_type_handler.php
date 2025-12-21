<?PHP
include '../../core/TypeController.php";
$typeC=new typeC();

if (isset($_POST["id"])){
    $typeC->deletetype($_POST["id"]);
    header('Location: ../type_list.php');
}

?>





