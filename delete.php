<?php include("./header.html"); ?>
<?php include("sesion.php"); ?>

<?php
include("config.php");
?>

<h1>Delete User</h1>

<form action="borrarID.php" method="post">

    <label>Enter the ID of the user to delete:</label>
    <br>
    <input type="number" name="id" required>
    
    <br>

    <p><input type="submit" value="Send"></p>

</form>

<?php include("./footer.html"); ?>