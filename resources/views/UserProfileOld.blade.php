<?php
session_start();
include 'dbo/database_connection.php';
$searchCtr='All';
$freeSearch='no';

if (isset($_SESSION['criteria'])) {
      $searchCtr=$_SESSION["criteria"];
       $_SESSION["criteria"]=NULL;
    }
 
if (isset($_SESSION['freesearch'])) {
      $freeSearch=$_SESSION["freesearch"];
      $_SESSION["freesearch"]='no';
    }

function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
$isMobile="false";
if(isMobile()){
$isMobile="true";
header("Location: homemob.php");




}
$email_id="";
if(isset($_SESSION['emailId']) && !empty($_SESSION['emailId'])) {
$email_id=$_SESSION["emailId"];
}



$postUserEmail=$_GET["email_ID_User"];






$profile_image='';

$firstName="";
$secondName="";

$cityName="";
$countryName="";

$statusDes="";

$acountType="";
 $sql ="select * from individual where email_id='$email_id'";
    
    
    $result = $conn->query($sql);

if ($result->num_rows > 0) {
    
     while($row = $result->fetch_assoc()) {
  $profile_image=$row["profile_picture"];
   $firstName=$row["first_name"];
   $secondName=$row["second_name"];
  $cityName=$row["city_name"];
    $countryName=$row["contry_name"];
  }
    
    
    $sql1="select * from working_experience where email_address='$email_id' and most_rec='T'";
    
    $result1 = $conn->query($sql1);
    if ($result1->num_rows > 0) {
    
     while($roww = $result1->fetch_assoc()) {
  $job_title=$roww["job_title"];
   $company_name=$roww["company"];

  }
    }
    
    $statusDes=$job_title.' , '.$company_name;
    $acountType="personal";
    
}else{
    
     $sql ="select * from Organisation where email_id='$email_id'";
         
    $result = $conn->query($sql);
     
if ($result->num_rows > 0) {
    
     while($row = $result->fetch_assoc()) {
  $profile_image=$row["profile_picture"];
   $firstName=$row["first_name"];
   $secondName=$row["second_name"];
  $cityName=$row["city_name"];
    $countryName=$row["country_name"];
        $civi_address=$row["civic_adress"];
    $org_structure=$row["org_structure"];
  }
      $statusDes=$civi_address.' , '.$org_structure;
        $acountType="org";
}else
{
    
    
    
         $sql ="select * from Education where email_id='$email_id'";
         
    $result = $conn->query($sql);
     
if ($result->num_rows > 0) {
    
     while($row = $result->fetch_assoc()) {
  $profile_image=$row["profile_picture"];
   $firstName=$row["first_name"];
   $secondName=$row["second_name"];
  $cityName=$row["city_name"];
    $countryName=$row["country_name"];
    $civi_address=$row["civic_adress"];
    $instituationLevel=$row["institutionlevel"];
    
  }
}
    
      $statusDes=$civi_address.' , '.$instituationLevel;
              $acountType="edu";
    
}
     
     
    
}

$profile_image='ProfileImages/Images/'.$profile_image;
$fullName=$firstName.' '.$secondName;
$cityCountryName=$cityName.', '.$countryName;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- links and scripts -->
<title>Workfrater</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

</head>
<body style="background-color:#f6f3f2;">


<nav class="navbar  navbar-inverse" >

  <div class="container-fluid">
      
              
 
      
    <div class="navbar-header">

      <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      
      
	   <div class="navbar-header" style="background-color:  orange;width:300px; height: 60px;
  width: 60px;
  background-color: orange;
  border-radius: 50%;
  display: inline-block;">
      <a class="navbar-brand" style="color: white;margin-left:7px;font-size: 18px;margin-top:7px;"  href="#"><b>W</b></a>
      
       
      
	  </div>
	 
	   
    </div>

  
  
    <div class="collapse navbar-collapse" id="myNavbar">
	  	 <form class="navbar-form navbar-left">
    <div class="col-md-6">
          <input type="text" id="search_data" placeholder="Enter Student name..." autocomplete="off" class="form-control input-lg"   style="visibility : hidden"/>
        </div>

    </form>
	   <?php
    if($isMobile=="false")
    {
    ?>
          <ul class="nav navbar-nav" style="margin-left:70px;" >
       <?php
    }else
    {
         ?>
      
             <ul class="nav navbar-nav" >
        <?php
    }
    ?>
	 
     
        

     
     <li ><div class="center"> <a  href="#" style="color:white;">  <img src="logos//1.png" alt="jacket" width="35" height="35" style="background-color:white;margin-top:5px;border-radius: 50%;"/><br>Network</a> </div>
</li>
      <li> <div class="center"><a  href="#" style="color:white;">  <img src="logos//2.png" alt="jacket" width="35" height="35" style="background-color:white;margin-top:5px;border-radius: 50%;"><br>Jobs</a></div></li>
      <li > <div class="center"><a href="#" style="color:white;">  <img src="logos//3.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Exams</a></div></li>
	   <li ><div class="center"> <a  href="#" style="color:white;">  <img src="logos//4.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Inbox</a></div></li>
	   <li> <div class="center"><a  href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" style="color:white;" >  <img src="logos//10.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Alert</a></div></li>
   

   
      </ul>

	    <ul class="nav navbar-nav navbar-right" style="width:200px;" >
	    
   <li> <div style="margin-left:0px;" >  <label style="color:white;margin-top:20px;margin-right:5px;"><?php echo $fullName; ?></label>   	</div></li>
 <?php
    if($isMobile=="false")
    {
    ?>
       <div class="dropdown" style="margin-left:100px;">
       <?php
    }else
    {
         ?>
      
               <div class="dropdown" style="margin-left:20px;">
        <?php
    }
    ?>
	 	
	
	
	
	

	 <?php
    if($isMobile=="false")
    {
    ?>
<script>
    
    function redirect()
    {
  window.location.href = "https://workfrater.000webhostapp.com/home.php";
    }
    
</script>
     <a href="#" onclick="redirect();"><img src="<?php echo $profile_image;?>" alt="jacket" width="50" height="50" data-bs-toggle="dropdown"  class="dropdown-toggle" style= "border-radius: 50%;"></a>
        
   

	       	


	
	

	
	
	

	




   


        

   


	


<div class="dropdown-menu" style="text-align:center;width:300px;height:550px;background-color:white;">
    <br>
   
    <br>
    <div class="row"> <div class="col-sm-4" style="text-align: center;"><img src="<?php echo $profile_image;?>" alt="jacket" width="80" height="80" style="margin-left:10px; border-radius: 50%;" ></div> <div class="col-sm-8" style="text-align: left;"><label><?php echo $fullName; ?></label> <br>
    <label><?php echo $statusDes; ?></label> <br>
     <label><?php echo $cityCountryName;?></label>
    
    </div> </div>
<div class="row"> 

        <hr style="height:2px; width:70%; border-width:0; color:black; background-color:black">
        
        </div>
        
  <div class="row" style="margin-right:120px;"> 
  <div class="col-sm-5" style="text-align: left;"><img src="logos//5.png" alt="jacket" width="45" height="45" style="margin-left:20px;" ></div> 
  <div class="col-sm-2" style="text-align: left;margin-right:40px;"><label style="margin-top:10px;">Account</label>
   

    </div> 
    </div> 

     
     
       <div class="row" style="margin-right:120px;"> 
       <br>
  <div class="col-sm-5" style="text-align: left;"><img src="logos//6.png" alt="jacket" width="45" height="45" style="margin-left:20px;" ></div> 
  <div class="col-sm-2" style="text-align: left;margin-right:40px;"><label style="margin-top:10px;">Setting</label>
   

    </div> 
    </div>
  
    
      <div class="row" style="margin-right:120px;"> 
        <br>
  <div class="col-sm-5" style="text-align: left;"><img src="logos//7.png" alt="jacket" width="45" height="45" style="margin-left:20px;" ></div> 
  <div class="col-sm-2" style="text-align: left;margin-right:40px;"><label style="margin-top:10px;">Privacy</label>
   

    </div> 
    </div>
        
        <br>
        
        <br>
        
        <br>
        
 <div class="row" style="margin-right:100px;"> 
        <br>
  <div class="col-sm-5" style="text-align: left;"><img src="logos//8.png" alt="jacket" width="45" height="45" style="margin-left:20px;" ></div> 
  <div class="col-sm-6" style="text-align: left;"><label style="margin-top:10px;">Log Out</label>
   

    </div> 
    </div>
 </div>

</div>

    </div>

  </div>

        <?php
    }else
    {
        
        ?>	    
        
        
        
        <img src="<?php echo $profile_image;?>"  alt="jacket" width="50" height="50" data-bs-toggle="dropdown"  class="dropdown-toggle" >

<div class="dropdown-menu" style="text-align:center;width:200px;height:450px;background-color:white;">
 <br>
    <div class="row"> <div class="col-sm-4" style="text-align: center;"><img src="logos//img.png" alt="jacket" width="40" height="40" style="margin-left:10px;" >
     <br><label><?php echo $fullName; ?></label> <br>
     <label><?php echo $statusDes; ?></label> <br>
     <label><?php echo $cityCountryName;?></label>
  </div>
<div class="row"> 

        <hr style="height:2px; width:70%; border-width:0; color:black; background-color:black">
       
            <img src="logos//5.png" alt="jacket" width="30" height="30" style="margin-left:20px;" ><br>
              <label style="margin-top:4px;margin-left:20px;">Account</label><br>
                 <img src="logos//6.png" alt="jacket" width="30" height="30" style="margin-left:20px;" ><br>
              <label style="margin-top:4px;margin-left:20px;">Setting</label><br>
           <img src="logos//7.png" alt="jacket" width="30" height="30" style="margin-left:20px;" ><br>
              <label style="margin-top:4px;margin-left:20px;">Privacy</label><br><br>
            <img src="logos//8.png" alt="jacket" width="30" height="30" style="margin-left:20px;" ><br>
              <label style="margin-top:4px;margin-left:20px;">Log Out</label>
        </div>
        
 

     
     

  

        
    
 </div>

</div>

 
        
        
        
        
        
        
        
        
        
        
        
        
        
        
       <?php  
        
    }
    ?>	     
	  


      </ul>

</nav>





















  <br>
    <br>

  
<div class="container">
  <input type="hidden" value="<?php echo $email_id?>" id="userEmail">
<div class="row">
  <div class="col-sm-3">
      <div class="loginPanel" style="text-align:center;height:500px">
          <br>
          <label style="font-size:18px;">Results</label>
          <br>
              <br>
                  <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"> <a href="signup/SearchCriteria2.php?criteria='All'&email_Id='<?php echo $postUserEmail;?>'">All</a></label></div>
           </div>
          
          
                        <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"><a href="signup/SearchCriteria2.php?criteria='Ind'&email_Id='<?php echo $postUserEmail;?>'">Individulas</a></label></div>
           </div>
          
          
          
                           <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"><a href="signup/SearchCriteria2.php?criteria='Org'&email_Id='<?php echo $postUserEmail;?>'">Organisation</a></label></div>
           </div>
          
          
              
            <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"><label style="font-size:16px;color:blue;margin-top:20px;"><a href="signup/SearchCriteria2.php?criteria='Edu'&email_Id='<?php echo $postUserEmail;?>'">Education</a></label></div>
           </div>

         
  

       
          
          
          
          <br>
          
          
          
          
          
          
          
          
          
      </div>
      
      
      
  </div>
  <div class="col-sm-9">
      
            <div class="loginPanel" style="text-align:center;height:500px;">
                <br>
                <br>
                <div class="row">
                         <div class="col-sm-3">
        
                      </div> 
                   <div class="col-sm-3">
                       <form action="signup/FreeSearchCriteriaUserProfile.php" method="post">
                       <input type="text" style="width:150%;border-radius:5px;
      -moz-border-radius:10px;
      -webkit-border-radius:5px;height:40px;visibility:visible;" placeholder="Search" name="freesearch" id="freesearch">
                     </div>
      
                     <div class="col-sm-3">
                         <input type="submit" value="Search" style="height:40px;visibility:visible;">
                      </div>     
                      </form>
                        <div class="col-sm-3">
                            
                            <?php
              
                            
                       $sqlUserProfile="select * from Education where email_id='$postUserEmail'";
                       $resultProfile = $conn->query($sqlUserProfile);
                       if ($resultProfile->num_rows > 0) {
                       while($rowProfile = $resultProfile->fetch_assoc()) 
                         {
        
                             $imgUrl=$rowProfile["profile_picture"];
                               $fullName=$rowProfile["first_name"].' '.$rowProfile["second_name"];
                         }
                         }else {
                             
                             
                      $sqlUserProfile="select * from individual where email_id='$postUserEmail'";
                       $resultProfile = $conn->query($sqlUserProfile);
                       if ($resultProfile->num_rows > 0) {
                       while($rowProfile = $resultProfile->fetch_assoc()) 
                         {
        
                             $imgUrl=$rowProfile["profile_picture"];
                               $fullName=$rowProfile["first_name"].' '.$rowProfile["second_name"];
                         }
                         } else
                         {
                        $sqlUserProfile="select * from Organisation where email_id='$postUserEmail'";
                       $resultProfile = $conn->query($sqlUserProfile);
                       if ($resultProfile->num_rows > 0) {
                       while($rowProfile = $resultProfile->fetch_assoc()) 
                         {
        
                             $imgUrl=$rowProfile["profile_picture"];
                               $fullName=$rowProfile["first_name"].' '.$rowProfile["second_name"];
                         }
                         } 
  
                         }

                         }
                            
                            
                            
                            
                            ?>
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                   <label>User Profile</label><br>
                  	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;"><br>
                   <label style="margin-top:10px;"><?php echo $fullName;?></label>
                  
                      </div> 
             </div>   
             
                
                
                <div style=" margin:4px, 4px;
                padding:4px;
        
                width: 100%;
                height: 70%;
                overflow-x: hidden;
                overflow-y: auto;
                text-align:justify;">
                    <br>
                    <br>
        
                    <?php
                    $fullName="";
                    $imgUrl="";
                    $location="";
                    $emailID="";
                    if($searchCtr=='All' || $searchCtr=='Edu')
                    {
                       // if($freeSearch=='no'){
                    $sql ="select * from Followers where  email_id='$postUserEmail'";
                     //   }
                        // else{
                        //       $sql ="select * from Education where first_name LIKE '$freeSearch%' OR second_name LIKE '$freeSearch%' ";
                        // }
                    
                     $result = $conn->query($sql);

if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
    $followerEmailId=$row["follower_email_id"];
  
  
  $sqlMainTable="select * from Education where email_id='$followerEmailId'";
  $resultMainTable = $conn->query($sqlMainTable);
  if ($resultMainTable->num_rows > 0) {
     while($row2 = $resultMainTable->fetch_assoc()) 
     {
        
            $imgUrl=$row2["profile_picture"];
            $cityName=$row2["city_name"];
            $countryName=$row2["country_name"];
        $fullName=$row2["first_name"].' '.$row2["second_name"];

  
  
  
  
  
  $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$followerEmailId'";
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
  
  
  
  
  
  
  
  
  
  
  
 
  if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt;?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
            <a href="UserProfile.php?email_ID_User=<?php echo $followerEmailId?>" style="color: black;"><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Edu (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
                   
                   
                    }
}
     }
      
  }
}
                    }
                    ?>
                   
                   
                   
                   
                   
                   
                   
                   
                   
                       
                    <?php
                    $fullName="";
                    $imgUrl="";
                  $emailID="";
                        $location="";
                    
                
                       // if($freeSearch=='no'){
      
                 //       }
                        // else{
                        //       $sql ="select * from individual where first_name LIKE '$freeSearch%' OR second_name LIKE '$freeSearch%' ";
                        // }
                    
                    
                    
                    
                    
                    
                     if($searchCtr=='All' || $searchCtr=='Ind')
                    {
                        
                        
                        
                        
                                        $sql ="select * from Followers where email_id='$postUserEmail'";
                        
                     $result = $conn->query($sql);

if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          
          
 $followerEmailId=$row["follower_email_id"];
  
  
  $sqlMainTable="select * from individual where email_id='$followerEmailId'";
  $resultMainTable = $conn->query($sqlMainTable);
  if ($resultMainTable->num_rows > 0) {
     while($row2 = $resultMainTable->fetch_assoc()) 
     {
          
            $imgUrl=$row2["profile_picture"];
            $cityName=$row2["city_name"];
            $countryName=$row2["country_name"];
                    $fullName=$row2["first_name"].' '.$row2["second_name"];
 
          
          
          $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$followerEmailId'";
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

   if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt;?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
                           <a href="UserProfile.php?email_ID_User=<?php echo $followerEmailId?>" style="color: black;"><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Ind (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
      }
     }
      
  }
      }
                    }
                    }
                    ?> 
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                                   
                    <?php
                    $fullName="";
                    $imgUrl="";
                       $location="";
                       $emailID="";
                          if($searchCtr=='All' || $searchCtr=='Org')
                    {
                   
                    
                    
                    
                    //    if($freeSearch=='no'){
                    $sql ="select * from Followers where email_id='$postUserEmail'";
                   //     }
                        // else{
                        //       $sql ="select * from Organisation where first_name LIKE '$freeSearch%' OR second_name LIKE '$freeSearch%' ";
                        // }
                    
                     $result = $conn->query($sql);

if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          
          
 $followerEmailId=$row["follower_email_id"];
  
  
  $sqlMainTable="select * from Organisation where email_id='$followerEmailId'";
  $resultMainTable = $conn->query($sqlMainTable);
  if ($resultMainTable->num_rows > 0) {
     while($row2 = $resultMainTable->fetch_assoc()) 
     {
     
            $imgUrl=$row2["profile_picture"];
            $cityName=$row2["city_name"];
            $countryName=$row2["country_name"];
                 $fullName=$row2["first_name"].' '.$row2["second_name"];
   
          
          
                    
          $followersCountt='0';
 $sqll = "select F_Count from FollowersCount where email_id='$followerEmailId'";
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
          




     if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt;?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
                             <a href="UserProfile.php?email_ID_User=<?php echo $followerEmailId?>" style="color: black;"><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Org (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
                   
      }
      }
  }
      
  } 
                    }
                    }
                    ?> 
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                    
                </div>
                
                
                
                
                
                
                
                
                
                
                
                
                </div>
      
      
      </div>

</div>
</div>














  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width:400px; position: absolute;
   top: 100px;
   right: 100px;
   bottom: 0;
   left: 0;
   z-index: 10040;
   overflow: auto;
   overflow-y: auto;">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
         
        </div>
        <div class="modal-body">
          
          <div class="row">
               <img src="logos//cover.png" width="100%" height="20%" >
          </div><br>
          <div class="row">
               <div class="col-sm-2">
                   <img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" style="border-radius: 50%;" id="profilepic" name="profilepic">
                      </div>   
                 <div class="col-sm-10">
                   <hr style="width:100%;text-align:left;margin-left:0">
                      </div>  
              
          </div>
        
          
          <div class="row">
              
               <div class="col-sm-5">
                 <label id="fullName"></label>
                      </div>   
                 <div class="col-sm-7">
                     <label id="location"></label>
                      </div>  
  
          </div>
          
          <div class="row">
               <div class="col-sm-5">
                 <label id="followerCount" name="followerCount">followers: 22.6k</label>
                      </div>   
              
          </div>
          <br>
          <br>
             <div class="row">
         <div class="col-sm-2">
             </div>
                  <div class="col-sm-5">
                      <input type="hidden" id="email_id" value="notset">
                 <button type="button" class="btn btn-success" onclick="postFollow();" id="followButton" >Follow</button>
                 <img src="logos//check.png" id="goodFlag" style="width:30px;height:30px;visibility:hidden;">
                      </div>   
                          <div class="col-sm-5">
            <button type="button" class="btn btn-info">Contact</button>
                      </div>   
          </div>
          
      </div>
      
    </div>
  </div>

</body>
</html>
