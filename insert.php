<?php 
    require 'connect.php';
    if(isset($_POST['btnsubmit'])){
        if(!is_dir('Image')){
            mkdir('Image',0777,true);
        }
        $p_name=$_POST['pname'];
        $qty=$_POST['qty'];
        $price=$_POST['price'];
        $total=$qty*$price;
        $file=$_FILES['file']['name'];
        $tmp_name=$_FILES['file']['tmp_name'];
        $path='Image/'.$file;
        move_uploaded_file($tmp_name,$path);
        $insert="INSERT INTO tb_product (Product_Name ,Qty,Price,Total,Image) 
        VALUES ('$p_name','$qty','$price','$total','$file')";
        $ex=mysqli_query($conn,$insert);
        if($ex){
            header('location: table.php');
        }
    }
    


?>