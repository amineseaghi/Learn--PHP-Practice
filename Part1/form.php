<form action="form.php" method="POST">
    Name : <input type="text" name="fname" placeholder="enter your name">
    <br>
    Last : <input type="text" name="lname" placeholder="enter your last">
    <br>
    <input type="submit">
</form>


<?php 

echo $_POST["fname"];
echo $_POST["lname"];



// Post = kandiroha f chi haja bhal password o card bank hit matbanch url.
// get = kandiroha bach ta3tini ma3loumat f url .
?>

