<?php
try{
    include 'includes/DatabaseConnection.php'; 

    $sql ='SELECT joke.id, joketext, jokedate, `image`, `name`,email FROM joke
    INNER JOIN author ON authorid = author.id'; //Change column name
    $jokes = $pdo->query($sql);
    $title = 'Joke list'; //Change title

    ob_start();
    include 'templates/jokes.html.php'; //This leads to a joke template file
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output= 'Database error: '.$e->getMessage();
}
include 'templates/layout.html.php'; //This leads to a template layout file
?>