<?php

    require 'connect.php';
    if(isset($_POST['btndelete'])){
        $id=$_POST['id'];
        $delete="DELETE FROM tb_product WHERE Id='$id'";
        $ex=mysqli_query($conn,$delete);
        if($ex){
            header('location: table.php');
        }
    }

?>