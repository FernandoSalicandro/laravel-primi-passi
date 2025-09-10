<?php 
$navLinks = [
    'home',
    'secondpage',
    'thirdpage'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('app.css')}}">
    <title>Document</title>
</head>
<body>
    <header class="header">
        <ul>
            <?php foreach($navLinks as $curr_link) : ?>
                <li><a href="{{route($curr_link)}}">Vai a {{$curr_link}}</a></li>
            <?php endforeach; ?>
        </ul>
    </header>
    <div class="main">
        <h1>Benvenuto nella Homepage</h1>
    </div>

</body>
</html>