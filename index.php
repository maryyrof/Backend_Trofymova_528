<?php

$items=[];

if(isset($_GET['search'])){

    $search=$_GET['search'];

    $apiKey="36718ce14a2823ab0d431d39534b3f4cc76300bb";

    $data=json_encode([

        "q"=>$search

    ]);

    $ch=curl_init("https://google.serper.dev/search");

    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

    curl_setopt($ch,CURLOPT_POST,true);

    curl_setopt($ch,CURLOPT_HTTPHEADER,[

        "X-API-KEY: $apiKey",

        "Content-Type: application/json"

    ]);

    curl_setopt($ch,CURLOPT_POSTFIELDS,$data);

    $response=curl_exec($ch);

    curl_close($ch);

    $result=json_decode($response,true);

    if(isset($result['organic'])){

        $items=$result['organic'];

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Practice 2</title>

</head>

<body>

<h2>My Browser</h2>

<form method="GET">

    <label>Search:</label>

    <input type="text" name="search">

    <input type="submit">

</form>

<?php

foreach($items as $item){

    echo "<h3>".$item['title']."</h3>";

    echo "<a href='".$item['link']."'>".$item['link']."</a>";

    echo "<p>".$item['snippet']."</p>";

    echo "<hr>";

}

?>

</body>

</html>