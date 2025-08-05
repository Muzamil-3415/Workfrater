
<?php

include '../dbo/database_connection.php';
//fetch.php;
$found='no';
if(isset($_GET["term"]))
{



$sql="select * from Education where first_name LIKE '%".$_GET["term"]."%' or second_name LIKE '%".$_GET["term"]."%' 
 ORDER BY first_name ASC";
    $result = $conn->query($sql);



if ($result->num_rows > 0) {
    $found='yes';
  // output data of each row
  while($row = $result->fetch_assoc()) {
     $temp_array = array();
   $temp_array['value'] = $row['first_name'];
   
   
   
   
   
   
   
   $email_id=$row['email_id'];
  $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$email_id'";
$resultt = $conn->query($sqll);
 if ($resultt->num_rows > 0) {
     while($rowC = $resultt->fetch_assoc()) {
         $followersCountt= $rowC['F_Count'];
     }
 }

if($followersCountt>1000)
{
    $firstV=$followersCountt/1000;
 
   
        $secondV= round($firstV, 2);
        $followersCountt=$secondV.'k';
}
   
   
   
   
   
   
   
    $str=$row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
   $strr='<div class="row" style=" content: "";
  display: table;
  clear: both;">

  <div class="column" style="float: left;
  width: 20%;
  padding: 10px;
  height: 20px;"> <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;" />  </div>
  <div class="column" style="float: left;
  width: 80%;
  padding: 10px;
  height: 0px;">'. $str.'</div>
</div><br>';
   
   

   $temp_array['label'] = '<a href="follows/RedirectToPersonFollowerPage.php?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;" >'.$strr.'</div></a>';  ;
   
   $output[] = $temp_array;
    
  }
}

//..........................................................................................................................





$sql="select * from individual where first_name LIKE '%".$_GET["term"]."%' or second_name LIKE '%".$_GET["term"]."%' 
 ORDER BY first_name ASC";
    $result = $conn->query($sql);



if ($result->num_rows > 0) {
        $found='yes';
  // output data of each row
  while($row = $result->fetch_assoc()) {
     $temp_array = array();
  $temp_array['value'] = $row['first_name'];
   
   
   
      $email_id=$row['email_id'];
  $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$email_id'";
$resultt = $conn->query($sqll);
 if ($resultt->num_rows > 0) {
     while($rowC = $resultt->fetch_assoc()) {
         $followersCountt= $rowC['F_Count'];
     }
 }

if($followersCountt>1000)
{
    $firstV=$followersCountt/1000;
 
   
        $secondV= round($firstV, 2);
        $followersCountt=$secondV.'k';
}
  
   
   
   
   
   
   
   
   
   
   
   
   
   
   $str=$row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
   $strr='<div class="row" style=" content: "";
  display: table;
  clear: both;">
  <div class="column" style="float: left;
  width: 20%;
  padding: 10px;
  height: 20px;"> <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;" />  </div>
  <div class="column" style="float: left;
  width: 80%;
  padding: 10px;
  height: 0px;">'. $str.'</div>
</div><br>';
   
   
 
  $temp_array['label'] = '<a href="follows/RedirectToPersonFollowerPage.php?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;">'.$strr.'</div></a>';  ;
  $output[] = $temp_array;
    
  }
}

//...........................................................................................................



$sql="select * from Organisation where first_name LIKE '%".$_GET["term"]."%' or second_name LIKE '%".$_GET["term"]."%' 
 ORDER BY first_name ASC";
    $result = $conn->query($sql);



if ($result->num_rows > 0) {
        $found='yes';
  // output data of each row
  while($row = $result->fetch_assoc()) {
     $temp_array = array();
  $temp_array['value'] = $row['first_name'];
   
   
     $email_id=$row['email_id'];
  $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$email_id'";
$resultt = $conn->query($sqll);
 if ($resultt->num_rows > 0) {
     while($rowC = $resultt->fetch_assoc()) {
         $followersCountt= $rowC['F_Count'];
     }
 }

if($followersCountt>1000)
{
    $firstV=$followersCountt/1000;
 
   
        $secondV= round($firstV, 2);
        $followersCountt=$secondV.'k';
}
   
   
   
   $str=$row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
   $strr='<div class="row" style=" content: "";
  display: table;
  clear: both;">
  <div class="column" style="float: left;
  width: 20%;
  padding: 10px;
  height: 20px;"> <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;" />  </div>
  <div class="column" style="float: left;
  width: 80%;
  padding: 10px;
  height: 0px;">'. $str.'</div>
</div><br>';
   
 
   
  $temp_array['label'] = '<a href="follows/RedirectToPersonFollowerPage.php?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;">'.$strr.'</div></a>';  ;
  $output[] = $temp_array;
    
  }
}

if($found=='no')
{
  
  $output['label'] = 'No Record Found';  
}



// else
//  {
//   $output['value'] = '';
//   $output['label'] = 'No Record Found';
//  }





if($found=='yes')
{
 
     
   $output['label'] = '<a href="ViewAll.php" style="color:blue;"><div style="text-align: center;">More Result</div></a>'; 
}

















 echo json_encode($output);
}

?>


