<?php 
include_once '../../core/configiptv.php';
include_once '../../core/IPTVChannelController.php';

include_once '../../../../entities/iptv_channel.php';
if(!isset($_POST['id'])||!isset($_POST['nom'])||!isset($_POST['url'])||!isset($_POST['frame']))
{
	echo "erreur de ";
}




$chan=new channel($_POST['id'],$_POST['nom'],$_POST['url'],$_POST['frame'],"","",0);

$categoryC=new channelC();

$prod=$categoryC->Modifierchannel($chan);

header('Location: ../channel_list.php');




?>







