<?php 
include_once '../../../../entities/category.php';
include_once '../../core/configiptv.php';
include_once '../../core/CategoryController.php';
if(!isset($_POST['id'])||!isset($_POST['nom']))
{
	echo "erreur de ";
}




$categoryC=new categoryC();
$ser=new category($_POST['id'],$_POST['nom']);
$prod=$categoryC->Ajoutercategory($ser);

header('Location: ../category_list.php');




?>







