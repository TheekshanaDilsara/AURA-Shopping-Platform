<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['Uname'])) {
    header("Location: Lform.php");
    exit();
}

$currentuser = $_SESSION['Uname']; 
$sql = "SELECT * FROM customers WHERE user_name = '$currentuser'";
$nresult = mysqli_query($con, $sql);
$nrow = mysqli_fetch_assoc($nresult);
$customer_id = $nrow['customer_id'];

// If user clicks buy
if (isset($_POST['buy'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Fetch product price
    $query = "SELECT price FROM products WHERE product_id = $product_id";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $price = $row['price'];
    $total_price = $price * $quantity;

    // Store product details in session 
    $_SESSION['product_id'] = $product_id;
    $_SESSION['quantity'] = $quantity;
    $_SESSION['total_price'] = $total_price;
}

// If user clicks submit
if (isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $lname = mysqli_real_escape_string($con, $_POST['lname']);
    $address = mysqli_real_escape_string($con, $_POST['inputAddress']);
    $city = mysqli_real_escape_string($con, $_POST['inputCity']);
    $zip = mysqli_real_escape_string($con, $_POST['zip']);

    


    // Get product details from session
    if (isset($_SESSION['product_id']) && isset($_SESSION['quantity']) && isset($_SESSION['total_price'])) {
        $product_id = $_SESSION['product_id'];
        $quantity = $_SESSION['quantity'];
        $total_price = $_SESSION['total_price'];

        $osql = "INSERT INTO orders (customer_id, product_id, FirstName, LastName, `Address`, City, Zip, quantity, total) VALUES
                ('$customer_id', '$product_id','$fname','$lname','$address','$city','$zip', '$quantity', '$total_price')";

        $oresult=mysqli_query($con, $osql);

        if($oresult)
        {
            echo'<script>
         alert("Payment successful! Go back home!");
        window.location.href= "index.php";
            </script>';
        }

    
        
    } else {
        // Error message
        echo "Error: Product ID, quantity, or total price is not set.<br>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
<div class="main">

    <!--Bootstrap template-->

    <form class="row g-3 my-5 mx-5" method="post">

        <div class="col-md-6">
            <label for="firstname" class="form-label" autocomplete="off">First Name</label>
            <input type="text" class="form-control" name="fname">
        </div>

        <div class="col-md-6">
            <label for="lastname" class="form-label" autocomplete="off">Last Name</label>
            <input type="text" class="form-control" name="lname">
        </div>

        <div class="col-12">
            <label for="inputAddress" class="form-label" autocomplete="off">Address</label>
            <input type="text" class="form-control" name="inputAddress" placeholder="1234 Main St">
        </div>

        <div class="col-md-6">
            <label for="inputCity" class="form-label" autocomplete="off">City</label>
            <input type="text" class="form-control" name="inputCity">
        </div>

        <div class="col-md-4">
            <label for="inputState" class="form-label" autocomplete="off">Payment Type</label>
            <select id="inputState" class="form-select" name="payment">
                <option selected>Choose...</option>
                <option>Card</option>
                <option>Cash</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="cardnumber" class="form-label" autocomplete="off">Card Number</label>
            <input type="text" class="form-control" name="cardnumber">
        </div>

        <div class="col-md-6">
            <label for="expirydate" class="form-label" autocomplete="off">Expiry Date</label>
            <input type="text" class="form-control" name="date" placeholder="MM/YY" pattern="(0[1-9]|1[0-2])\/[0-9]{2}">
        </div>

        <div class="col-md-6">
            <label for="cvc" class="form-label" autocomplete="off">CVC</label>
            <input type="text" class="form-control" name="cvc">
        </div>

        <div class="col-md-2">
            <label for="zip" class="form-label" autocomplete="off">Zip</label>
            <input type="text" class="form-control" name="zip">
        </div>

        <div class="col-md-2">
            <label for="amount" class="form-label" autocomplete="off">Amount to Pay</label>
            <input type="text" class="form-control" name="amount" value="$<?php echo isset($_SESSION['total_price']) ? $_SESSION['total_price'] : '' ?>" readonly>
        </div>

        <!--Submit Button-->
        <div class="col-12">
            <button type="submit" name="submit" class="btn btn-success">Submit</button>
        </div>

        <!--Back to Home Button-->
        <div class="col-12">
            <a href="index.php"><button type="button" class="btn btn-danger">Go to Home</button></a>
        </div>

    </form>
</div>
</body>
</html>
