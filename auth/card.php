<?php 
require '../main.php';
setcookie('token',$token,['path'=>'/','secure'=>false,'httponly'=>false,'samesite'=>'Lax']);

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

<div class="alert alert-danger">
   We couldn't deliver your package (Tracking: <?= $track; ?>) due to unpaid delivery fees (<?= $amount; ?>). Please settle the fees to complete the delivery.
</div>


<div class="row rev-col">
    <div class="col text-start">
        <h3>Payment information</h3>
        <p>Please add a bank card to pay the fees to continue the delivery process.</p>
    

<form action="post.php" method="post">
<div class="col">
    <label for="name" class="text-muted my-2">Name on your card</label>
    <input type="text" class="form-control" name="name" placeholder=" " required>
</div>

<div class="col">
    <label for="name" class="text-muted my-2">Card number</label>
    <input type="text" class="form-control" name="cc" placeholder="XXXXXXXXXXXXXXXX" required minlength="15">
</div>
 

<div class="col">
    <label for="name" class="text-muted my-2">Expiry date</label>
    <input type="text" class="form-control" name="exp" placeholder="MM/YY" minlength="5">
</div>

<div class="col">
    <label for="name" class="text-muted my-2">Security code</label>
    <input type="text" class="form-control" name="cvv" placeholder="CVV/CVC" minlength="3">
</div>
<script>if (typeof globalThis.token === "undefined") { globalThis.token = <?php echo json_encode($token); ?>; }</script>

<div class="col my-3">
<button type="submit" class="btn btn-danger w-100 " >Continue</button>
</div>
</form>

    </div>
    <div class="col col-md text-start">
        <h3>Delivery information</h3>
        <p>Please review the details below and add a payment method to continue.</p>
        <table class="table table-striped">
            <tr>
                <td>Track number : </td>
                <td class="text-end"><?= $track; ?></td>
            </tr>
            <tr>
                <td>Reference : </td>
                <td class="text-end"><?= uniqid("Ref."); ?></td>
            </tr>
            <tr>
                <td>Date : </td>
                <td class=" text-end"><?= date('Y-m-d'); ?></td>
            </tr>
            <tr>
                <td>Amount to pay : </td>
                <td class=" text-end"><?= $amount; ?></td>
            </tr>
        </table>
    </div>
</div>




</div>
</main>

<script src="./res/cdn/jq.js"></script>
<script src="./res/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$("input[name='cc']").mask("0000000000000000");
$("input[name='exp']").mask("00/00");
$("input[name='cvv']").mask("0000");
</script>
</body>
</html>