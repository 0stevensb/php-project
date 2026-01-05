<html>
<head>
<title>Shoutbox</title>
<body>
<form method="post" action="send.php">
 <textarea  name="shout" ></textarea>
<input type="submit" value="Send Data">
</form>
<?php
require_once("connection.php");
$result=mysqli_query($link, "SELECT * FROM shouts ORDER BY shout_date DESC")
	or die(msqli_error($link));
while ($data = mysqli_fetch_assoc($result)){
	print $data['shout_text'];
	print"<br>";
}
?>
</body>
</html>