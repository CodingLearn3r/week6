<?php
try{
    include'includes/DatabaseConnection.php'; //connect to the DB FILE

    $sql = 'DELETE FROM joke WHERE id = :id';   //Change table name and column name - 
                                                //For deleting joke
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id',$_POST['id']); //Change column name
    $stmt->execute();

    header('location: jokes.php');  //Change file name
                                    //return to file jokes.php
}catch(PDOException $e){
    $title = 'An error has occurred'; 
    $output='Unable to connect to delete joke: '.$e->getMessage(); //Change the text 'joke'
}
include 'templates/layout.html.php'; //Could change file name or not