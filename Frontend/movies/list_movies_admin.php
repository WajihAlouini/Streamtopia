<?php
                            include "../core/MovieController.php";
                            $movie1C=new movieC();
                            $listemovie=$movie1C->Affichermovies();
                        
                            ?>
                            <table border="1"  id="example1" class="table table-striped">
<tr>
<th> title</th>
<th> description </th>
<th> genre </th>
<th>  trailer </th>
<th> duration </th>
<th>img</th>
<th>Modifier</th>
</tr>

<?PHP
foreach($listemovie as $row)
{
    ?>
    <tr>
    <td><?PHP echo $row['title']; ?></td>
    <td><?PHP echo $row['description']; ?></td>
    <td><?PHP echo $row['genre']; ?></td>
    <td><?PHP echo $row['trailer']; ?></td>
    <td><?PHP echo $row['duration']; ?></td>
    <td><form method="POST" action="">
    <input type="submit" name="supprimer" value="supprimer">
    <input type="hidden" value="<?PHP echo $row['id']; ?>" name="id">
    </form>
    </td>
    <td><a href="#">
    Modifier</a></td>
    </tr>
    </tr>
    <?PHP
}
?>
</table>
