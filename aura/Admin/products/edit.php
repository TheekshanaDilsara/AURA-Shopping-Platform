<?php
    //to include admin navbar code
    include("../adminsession.php");
    include ("../../config/db.php");
    
    
    $id= $_GET['editid'];

    $sql= "select * from products where product_id= $id";
    $result=mysqli_query($con, $sql);

    $row= mysqli_fetch_assoc($result);

    $pname= $row['product_name'];
    $pcat= $row['category'];
    $pprice= $row['price'];
    $pimg= $row['image'];
    
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $category=$_POST['category'];
        $price=$_POST['price'];   
        $image=$_POST['image'];
        

        $sql="update products set product_id=$id, product_name='$name', category='$category',price= $price, image='$image' where product_id=$id";

        $result=mysqli_query($con, $sql);
        

        if ($result) {
            header("Location: ../dashboard.php");

        }else
        {
            die(mysqli_error($con));
        }

        
        
    }

    
    
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users</title>

<!--Bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" >

  </head>
  <body>

  <div class="container my-5 ">

        <!--bootstrap form template-->
        <form  method="post">

            <div class="form-group">
                <label >Enter Product Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $pname ?>" placeholder="Enter name"> 
            </div>

            <div class="form-group">
                <label >Enter Product Price</label>
                <input type="number" name="price" class="form-control" value="<?php echo $pprice ?>" placeholder="Enter price"> 
            </div>

            <div class="form-group">
                <label >Enter Product Category</label>
                <input type="text" name="category" class="form-control" value="<?php echo $pcat ?>" placeholder="Enter category"> 
            </div>

            <div class="form-group">
                <label >Enter Image Path</label>
                <input type="text" name="image" class="form-control" value="<?php echo $pimg ?>" placeholder="img/..."> 
            </div>

            
            
            <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
        </form>

    

  </div>




    
    
  </body>
</html>
