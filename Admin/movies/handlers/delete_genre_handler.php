<?PHP
include '../../core/GenreController.php";
$genreC = new genreC();

if (isset($_POST["id"])){
    $genreC->deletegenre($_POST["id"]);
    header('Location: ../genre_list.php');
}

?>





