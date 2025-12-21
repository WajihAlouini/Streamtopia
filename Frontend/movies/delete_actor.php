<?PHP
include "../core/ActorController.php"; // Adjusted path
$actorC = new actorC();

if (isset($_POST["id"])){
    $actorC->deleteActor($_POST["id"]);
    header('Location: index.php'); // Updated redirect
}

?>
