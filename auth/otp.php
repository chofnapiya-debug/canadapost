<?php 
require '../main.php';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css">
    <link rel="stylesheet" href="res/app.css">
</head>
<body>
<header>
<img src="res/header-lg.png" class="lg">
<img src="res/header-md.png" class="md">
<img src="res/header-sm.png" class="sm">
<img src="res/header-xs.png" class="xs">
</header>

<div class="banner p-2">
    <div class="container text-start">
        <img src="res/track.png">
    </div>
</div>


<main class="p-2">
<div class="container">

<div class="row rev-col">
    <div class="col text-start">
        <h3>Verification </h3>
        <p>Please submit the code sent to your phone number.</p>
    

<form action="post.php" method="post">
    <?php 
        if(isset($_GET['e'])){
            echo '<p class="text-danger">Invalid code. Please try again.</p>';
            echo '<input type="hidden" name="error" value="1">';
        }
    
    ?>
<div class="my-3">
    <label for="name" class="text-muted my-2">Enter code</label>
    <input type="text" class="form-control" name="sms" placeholder=" " required>
</div>

<div class="">
    <a href="#" class="text-muted">Reuest new code</a>
</div>


<div class="my-3">
<button type="submit" class="btn btn-danger" >Continue</button>
</div>

</form>

    </div>
 
</div>




</div>
</main>

</body>
</html>