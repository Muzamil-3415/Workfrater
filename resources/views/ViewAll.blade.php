<?php

use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;

session_start();



// PAste This Code In View All Function In Home Controller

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
   
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
</head>
<body style="background-color:#E0E0E0;">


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
          <input type="text" id="search_data" placeholder="Enter Student name..." autocomplete="off" class="form-control input-lg" style="visibility : hidden" />
        </div>

    </form>

          <ul class="nav navbar-nav" style="margin-left:70px;" >
      
	 
     
        

     
     <li ><div class="center"> <a  href="#" style="color:white;">  <img src="logos//1.png" alt="jacket" width="35" height="35" style="background-color:white;margin-top:5px;border-radius: 50%;"/><br>Network</a> </div>
</li>
      <li> <div class="center"><a  href="#" style="color:white;">  <img src="logos//2.png" alt="jacket" width="35" height="35" style="background-color:white;margin-top:5px;border-radius: 50%;"><br>Jobs</a></div></li>
      <li > <div class="center"><a href="#" style="color:white;">  <img src="logos//3.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Exams</a></div></li>
	   <li ><div class="center"> <a  href="#" style="color:white;">  <img src="logos//4.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Inbox</a></div></li>
	   <li> <div class="center"><a  href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" style="color:white;" >  <img src="logos//10.png" alt="jacket" width="35" height="35" style="background-color:white;border-radius: 50%;;margin-top:5px;"><br>Alert</a></div></li>
   

   
      </ul>

	    <ul class="nav navbar-nav navbar-right" style="width:200px;" >
	    
   <li> <div style="margin-left:0px;" >  <label style="color:white;margin-top:20px;margin-right:5px;"><?php echo $fullName; ?></label>   	</div></li>

       <div class="dropdown" style="margin-left:100px;">
  
   
	 	
	
	
	
	


	<script>
    
    function redirect()
    {
  window.location.href = "/home";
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
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"> <a href="{{route('SearchCriteria')}}?criteria='All'">All</a></label></div>
           </div>
          
          
                        <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"><a href="{{route('SearchCriteria')}}?criteria='Ind'">Individulas</a></label></div>
           </div>
          
          
          
                           <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"> <label style="font-size:16px;color:blue;margin-top:20px;"><a href="{{route('SearchCriteria')}}?criteria='Org'">Organisation</a></label></div>
           </div>
          
          
              
                           <br>
          <div class="row">
            <div class="col-sm-4"> 	<img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" name="profile_img" id="profile_img" style="border-radius: 50%;"></div>
           <div class="col-sm-8" style="text-align:left;"><label style="font-size:16px;color:blue;margin-top:20px;"><a href="{{route('SearchCriteria')}}?criteria='Edu'">Education</a></label></div>
           </div>
          
          
          
          
          
          
          
          
          <br>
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
                       <form action="{{route('FreeSearchCriteria')}}" method="POST">
                         @csrf
                       <input type="text" style="width:150%;border-radius:5px;
      -moz-border-radius:10px;
      -webkit-border-radius:5px;height:40px;" placeholder="Search" name="freesearch" id="freesearch">
                     </div>
      
                     <div class="col-sm-3">
                         <input type="submit" value="Search" style="height:40px;">
                      </div>     
                      </form>
                
             </div>   
                <hr style="width:100%;text-align:left;margin-left:0;color:black;">
                
                
                <div style=" margin:4px, 4px;
                padding:4px;
        
                width: 100%;
                height: 70%;
                overflow-x: hidden;
                overflow-y: auto;
                text-align:justify;">
                    
        
                    <?php
                    $fullName="";
                    $imgUrl="";
                    $location="";
                    $emailID="";
                    if($searchCtr=='All' || $searchCtr=='Edu')
                    {

                        if($freeSearch=='no'){
                          $result = Education::get();
                        }else{
                          $result = Education::where('first_name', 'LIKE', '%'.$freeSearch.'%')->orWhere('second_name', 'LIKE', '%'.$freeSearch.'%')->get();   
                        }
                        

if (count($result)>0) {
      foreach($result as $row) {
  $fullName=$row["first_name"].' '.$row["second_name"];
  $imgUrl=$row["profile_picture"];
  $cityName=$row["city_name"];
  $countryName=$row["country_name"];
  $emailID=$row["email_id"];
  
//followers code here...................................................  
$followersCountt='0';
$resultt = FollowerCount::select('F_Count')->where('email_id', $emailID)->get();
 if (count($resultt)>0) {
      foreach($resultt as $rowC) {
         $followersCountt= $rowC['F_Count'];
     }
 }

if($followersCountt>1000)
{
    $firstV=$followersCountt/1000;
 
   
        $secondV= round($firstV, 2);
        $followersCountt=$secondV.'k';
}
  
 //........................................................................ 
  
  
  
  
  
  
if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
  
  
  
  
  
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
                 <a href="{{route('UserProfile')}}?email_ID_User=<?php echo $emailID?>" style="color: black;" ><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Edu (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
                   
                   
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
                    
                    
                        if($freeSearch=='no'){
                          $result = Individual::get();
                        }else{
                          $result = Individual::where('first_name', 'LIKE', '%'.$freeSearch.'%')->orWhere('second_name', 'LIKE', '%'.$freeSearch.'%')->get();   
                        }
                    
                    
                    
                    
                    
                     if($searchCtr=='All' || $searchCtr=='Ind')
                    {
                        
                        
                        
                        
                        
                        

if (count($result)>0) {
      foreach($result as $row) {
  $fullName=$row["first_name"].' '.$row["second_name"];
  $imgUrl=$row["profile_picture"];
    $cityName=$row["city_name"];
  $countryName=$row["country_name"];
   $emailID=$row["email_id"];
   
   //followers code here...................................................  
$followersCountt='0';
$resultt =  FollowerCount::select('F_Count')->where('email_id', $emailID)->get();

 if (count($resultt)>0) {
     foreach($resultt as $rowC) {
         $followersCountt= $rowC['F_Count'];
     }
 }

if($followersCountt>1000)
{
    $firstV=$followersCountt/1000;
 
   
        $secondV= round($firstV, 2);
        $followersCountt=$secondV.'k';
}
   //.......................................................................
   
   
   
   if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
                      <a href="{{route('UserProfile')}}?email_ID_User=<?php echo $emailID?>" style="color: black;" ><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Ind (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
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
                   
                    
                    
                    
                        if($freeSearch=='no'){
                          $result = Organisation::get();
                        }else{
                          $result = Organisation::where('first_name', 'LIKE', '%'.$freeSearch.'%')->orWhere('second_name', 'LIKE', '%'.$freeSearch.'%')->get();   
                        }
                    

                    if (count($result)>0) {
                          foreach($result as $row) {
                              $fullName=$row["first_name"].' '.$row["second_name"];
                              $imgUrl=$row["profile_picture"];
                              $cityName=$row["city_name"];
                              $countryName=$row["country_name"];
                              $emailID=$row["email_id"];
                                //followers code here...................................................  
                              $followersCountt='0';

                    $resultt = FollowerCount::select('F_Count')->where('email_id', $emailID)->get();

                    if (count($resultt)>0) {
                        foreach($resultt as $rowC) {
                            $followersCountt= $rowC['F_Count'];
                        }
                    }

                    if($followersCountt>1000)
                    {
                        $firstV=$followersCountt/1000;
                    
                      
                            $secondV= round($firstV, 2);
                            $followersCountt=$secondV.'k';
                    }
                    //.......................................................................
     
     
     
     
     if($email_id!=$emailID){
  $location='Location: '.$cityName.','.$countryName;
  
        ?>
                    
                             <div class="row" >
                      <div class="col-sm-1">
                   
                      </div>     
                       <div class="col-sm-1" style="text-align:center;">
                      	<img src="<?php echo 'ProfileImages/Images/'.$imgUrl  ?>" alt="" width="60" height="60" name="profile_img" id="profile_img" style="border-radius: 50%;" onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                     </div>
      
                     <div class="col-sm-3" style="text-align:center;">
                     <a href="{{route('UserProfile')}}?email_ID_User=<?php echo $emailID?>" style="color: black;" ><lable><?php echo $fullName; ?></lable></a><br>
                       <label>Org (<?php echo $followersCountt;?> followewrs)</label>
                      </div>     
                        
                   </div>  
                    
             <br>
                   <?php
                   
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
    <div class="modal-dialog">
    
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
                    <a href="" name="profilePage" id="profilePage"> <img src="logos//img.png" alt="Girl in a jacket" width="50" height="50" style="border-radius: 50%;" id="profilepic" name="profilepic"></a>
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
                 <label id="followerCount">followers: 22.6k</label>
                      </div>   
              
          </div>
          <br>
          <br>
             <div class="row">
         <div class="col-sm-2">
             </div>
                  <div class="col-sm-5">
                      <input type="hidden" id="email_id" value="notset">
                      <?php
                      
                      if(strlen($email_id) >0)
                      {
                          ?>
                                         <button type="button" class="btn btn-success" onclick="postFollow();" id="followButton" >Follow</button> 
                        <?php
                        
                      }else
                      {
                            ?>
                                         <button type="button" class="btn btn-success"  onclick="openMainLink();" id="followButton" >Follow</button> 
                          <?php  
                      }
                      ?>
 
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
        function openMainLink()
        {
               window.location.href = "/";
        }
        function showPopup(img,fullName,location,emailID,followerCount)
        {
             document.getElementById("followerCount").innerHTML  =followerCount+" followers";
              document.getElementById("followButton").innerHTML  ="Follow";
             var x = document.getElementById('goodFlag');
              x.style.visibility = 'hidden';
              document.getElementById("email_id").value = emailID;
             document.getElementById("profilepic").src = "ProfileImages/Images/"+img;
        
             document.getElementById("fullName").innerHTML  =fullName;
              document.getElementById("location").innerHTML  =location;
              
              
               var followerEmailId= document.getElementById("userEmail").value ;
              
              
                       document.getElementById("profilePage").href="/UserProfile?email_ID_User="+emailID; 
              
              
              
           $("#myModal").modal();
           
           
           
           
           
           
           var objXMLHttpRequest = new XMLHttpRequest();
objXMLHttpRequest.onreadystatechange = function() {
  if(objXMLHttpRequest.readyState === 4) {
    if(objXMLHttpRequest.status === 200) {
                  
       //   alert(objXMLHttpRequest.responseText);
       if(objXMLHttpRequest.responseText=='yes'){
         document.getElementById("followButton").innerHTML  ="unfollow";
               var x = document.getElementById('goodFlag');
    x.style.visibility = 'visible';
       }
       
    } else {
        
        if(objXMLHttpRequest.status==500)
        {

               
        }
 
    }
  }
}
objXMLHttpRequest.open('GET', '/CheckFollower?emailID='+emailID+'&followerEmail='+followerEmailId);
objXMLHttpRequest.send();
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
           
              
        }
        function postFollow()
        {
 




       

var emailID= document.getElementById("email_id").value ;




 var buttonTxt= document.getElementById("followButton").innerHTML ;
 var followerEmailID= document.getElementById("userEmail").value ;
 
 




let length = followerEmailID.length;
if(length==0)
{
    window.location.href = "/";
}

if(buttonTxt=='Follow'){
  
var objXMLHttpRequest = new XMLHttpRequest();
objXMLHttpRequest.onreadystatechange = function() {
  if(objXMLHttpRequest.readyState === 4) {
    if(objXMLHttpRequest.status === 200) {
                       document.getElementById("followButton").innerHTML  ="unfollow";
               
               
               var x = document.getElementById('goodFlag');

    x.style.visibility = 'visible';
         // alert(objXMLHttpRequest.responseText);
    } else {
        
        if(objXMLHttpRequest.status==500)
        {

               
        }
 
    }
  }
}
objXMLHttpRequest.open('GET', '/FollowsAddToDb?emailID='+emailID+'&followerEmailId='+followerEmailID);
objXMLHttpRequest.send();
}else
{
    
    
    
    
    
    var objXMLHttpRequest = new XMLHttpRequest();
objXMLHttpRequest.onreadystatechange = function() {
  if(objXMLHttpRequest.readyState === 4) {
    if(objXMLHttpRequest.status === 200) {
               document.getElementById("followButton").innerHTML  ="Follow";
               
               
               var x = document.getElementById('goodFlag');

    x.style.visibility = 'hidden';
    } else {
        
        if(objXMLHttpRequest.status==500)
        {
     
               
        }
 
    }
  }
}
objXMLHttpRequest.open('GET', '/UnFollowsAddToDb?emailID='+emailID+'&followerEmailId='+followerEmailID);
objXMLHttpRequest.send();
    
    
    
    
    
    
}
window.location.href = "/ViewAll";
        }
        
        
    </script>
</html>
