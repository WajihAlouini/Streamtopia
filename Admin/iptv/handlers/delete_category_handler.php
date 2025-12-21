<?php 
include_once '../../core/configiptv.php';
include_once '../../core/CategoryController.php';






$categoryC=new categoryC();

$prod=$categoryC->supprimercategory($_GET['id']);

header('Location: ../category_list.php');




?>







