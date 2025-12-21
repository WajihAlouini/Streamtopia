<?PHP
include '../../core/ActorController.php";
$actorC = new actorC();

if (isset($_POST["id"])){
    $actorC->deleteActor($_POST["id"]);
    header('Location: ../actor_list.php');
}

?>





