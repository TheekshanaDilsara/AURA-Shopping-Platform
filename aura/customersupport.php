<?php
  session_start();
  include("config/db.php");
  include('navbar.php');

  if(isset($_POST['submit']))
  {
      $issue= $_POST['issue'];
      $email= $_POST['email'];
      $msg= $_POST['message'];

      $sql= "insert into customer_support (Type, email, message) values('$issue','$email','$msg')";

      $result= mysqli_query($con, $sql);

      if($result)
      {
        echo'<script>
             alert("Your complaint/inquiry has been lodged! Return to home?")
             window.location.href= "index.php";
            </script>';
      }

      
  }
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="customersupport.css" />
    <script src="./javascript.js"></script>
  </head>
  <body>
   

    <div class="content">
      <div class="tech-support">
        <img src="./Img/pngegg.png" alt="Tech Support Icon" id="img" />
        <h2 id="cus">Customer Support</h2>

        <form id="form" method="post" >
          <label for="problem-type">Problem Type</label>
          <select id="inputState" class="form-select" name="issue">
                <option selected>Choose...</option>
                <option>Technical Issue</option>
                <option>General Inquiry</option>
            </select>

          <label for="email">Email</label>
          <input type="email" name="email" autocomplete="off" placeholder="Enter email"></input>

          <label for="message">Type your message</label>
          <input type="text" name="message" autocomplete="off"></input>
          <div class="form-actions">
            <button
              type="button"
              class="cancel"
              id="cancel"
              onclick="loadData('cancel')"
            >
              Cancel
            </button>
            <button
              type="button"
              class="clear"
              id="clear"
              onclick="loadData('clear')"
            >
              Clear All
            </button>
            
            <button type="submit" name="submit">Submit</button>
          </div>
        </form>

        <div class="cinfo">
          <p>Contact Tech Support: +94 1234567</p>
        </div>
      </div>
    </div>

    <?php
        require_once("footer.php");
    ?>



  </body>
</html>
