<?PHP
include '../../core/BooksController.php";
$BooksC = new BooksC();

if (isset($_POST["id"])){
    $BooksC->deletebook($_POST["id"]);
    header('Location: ../book_list.php');
}

?>





