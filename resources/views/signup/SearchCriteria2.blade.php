<?php
session_start();
$criteria=$_GET['criteria'];
$criteria = str_replace("'", '', $criteria);
$_SESSION["criteria"]=$criteria;
$emailId=$_GET['email_Id'];
$emailId = str_replace("'", '', $emailId);
echo '<script>
    window.location = "../UserProfile.php?email_ID_User='.$emailId.'";
</script>';


?>