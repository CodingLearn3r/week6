<?php
if(isset($_POST['joketext'])){ //Change column name FROM FORM
        include 'includes/DatabaseConnection.php'; //Connect to DB FILE
        $sql ='INSERT INTO joke SET #Change table name
        joketext =:joketext, #Change column name and placeholder s name
        jokedate = CURDATE(), #Change column name
        authorid = 1,
        image = :jokeimage'; #Change column and placeholder s name

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']); #Change placeholder and Form variable s name
        $stmt->bindValue(':jokeimage', $_POST['jokeimage']);#Change placeholder and Form variable s name
        $stmt->bindValue(':authorid', $_POST['']);
        $stmt -> execute();

        header('location:jokes.php'); #Change file name
        $title = 'An error has occurred';
        $output= 'Database error: '.$e -> getMessage();
}else {
    $title = 'Add a new joke'; #Change text
    ob_start();
    include 'templates/addjoke.html.php'; #Change file name
    $output=ob_get_clean();
}
include 'templates/layout.html.php'; #This connects to a layout template file
?>