<?php include("./header.html"); ?>
<?php include("sesion.php"); ?>

<?php
include("config.php");
?>

<h1>Update User's Last Name</h1>

<form action="idupdate.php" method="post">

    <label>User ID to modify:</label>
    <br>
    <input type="number" name="id" required>
    <br>

    <label>Lastname:</label>
    <br>
    <input type="text" name="lastname" required>
    <br>

    <p><input type="submit" value="Enviar"></p>

</form>

<?php include("./footer.html"); ?>