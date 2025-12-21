<?PHP
include '../../core/WriterController.php";
$writerC=new writerC();

if (isset($_POST["id"])){
    $writerC->deleteWriter($_POST["id"]);
    header('Location: ../actor_list.php');
}

?>





