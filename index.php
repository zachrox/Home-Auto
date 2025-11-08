<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" type="text/css" href="Style.css">
<meta charset="UTF-8">
    <head>
        <title>Home Auto</title>
    </Head>
    <body>
        <div id="nav">
            <ul>
                <li><a href="index.php?content=Home">Home</a></li>
                <li><a href="index.php?content=FrontRoom">Front Room</a></li>
                <li><a href="index.php?content=BackGarden">Back Garden</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
        <div id="content">
            <?php
                // Whitelist of allowed pages to prevent path traversal
                $allowed_pages = ['Home', 'FrontRoom', 'BackGarden'];

                $content = isset($_GET['content']) ? $_GET['content'] : 'Home';

                // Security: Only allow whitelisted pages
                if (!in_array($content, $allowed_pages, true)) {
                    $content = 'Home';
                }

                include 'content/' . $content . '.php';
            ?>
        </div>
    </body>
</html>
