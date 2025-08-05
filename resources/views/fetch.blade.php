<?php
session_start();
include 'dbo/database_connection.php';


$search_name=$_GET["term"];




$sql="select first_name from Organisation where frist_name='aa'";
    $result = $conn->query($sql);

if ($result->num_rows > 0) {


while($row = $result->fetch_assoc()) {
    
    $temp_array = array();
   $temp_array['value'] = $row['first_name'];

   $output[] = $temp_array;
    
    
    
  }


} 



    
    $temp_array = array();
   $temp_array['value'] = 'ddddd';

   $output[] = $temp_array;
 echo json_encode($output);

?>