<?php
    require 'connect.php';
    if(isset($_POST['btnupdate'])){
        $id=$_POST['id'];
        $p_name=$_POST['pname'];
        $qty=$_POST['qty'];
        $price=$_POST['price'];
        $total=$qty*$price;
        $file=$_FILES['file']['name'];
        $tmp_name=$_FILES['file']['tmp_name'];
        $path='Image/'.$file;
        move_uploaded_file($tmp_name,$path);
        $update="UPDATE  tb_product SET `Product_Name`='$p_name',`Qty`='$qty',`Price`='$price',`Total`='$total',`Image`='$file' where Id='$id'";
        $ex=mysqli_query($conn,$update);
        if($ex){
            header('location: table.php');
        }
    }
    
?>