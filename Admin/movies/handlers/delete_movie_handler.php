<?PHP
include '../../core/MovieController.php";
$MovieC = new MovieC();

if (isset($_POST["id"])){
    $MovieC->deletemovie($_POST["id"]);
    header('Location: ../movie_list.php');
}

?>





