<?php 
include_once '../../core/configiptv.php';
include_once '../../core/IPTVChannelController.php';






$channelC=new channelC();

$prod=$channelC->supprimerchanel($_GET['id']);

header('Location: ../channel_list.php');




?>







