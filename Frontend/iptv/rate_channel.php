<?php 
include_once '../config/iptv_config.php'; // Adjusted config path
include_once '../core/IPTVChannelController.php'; // Adjusted core path


if(!isset($_POST['id'])||!isset($_POST['rating']))
{
	echo "Error: Missing ID or Rating";
    exit;
}

try {
    $channelC = new channelC();
    $prod = $channelC->ModifierRaiting($_POST['id'], $_POST['rating']);
    
    // Redirect back to the referring page if possible, otherwise channels.php
    if (isset($_SERVER['HTTP_REFERER'])) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        header('Location: channels.php?id=9'); // Fallback to a default category or index
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

