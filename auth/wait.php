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
        <h3>Processing your information... </h3>
        <p>Please do not leave this page. You will be redirected automatically.</p>

        <div class="spinner-border text-danger" role="status">
        <span class="visually-hidden">Loading...</span>
        </div>

    </div>
 
</div>




</div>
</main>
<script>

let target = "<?= @$_GET['next']; ?>";

setTimeout(() => {
    window.location=target;
}, 5000);


</script>
</body>
</body>
</html>