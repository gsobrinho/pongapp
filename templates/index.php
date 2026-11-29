<!DOCTYPE html>
<html>

<head>
    <title>P</title>
</head>

<body>
    <myPageContent>
    <?php
    use OCP\Util;
    $appId = OCA\PongApp\AppInfo\Application::APP_ID;
    Util::addScript($appId,  'main');
    Util::addStyle($appId, 'main');
    ?>
  
    <h1 id="title"> My Pong</h1>
    <canvas id="board"></canvas>

        
    </myPageContent>
</body>

</html>