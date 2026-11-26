<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title>Mietanteku</title>
    </head>
    <body>
        <?php
        error_reporting(0); 
        session_start(); 
        if (!isset($_SESSION['username'])) { ?>
            <script>window.location='login.php'</script>
            <?php
            }else{?>
            <script>window.location='home.php'</script>
            <?php
        } 
        ?>
    </body>
</html>
