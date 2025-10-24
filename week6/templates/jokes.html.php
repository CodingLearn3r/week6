<?php foreach ($jokes as $joke): ?> <!--Change variable names-->
    <blockquote>
        <?=htmlspecialchars($joke['joketext'],ENT_QUOTES, 'UTF-8')?> <!--Change column name-->

        (by<a href="mailto:<?=htmlspecialchars($joke['email'],ENT_QUOTES, 'UTF-8');?>">
        <?=htmlspecialchars($joke['name'],ENT_QUOTES, 'UTF-8'); ?></a>)
        
        <a href="editjoke.php?id=<?=$joke['id']?>">  Edit</a>
        <br>
        <br>

        <?=htmlspecialchars($joke['jokedate'],ENT_QUOTES, 'UTF-8')?> <!--Change column name-->
        <img height ="100px" src = "Images/<?=htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8'); ?>" /> <!--Change column name, variable name, and directory?-->
        <form action="deletejoke.php" method="post"> <!--Change file name-->
            <input type="hidden" name ="id" value ="<?=$joke['id']?>"> <!--Change variable name and ['id']-->
            <input type ="submit" value ="Delete">
        </form>
    </blockquote> 
    <?php endforeach;?>