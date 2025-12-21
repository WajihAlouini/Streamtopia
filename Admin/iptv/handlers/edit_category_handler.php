<?php 
include_once '../../core/configiptv.php';
include_once '../../core/CategoryController.php';

include_once '../../../../entities/category.php';
if(!isset($_POST['id'])||!isset($_POST['nom']))
{
	echo "erreur de ";
}




$categoryC=new categoryC();

$prod=$categoryC->Modifiercategory($_POST['id'],$_POST['nom']);

header('Location: ../category_list.php');




?>







