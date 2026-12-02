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
    <p class="game-explanation">
        <strong>How to play:</strong> Player 1 Use the key <strong>w</strong> to move the tile up, and the key <strong>s</strong> to move the tile down. Player 2 Use the key <strong>arrow up</strong> to move the tile up, and the key <strong>arrow down</strong> to move the tile down. Use the key <strong>Space</strong> to pause the game.
    </p>
        
    </myPageContent>
</body>

</html>