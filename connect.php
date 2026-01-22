<?php
    try {
        $conn=mysqli_connect('localhost','root','','db_person');
    } catch (Exception $th) {
        echo $th->getMessage();
    }
?>