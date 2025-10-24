<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--Change meta name-->
    <link rel="stylesheet" href="jokes.css"> <!--This is format css-->
    <title><?=$title?></title> <!--Just title-->
</head>
<body>
    <header><h1>Internet Joke Database</h1></header> <!--Change homepage title-->
    <nav>
        <ul>
            <li><a href ="index.php">Home</a></li> <!--file name is ok maybe-->
            <li><a href ="jokes.php">Jokes List</a></li><!--Change file name-->
            <li><a href ="addjoke.php">Add new joke</a></li><!--Change file name-->
        </ul>
    </nav>
    <main>
        <?=$output?> 
    </main>
    <footer>&copy; IJDB 2023</footer> <!--Change footer?-->
</body>
</html>