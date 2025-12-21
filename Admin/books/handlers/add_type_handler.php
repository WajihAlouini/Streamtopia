<?php

include '../../../../entities/type.php";
include '../../core/TypeController.php";

if (isset($_POST['nomt']) ) {
    $type = new type($_POST['nomt']);

    

    // Move the uploaded file to the target directory
   
        // File was successfully uploaded and saved
        $typeC = new typeC();
        $typeC->ajoutertype($type);
        // header('Location: ../movies_load_more.php');
        // There was an error uploading the file
        echo "Error uploading file.";
    
    header('Location: ../add_type.php');
} else {
    echo "Verify all fields are filled";

}

?>






