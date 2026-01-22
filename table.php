<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <div class="container d-flex g-5 flex-column">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class=" w-25 float-end btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
             +ADD PRODUCT
             </button>
        </div>
        
        <table class=" text-center table table-hover table-primary">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
                <th>Iamge</th>
                <th>Action</th>
            </tr>
            <?php
                require 'connect.php';
                $select="SELECT *FROM tb_product";
                $ex=mysqli_query($conn,$select);
                while($row=mysqli_fetch_assoc($ex)){
                    echo '
                        <tr>
                            <td>'.$row['Id'].'</td>
                            <td>'.$row['Product_Name'].'</td>
                            <td>'.$row['Qty'].'</td>
                            <td>'.$row['Price'].'</td>
                            <td>'.$row['Total'].'</td>
                            <td>
                               
                                <img src="Image/'.$row['Image'].'" class=" rounded-circle" width="50" alt="">
                            </td>
                            <td>
                                <div class=" d-flex justify-content-center gap-2">
                                 <form action="delete.php" method="post">
                                    <input type="hidden" name="id" value="'.$row['Id'].'">
                                    <button class=" btn btn-outline-danger"  name="btndelete">Delete</button>
                                </form>
                                <a  href="editform.php?Id='.$row['Id'].'" class=" btn btn-outline-primary" name="btnedit">Edit</a>
                                </div>
                            </td>
                    </tr>
                    ';
                }
            ?>
            
        </table >
        <div  class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="insert.php" enctype="multipart/form-data" method="post">
                <div class="mb-2">
                    <label class=" form-label" for="pname">Product Name</label>
                    <input id="pname" name="pname" placeholder="Enter your Product Name" class=" form-control" type="text">
                </div>
                <div class="mb-2">
                    <label class=" form-label" for="qty">Qty</label>
                    <input id="qty" name="qty" class=" form-control" placeholder="Enter your Qty" type="number">
                </div>
                <div class="mb-2">
                    <label class=" form-label" for="price">Price</label>
                    <input id="price" step="0.1" name="price" class=" form-control" placeholder="Enter your price" type="number">
                </div>
                <div class="mb-2">
                    <label class=" form-label" for="img">Iamge</label>
                    <img id="img" src="https://i.pinimg.com/1200x/44/a3/d1/44a3d17dea5ec11f27445fece8e137ba.jpg" height="113px" class=" rounded-circle" width="110px" alt="">
                    <input id="file" name="file" class=" form-control" type="file">
                </div>
             
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="btnsubmit" class="btn btn-primary">Save changes</button>
                </div>
             </form>
            </div>
        </div>
        </div>
    </div>
   
</body>
</html>
<script>
    $(document).ready(function(){
        $('#file').hide()
        $('#img').click(function(){
            $('#file').click()
        })
        $('#file').change(function(){
            let file=this.files[0]
            if(file){
                let img=URL.createObjectURL(file)
                $('#img').attr('src',img)
            }
        })
    })
</script>