<?php
session_start();
include '../dbo/database_connection.php';

$email_id=$_POST["login_email"];
$login_pass=$_POST["login_pass"];





$sql="select * from individual where email_id='$email_id' and login_password='$login_pass'";
    $result = $conn->query($sql);

if ($result->num_rows > 0) {

$_SESSION["emailId"]=$email_id;

       echo "<script>
       
       window.location.href ='https://workfrater.000webhostapp.com/homemob.php';
       
       
       </script>";


} else {
    
    $sql="select * from Organisation where email_id='$email_id' and login_password='$login_pass'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {

$_SESSION["emailId"]=$email_id;

       echo "<script>
       
       window.location.href ='https://workfrater.000webhostapp.com/homemob.php';
       
       
       </script>";


}else
{
    
    
      $sql="select * from Education where email_id='$email_id' and login_password='$login_pass'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {

$_SESSION["emailId"]=$email_id;

       echo "<script>
       
       window.location.href ='https://workfrater.000webhostapp.com/homemob.php';
       
       
       </script>";
    }else
    {
    
    
    
    
    
           echo "<script>alert('Invalid User Id Password');
       
       window.location.href =' https://workfrater.000webhostapp.com/indexmob.php';
       
       
       </script>";
    }
}
    

   
 


      


   
   
   

}


$conn->close();


?>