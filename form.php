<?php include("./header.html"); ?>
<?php include("sesion.php"); ?>

<?php

include("config.php");

?>

<h1>What type of query do you want to perform?</h1>

   <form action="testform.php" method="post">

    <br>
    <input type="radio" name="valor" value="insert" /> <label>Insert data through a form</label><br>
    <input type="radio" name="valor" value="lastname" /> <label>Display the data of those whose lastname is a value passed through a form</label><br>
    <input type="radio" name="valor" value="order" /> <label>View all data sorted in ascending or descending order with a value passed through a form</label><br>
    <input type="radio" name="valor" value="delete" /> <label>Delete a user whose ID will be passed through the form</label><br>
    <input type="radio" name="valor" value="update" /> <label>Update the lastname of a user whose ID has been passed via form</label><br>


    <p><input type="submit" value="Enviar"></p>

    <a href='index.php'>Go back</a>";


<?php include("./footer.html"); ?>