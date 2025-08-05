<?php

session_start();
function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}

$isMobile="false";
if(isMobile()){
$isMobile="true";
header("Location: /homemob");

 $postImgeUrl="";





}
use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostLike;
use App\Models\Follower;
use App\Models\PostJob;
use App\Models\comments_adds;
use App\Models\social_media_link;
use App\Models\profile_images;
use App\Models\diploma_education;
use App\Models\WorkingExperience;
use App\Models\profile_image_change_record;


 $collapserCounter=0;
 $email_id = Session::get('emailId');

// Remove Query here and paste it on home controller
?>

<!DOCTYPE html>
<html lang="en">

<head>
<<!-- links and scripts -->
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
    <script src="/path/to/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

</head>

<body onscroll="scrolling();">
    
    
     
       
               <?php
               if(strlen($email_id)==0)
               {
                ?>
                     @include('header') 
                <?php
                 }else
                 {
                   ?>  
                       @include('homedesktopheader')
                  <?php
                  }
                ?>  

    <div class="container-fluid">
        <form method="POST" action="{{route('filterJobs')}}">
                @csrf
        <div class="row ">
            <div class="col-sm-3 loginPanel" style="height:570px;overflow-y: scroll; -ms-overflow-style: none; scrollbar-width: none;margin-left:20px;">
                <div class="row">
                    <div class="col-sm-2"></div>
                     <div class="col-sm-6"><img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"></div>
                </div>
                <div class="row" style="text-align: center ;">
                      <div class="col-sm-3"></div>
                    <div class="col-sm-6" ><b>Job Offers</b></div><br>
                    <hr>
                    
                </div>
                <div class="row">
                      <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                       <input type="text" class="form-control" id="job_name" name="job_name" aria-describedby="emailHelp" placeholder="job's name">
                    </div>
                    
                </div><br>
                
                <div class="row">
                      <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                      <select class="form-select" id="field" name="field">
                    <option value="">Type</option>
                             <option value="Health">Health</option>
                                            <option value="Finances">Finances</option>
                                             <option value="T.I programming">T.I programming</option>
                                             <option value="T.I tech support">T.I tech support</option>
                                             <option value="T.I data analyst">T.I data analyst</option>
                                             <option value="T.i video games and 3D">T.i video games and 3D</option>
                                             <option value="T.i video games and 3D">T.i video games and 3D</option>
                                             <option value="Engineering">Engineering</option>
                                             <option value="Calling center">Calling center</option>
                                             <option value="Office">Office </option>
                                             <option value="Infography and design">Infography and design</option>
                                             <option value="General cleaning">General cleaning</option>
                                             <option value="General sales">General sales</option>
                                             <option value="General warehouses">General warehouses</option>
                                             <option value="Factory and industry">Factory and industry</option>
                                             <option value="Marketing and sales">Marketing and sales</option>
                                             <option value="Web Marketing">Web Marketing</option>
                                             <option value="Recruitement">Recruitement</option>
                                             <option value="stores">stores</option>
                                             <option value="construction">construction</option>
                                             <option value="Security guard">Security guard</option>
                                             <option value="Human resources">Human resources</option>
                                             <option value="Management">Management</option>
                                             <option value="Science">Science</option>
                                             <option value="Other">Other</option>
                     </select>
                    </div>
                </div><br>
            
                
                 <div class="row">
                       <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                      <select class="form-select" id="country_name" name="country_name">
                    <option value="">Country</option>
                    <option value="USA">USA</option>
                      <option value="CANADA">CANADA</option>
                     </select>
                    </div>
                </div><br>
                
                <div class="row">
                      <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                        
                         <input type="text" class="form-control" id="city_name" name="city_name" aria-describedby="emailHelp" placeholder="City Name">
                    </div>
                </div><br>
                
                 <div class="row">
                       <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                      <select class="form-select" id="schedule" name="schedule">
                 
                            <option value="">Select Schedule</option>
                                             <option value="Full-time">Full-time</option>
                                            <option value="Part-time">Part-time</option>
                                             <option value="On-call">On-call</option>
                     </select>
                    </div>
                </div><br>
                
                 <div class="row">
                       <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                      <select class="form-select" id="mode" name="mode">
                                  <option value="">Select Mode</option>
                                             <option value="On-site">On-site</option>
                                            <option value="Hybrid">Hybrid</option>
                                             <option value="Home">Home</option>
                     </select>
                    </div>
                </div><br>
                  <div class="row">
                        <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                      <select class="form-select" id="duration" name="duration">
                       <option value="">Select Duration</option>
                                             <option value="Permanent">Permanent</option>
                                            <option value="temporary">temporary</option>
                     </select>
                    </div>
                </div><br>
                  <div class="row">
                        <div class="col-sm-2"></div>
                    <div class="col-sm-7" style="text-align: center ;">
                 <button type="submit" class="btn btn-warning" style="width:50%;">update</button>
                    </div>
                </div><br>
                
            </div> 
            
            <div class"col-sm-12 loginPanel">
                <div class="row" style="text-align:center;">
                
                     <div class="col-sm-6" style="background-color:white;margin-left:60px;height:830px;overflow-y: scroll;" >
                         <div class="row"><h2>Result</h2></div>
                         <div class="row"><hr></div>
                
                            <br>
                            <br>
                         
                     
                     
                     
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     <br>
                     </div>
                    </div>
                </div>
            
             
                
                
                
            </div>
            </form>
            
        </div>
        
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
      <div class="modal fade" id="login" role="dialog">
    <div class="modal-dialog" >
    
      <!-- Modal content-->
      <div class="modal-content">
      <div class="modal-header">
        <button type="button" id ="examModelCloseButton" class="close" data-dismiss="modal" aria-hidden="true">&times;  </button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
    
           <div class="row" style="text-align: center;color:red;"><b>you must be logged to see this job offer.</b></div>
  



       </div>
  
  
      </div>
<div class="modal-body">
        
  <form action="{{route('action_login_job_view')}}" method="POST">
    @csrf
    <div class="row">
        <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <input type="text" style="width:100%;" id="login_email" name="login_email" required placeholder="Enter email" >
        </div>
        
    </div><br>
      <div class="row">
     <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <input type="password" style="width:100%;" id="login_pass" name="login_pass" required placeholder="Enter password" >
        </div>
        
    </div><br>
    
       <div class="row">
               <div class="col-sm-4"></div>
            <div class="col-sm-4"> <button type="submit" style="width:100%;" class="btn btn-warning">Login</button></div>
       </div>
       <br>
    
       </form>















</div>
            

    <div class="modal-footer">
            <div class="row" >
                    <div class="col-sm-3"></div>
               <div class="col-sm-5"> <button type="button" style="width:100%;margin-left:30px;" class="btn btn-warning"><a href="{{route('signup')}}" style="color:white"><span class="glyphicon glyphicon-user"></span> create a new account</a></button></div>
                     
                     
                 </div>
           
             
            </div>
    
        </div>
</div>
<br>
<br>
<br>
</div>

</div>
    
    
    
    
    
    
    
    
    
    
    
</body>

 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" src="js//url.js"></script>


</html>