<?php

session_start();

$isMobile="true";

use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostJob;
use App\Models\PostLike;
use App\Models\comments_adds;
use App\Models\Follower;
use App\Models\profile_images;
use App\Models\social_media_link;
use App\Models\diploma_education;
use App\Models\WorkingExperience;
use App\Models\profile_image_change_record;


 $collapserCounter=0;
 $viewJobPost= Session::get('viewjobpost');

 if($viewJobPost=='yes'){
     Session::put('viewjobpost','');
 }
 
// Remove Query here and paste it on home controller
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
<script>
    
function clickOnJobViewPage(){

var jobPosted="<?php echo $viewJobPost;?>";
if(jobPosted=='yes'){

    document.getElementById("viewJobPageWithFilter").click();
} 
}
</script>
<body style="background-color:#E0E0E0;" onload="clickOnJobViewPage();">
    
    <input type="hidden" value="<?php echo $email_id?>" id="userEmail">
      <?php 
              if($acountType=="org")
              {
                
	          ?>
 @include('mobile/homemobheaderorg')
   <?php 
 }else
 {
        ?>
        @include('mobile/homemobheader')
           <?php 
 
 }
 
 ?>
 





    <div class="container-fluid">

        <div class="row">


            <?php 
	      
	      if($acountType=="personal")
	      {
	          
	          ?>

              <div class="col-sm-4">
                
              <div class="row" >
                  <div class="col-sm-10" style="text-align: center ; background-color:#E0E0E0;height:830px;">
                  <div class="row" style="text-align: center ; background-color:white;height:710px;">
                     <div class="col-sm-10">
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <?php 
                    if(strlen($profile_image)>0){
                    ?>
                      <div style="margin-right:30px;">

                    <img style="position: relative;top: 20px; left: 75px;" src="logos/camera.png" title="Change Profile Image" alt="" width="20" height="20"
                        style="border-radius: 50%;" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                      <img src="{{$profile_image}}" alt="" width="90" height="80"
                        style="border-radius: 50%;" id="original_profile_image"></img>
                         </div>
                    <?php
                    }
                    ?>
                  
                    <br>
                    <label><?php echo $fullName; ?></label>
                    <br>
                    <label><?php echo $statusDes; ?></label>
                    <br>
                    <label><?php echo $cityCountryName;?></label>
                    <br>

                    <hr style="width:100%;text-align:left;margin-left:0;color:black">

                    <?php
                    if(strlen($exp1)>15){
                        ?>
                        
                         <label><?php echo $exp1;?></label><br>  
                        <?php
                      }
                      
                    if(strlen($exp2)>15){
                        ?>
                        
                        <label><?php echo $exp2;?></label><br> 
                        <?php
                      }
                        if(strlen($exp3)>15){
                        ?>
                        
                      <label><?php echo $exp3;?></label>
                        <?php
                      }
                    ?>
              
                
                        <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#editWorkExperience"  style="font-size: 12px;"><b>Edit Work Experience</b></a></img>
                   
                </div>
<hr style="width:100%;text-align:left;margin-left:0;color:black">

                           <?php
                 
                       $email_id = Session::get('emailId');
                          $followUpCount=0;
                        $resultt=  Follower::where('email_id','=', $email_id)->get();
                        $followUpCount = $resultt->count();
                          if($followUpCount > 1000)
                          {
                              $firstV = $followUpCount/1000;
                              $secondV = round($firstV, 2);
                              $followUpCount = $secondV.'k';
                          } 

                $resulttFollowing=  Follower::where('follower_email_id','=', $email_id)->get();
                 $followingCount = $resulttFollowing->count();
                          if($followingCount > 1000)
                          {
                              $firstV = $followingCount/1000;
                              $secondV = round($firstV, 2);
                              $followingCount = $secondV.'k';
                          } 
                      
                    
                    ?>

                  <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal" style="color:blue;" > Followers(<label><?php echo $followUpCount;?></label>)</a></label>
                    <br>
                          <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" > Following(<label id="FollowerCountLoginUsers"><?php echo $followingCount;?></label>)</a></label>
                    <br>
                    <label>GROUPS(0)</label>
                    <br>
                    <label>EXAMS(0)</label>
                    <br>
                    <label>JOB APPLICATIONS(0)</label>
                    <br>
                    <label>Interviews(0)</label>
                    <br>
                    <label>interests(0)</label>

               
              </div>
              </div>
                <br>
                <br>
                <br>
        <div class="row">
                     
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a></img>
                   
                </div><br>
                <?php
                $urlLink="";
                  $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                    
                 
                    
                  <div class="row" id="personalFacebook"> 
                  <div class="column" style="width:20%;"> <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php
                        
                    }else
                    {
                      ?>
                  <div class="row" id="personalFacebook" style="display: none;"> 
                  <div class="column" style="width:20%;">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" id="personalFacebookUrl" style="word-wrap:break-word;" target="_blank"></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php   
                    }
                 ?>
                  <?php   
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'linkdin')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                     <div class="row" id="personalLinkdin"> 
                     <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                     <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                     <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                     </div>
                    <?php
                    }else
                    {
                     ?>
                    <div class="row" id="personalLinkdin" style="display: none;"> 
                    <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                   </div>
                    <?php
                    }
                    ?>
                    
                   
                    <?php   
                         $urlLink="";  
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'instagram')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row"  id="personalInstagram"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row"  id="personalInstagram" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                   
                    <?php   
                          $urlLink="";
                        $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'youtube')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalYoutube"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                 <div class="row" id="personalYoutube" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>


                    <?php   
                   $urlLink="";
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'github')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row" id="personalGithub"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row" id="personalGithub" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                    
                    
                    <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'artstation')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalArtstation"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personalArtstation" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
          
                    
                        <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'twitter')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
            
                  <div class="row" id="personaltwiter"> 
                 <div class="column" style="width:20%;" > <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column"  style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column"  style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personaltwiter" style="display: none;"> 
                 <div class="column" style="width:20%;" >  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
                    
                    
                    
                    
                    
                    
               

                


                  
                
                    
                  
                       <br>  
                      
                      
                      </div>
                     
                 </div>  
               <br>
                <br>
                <br>
                <br>
                </div>
                </div>
                <br>
                <br>
                <br>
                 <div class="row">
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit</b></a></img>
                   
                </div>
                <div class="row" style="text-align: center;"><label  ><b ><h3>Education</h3></b></label></div>
               
   <div class="row" style="text-align: center;">
                    
                     <hr style="width:100%;text-align:left;margin-left:0;color:black">
                    <?php
          
                    if(strlen($dip1)>15){
                        ?>
                        
                         <label><?php echo $dip1;?></label><br>  
                        <?php
                      }
                      
                    if(strlen($dip2)>15){
                        ?>
                        
                        <label><?php echo $dip2;?></label><br> 
                        <?php
                      }
                        if(strlen($dip3)>15){
                        ?>
                        
                      <label><?php echo $dip3;?></label>
                      
                        <?php
                      }
                    ?>
              
                
                   </div>
                  
                       <br>  

                      
                      </div>
                     
                 </div> 
                <br> 
                <br>
                <div class="row">
                     
                      <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                      <div class="row">
                          <div class="col-sm-12" style="text-align: center;"><h3>Recent Job Offers</h3><br>
                          <hr></div>
                          
                      </div>
                      
                      <?php
                  
                      $latestjobs = PostJob::latest()->take(5)->get();
                      if ($latestjobs) {
                      foreach($latestjobs as $row) {
                          $img_profile_name= $row["job_img_name"];
                          $job_name=$row["job_title"];
                          $job_post_date=$row["created_at"];
                          $country_name=$row["country_name"];
                          $city_name=$row["city_name"];
                          $salary=$row["job_salary"];
                          $mode=$row["job_mode"];
                          
                          $posted_person_email=$row["email_address"];
                         $start = strtotime($job_post_date);
                         $end = strtotime(date('Y-m-d'));
                         $days_between = ceil(abs($end - $start) / 86400);
                          ?>
                          
                         <div class="row">
                            
                        <div class="col-sm-4" style="text-align: center ;">
                            <div class="row"><img src="ProfileImages/jobs/<?php echo $posted_person_email;?>/<?php echo $img_profile_name?>" alt="" width="70" height="70"
                        style="border-radius: 50%;" id="original_profile_image"></img>
                           </div>
                           <div class="row"><h4><?php echo $job_name;?> </h4></div>
                            <div class="row"><h4><?php echo $city_name;?>,<?php echo $country_name;?></h4></div>
                             <div class="row"><h4<?php echo $salary;?>$ <?php echo $mode;?></h4></div>
                               <div class="row"><h5 style="color:green;"><?php echo $days_between;?> days ago</h5></h4></div>
                        </div>
                  
                   
                      </div>
                          <br>
                          <br>
                          <?php
                          
                      }  
                      }
                  
                
                      
                      ?>
        
                      
                      
                 
                      </div>
                     
                 </div> 
                 </div>

            <?php
                }
            ?>



            <?php 
              if($acountType=="org")
              {
	          ?>

                <div class="row" >
                  <div class="col-sm-10" style="text-align: center ; background-color:#E0E0E0;height:830px;">
                  <div class="row" style="text-align: center ; background-color:white;height:710px;">
                     <div class="col-sm-10">
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    
                     <?php 
                    if(strlen($profile_image)>0){
                    ?>
                      <div style="margin-right:30px;">

                    <img style="position: relative;top: 20px; left: 75px;" src="logos/camera.png" title="Change Profile Image" alt="" width="20" height="20"
                        style="border-radius: 50%;" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                      <img src="{{$profile_image}}" alt="" width="90" height="80"
                        style="border-radius: 50%;" id="original_profile_image"></img>
                         </div>
                    <?php
                    }
                    ?>
                    
              

                    <br>
                         <label><?php echo $entreprise_name; ?></label>
                    <br>


                    <label><?php echo $cityCountryName;?></label>
                    <br>
                <a href="<?php echo $entreprise_web_url;?>" style="color:blue;" target="_blank"><b><?php echo $entreprise_web_url;?></b></a>
                      <br>
                    <hr style="width:100%;text-align:left;margin-left:0;color:black">
                    <br>


                                <?php
                 
                       $email_id = Session::get('emailId');
                          $followUpCount=0;
                        $resultt=  Follower::where('email_id','=', $email_id)->get();
                        $followUpCount = $resultt->count();
                          if($followUpCount > 1000)
                          {
                              $firstV = $followUpCount/1000;
                              $secondV = round($firstV, 2);
                              $followUpCount = $secondV.'k';
                          } 

                $resulttFollowing=  Follower::where('follower_email_id','=', $email_id)->get();
                 $followingCount = $resulttFollowing->count();
                          if($followingCount > 1000)
                          {
                              $firstV = $followingCount/1000;
                              $secondV = round($firstV, 2);
                              $followingCount = $secondV.'k';
                          } 
                      
                    
                    ?>

                  <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal" style="color:blue;" > Followers(<label><?php echo $followUpCount;?></label>)</a></label>
                    <br>
                                          <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" > Following(<label id="FollowerCountLoginUsers"><?php echo $followingCount;?></label>)</a></label>
                    <br>
                    <label>job offers(0)</label>
                    <br>
                    <label>employees(0)</label>
                    <br>
                    <label>recruiters (0)</label>


               
              </div>
              </div>
                <br>
                <br>
                <br>
        <div class="row">
                     
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a></img>
                   
                </div><br>
                <?php
                $urlLink="";
                  $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                    
                 
                    
                  <div class="row" id="personalFacebook"> 
                  <div class="column" style="width:20%;"> <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php
                        
                    }else
                    {
                      ?>
                  <div class="row" id="personalFacebook" style="display: none;"> 
                  <div class="column" style="width:20%;">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" id="personalFacebookUrl" style="word-wrap:break-word;" target="_blank"></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php   
                    }
                 ?>
                  <?php   
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'linkdin')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                     <div class="row" id="personalLinkdin"> 
                     <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                     <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                     <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                     </div>
                    <?php
                    }else
                    {
                     ?>
                    <div class="row" id="personalLinkdin" style="display: none;"> 
                    <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                   </div>
                    <?php
                    }
                    ?>
                    
                   
                    <?php   
                         $urlLink="";  
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'instagram')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row"  id="personalInstagram"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row"  id="personalInstagram" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                   
                    <?php   
                          $urlLink="";
                        $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'youtube')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalYoutube"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                 <div class="row" id="personalYoutube" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>


                    <?php   
                   $urlLink="";
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'github')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row" id="personalGithub"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row" id="personalGithub" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                    
                    
                    <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'artstation')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalArtstation"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personalArtstation" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
          
                    
                        <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'twitter')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
            
                  <div class="row" id="personaltwiter"> 
                 <div class="column" style="width:20%;" > <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column"  style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column"  style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personaltwiter" style="display: none;"> 
                 <div class="column" style="width:20%;" >  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
                    
                    
                    
                    
                    
                    
               

                


                  
                
                    
                  
                       <br>  
                      
                      
                      </div>
                     
                 </div>  
               <br>
                <br>
                <br>
                <br>
                </div>
                </div>
                <br>
                <br>
                <br>
                 <div class="row">
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit</b></a></img>
                   
                </div>
                <div class="row" style="text-align: center;"><label  ><b ><h3>Education</h3></b></label></div>
               
   <div class="row" style="text-align: center;">
                    
                     <hr style="width:100%;text-align:left;margin-left:0;color:black">
                    <?php
          
                    if(strlen($dip1)>15){
                        ?>
                        
                         <label><?php echo $dip1;?></label><br>  
                        <?php
                      }
                      
                    if(strlen($dip2)>15){
                        ?>
                        
                        <label><?php echo $dip2;?></label><br> 
                        <?php
                      }
                        if(strlen($dip3)>15){
                        ?>
                        
                      <label><?php echo $dip3;?></label>
                      
                        <?php
                      }
                    ?>
              
                
                   </div>
                  
                       <br>  

                      
                      </div>
                     
                 </div> 
                <br> 
                <br>
                
                 </div>


            <?php
                }
            ?>



            <?php 
              if($acountType=="edu")
              {
	          ?>

               <div class="row" >
                  <div class="col-sm-10" style="text-align: center ; background-color:#E0E0E0;height:830px;">
                  <div class="row" style="text-align: center ; background-color:white;height:710px;">
                     <div class="col-sm-10">
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                 <?php 
                    if(strlen($profile_image)>0){
                    ?>
                      <div style="margin-right:30px;">

                    <img style="position: relative;top: 20px; left: 75px;" src="logos/camera.png" title="Change Profile Image" alt="" width="20" height="20"
                        style="border-radius: 50%;" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                      <img src="{{$profile_image}}" alt="" width="90" height="80"
                        style="border-radius: 50%;" id="original_profile_image"></img>
                         </div>
                    <?php
                    }
                    ?>
                    <br>
                    <label><?php echo $fullName; ?></label>
                    <br>


                    <label><?php echo $cityCountryName;?></label>
                    <br>

                    <hr style="width:100%;text-align:left;margin-left:0;color:black">
                    
                    
                    
                                <?php
                 
                       $email_id = Session::get('emailId');
                          $followUpCount=0;
                        $resultt=  Follower::where('email_id','=', $email_id)->get();
                        $followUpCount = $resultt->count();
                          if($followUpCount > 1000)
                          {
                              $firstV = $followUpCount/1000;
                              $secondV = round($firstV, 2);
                              $followUpCount = $secondV.'k';
                          } 

                $resulttFollowing=  Follower::where('follower_email_id','=', $email_id)->get();
                 $followingCount = $resulttFollowing->count();
                          if($followingCount > 1000)
                          {
                              $firstV = $followingCount/1000;
                              $secondV = round($firstV, 2);
                              $followingCount = $secondV.'k';
                          } 
                      
                    
                    ?>

                  <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal" style="color:blue;" > Followers(<label><?php echo $followUpCount;?></label>)</a></label>

                    <br>
                       <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" > Following(<label id="FollowerCountLoginUsers"><?php echo $followingCount;?></label>)</a></label>
                    <br>
                    <label>employees (0)</label>
                    <br>
                    <label>programs (0)</label>
                    <br>
                    <label>students (0)</label>
                    <br>
                    <label>internship groups (0)</label>





                          </div>
              </div>
                <br>
                <br>
                <br>
        <div class="row">
                     
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a></img>
                   
                </div><br>
                <?php
                $urlLink="";
                  $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                    
                 
                    
                  <div class="row" id="personalFacebook"> 
                  <div class="column" style="width:20%;"> <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php
                        
                    }else
                    {
                      ?>
                  <div class="row" id="personalFacebook" style="display: none;"> 
                  <div class="column" style="width:20%;">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" id="personalFacebookUrl" style="word-wrap:break-word;" target="_blank"></a> </div>
                      <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                 </div>
                        
                     <?php   
                    }
                 ?>
                  <?php   
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'linkdin')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                     <div class="row" id="personalLinkdin"> 
                     <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                     <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                     <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                     </div>
                    <?php
                    }else
                    {
                     ?>
                    <div class="row" id="personalLinkdin" style="display: none;"> 
                    <div class="column" style="width:20%;">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                   </div>
                    <?php
                    }
                    ?>
                    
                   
                    <?php   
                         $urlLink="";  
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'instagram')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row"  id="personalInstagram"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row"  id="personalInstagram" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                   <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                   <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                   
                    <?php   
                          $urlLink="";
                        $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'youtube')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalYoutube"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                 <div class="row" id="personalYoutube" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                 <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                 <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>


                    <?php   
                   $urlLink="";
                     $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'github')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                <div class="row" id="personalGithub"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                <div class="row" id="personalGithub" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                    <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                    <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>

                    
                    
                    <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'artstation')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
                  <div class="row" id="personalArtstation"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personalArtstation" style="display: none;"> 
                 <div class="column" style="width:20%;">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
          
                    
                        <?php   
                    $urlLink="";
                       $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'twitter')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
            
                  <div class="row" id="personaltwiter"> 
                 <div class="column" style="width:20%;" > <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column"  style="margin-top:20px;width:30%;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="column"  style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }else
                    {
                     ?>
                  <div class="row" id="personaltwiter" style="display: none;"> 
                 <div class="column" style="width:20%;" >  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="column" style="margin-top:20px;width:30%;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                  <div class="column" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                       <span aria-hidden="true">&times;</span>
                        </button> </div>
                </div>
                    <?php
                    }
                    ?>
  
                    
                    
                    
                    
                    
                    
               

                


                  
                
                    
                  
                       <br>  
                      
                      
                      </div>
                     
                 </div>  
               <br>
                <br>
                <br>
                <br>
                </div>
                </div>
                <br>
                <br>
                <br>
                 <div class="row">
                 <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                     <br>
                 <div class="row" style="margin-left:10px;">
                      <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit</b></a></img>
                   
                </div>
                <div class="row" style="text-align: center;"><label  ><b ><h3>Education</h3></b></label></div>
               
   <div class="row" style="text-align: center;">
                    
                     <hr style="width:100%;text-align:left;margin-left:0;color:black">
                    <?php
          
                    if(strlen($dip1)>15){
                        ?>
                        
                         <label><?php echo $dip1;?></label><br>  
                        <?php
                      }
                      
                    if(strlen($dip2)>15){
                        ?>
                        
                        <label><?php echo $dip2;?></label><br> 
                        <?php
                      }
                        if(strlen($dip3)>15){
                        ?>
                        
                      <label><?php echo $dip3;?></label>
                      
                        <?php
                      }
                    ?>
              
                
                   </div>
                  
                       <br>  

                      
                      </div>
                     
                 </div> 
                <br> 
                <br>
                
                 </div>



            <?php
                }
            ?>





            <div class="col-sm-5">
<br>

                <div class="row loginPanel" style="text-align:center">
                    <br>
                    <div class="col-sm-1">
                    <?php 
                    if(strlen($profile_image)>0){
                    ?>
                      <img src="{{$profile_image}}" alt="" width="70" height="70"
                        style="border-radius: 50%;">
                    <?php
                    }
                    ?>
                    </div>
                    <div class="col-sm-11" style="margin-top:5px;">




                        <input type="text" id="messagepost" style="width:85%;height:40px;margin-top:0px;border-radius:15px; -moz-border-radius:15px; -webkit-border-radius:15px;" placeholder="write your thoughts" data-bs-toggle="modal" data-bs-target="#exampleModal1" id="postmessagee">
                        <br>


                        <br>
                        <div class="row" >
                            <div class="col-md-4">

                                <img src="logos/imgicon.png" alt="" width="25" height="25"><label
                                    style="font-size:12px;">Photo/video</label>
                            </div>
                            <div class="col-md-4">
                                <img src="logos/person.png" alt="" width="25" height="25"><label
                                    style="font-size:12px">Tag friends</label>
                            </div>

                            <div class="col-md-8">
                                <img src="logos/smilly.png" alt="" width="25" height="25" style="margin-left:20px;"><label
                                    style="font-size:12px;">Feeling/activity</label>
                            </div>






                        </div>






                        <br>
                    </div>











                </div>
                <br>

                <br>

<div class="row postPanel" style="text-align:center; height:800px;">

                <?php 
                  $result4 = PostData::latest('datetime')->where('email_id', $email_id)->get();

                      if (count($result4)>0) {
                        foreach($result4 as $roww) {
                          $imgList = $roww["PostImgeName"];
                          $emailID=$roww["email_id"];
                          $post_id=$roww["created_at"];
                          $path=public_path("PostImages/".$emailID."/". $imgList);
                          $postText= $roww["PostText"];
                          try{
                          $files = scandir($path);
                          }catch(Exception $e){
                              
                          }
                        //  $img_arr = explode (":", $imgList); 
                          //$postImgeUrl="Posts/PostImages/".$roww["PostImgeName"];
                          
                          if($postText=='JobPost'){
                               $jobResult = PostJob::where([['email_address', $emailID],['created_at', $post_id]])->get();
                               if (count($jobResult)>0) {
                                 foreach($jobResult as $rowJob) {
                                     $imgUrl=$emailID.'/'. $rowJob["job_img_name"];
                                   
                              ?>
                              
                             <div class="row loginPanel" style="width:98%;margin-left:2%;background-color:#a5aaab ;">
                                 <div class="row">
                                     <div class="col-sm-10"><?php echo $roww["FullName"];  ?> posted a <a href="" style="color:#117983;">new job offer</a></div>
                                 </div>
                                  <hr><br>
                           
                                   <div class="row" style="margin-left:4px;">
                                     <div class="row">
                                    <div class="col-sm-4">Title:<br>
                                    <h3><?php echo $rowJob["job_title"];?></h3>
                                    </div>
                                    <div class="col-sm-2">Salary:
                                    <h3><?php echo $rowJob["job_salary"];?></h3>
                                    </div>
                                    </div>
                                   </div>
                                   
                                <div class="row" style="margin-left:4px;"> 
                                     <div class="row">
                                    <div class="col-sm-4">Field:<br>
                                   <h3> <?php echo $rowJob["job_field"];?></h3>
                                    </div>
                                    <div class="col-sm-2">mode:
                                  <h3> <?php echo $rowJob["job_mode"];?></h3>
                                    </div>
                                    </div>
                                   </div>
                                
                                <div class="row" style="margin-left:4px;"> 
                                     <div class="row">
                                    <div class="col-sm-4">Address:<br>
                                   <h3><?php echo $rowJob["job_addres"];?></h3>
                                    </div>
                                    <div class="col-sm-2">Detail:
                                    <h3><a href="">View</a></h3>
                                    </div>
                                       <div class="col-sm-6">
                                          <img src="ProfileImages/jobs/<?php echo $imgUrl;?>" alt="" width="130" height="130"   style="border-radius: 50%;">
                                    </div>
                                    
                                    
                                
                                   </div>
                             
            
                             </div>
                             
                             
                            
                             
                        <hr style="width:90%;text-align:left;margin-left:20px;">
                         <div class="row">
                <div class="col-sm-2 col-sm-offset-1">
                    <?php
                         $LikeInfo="";
          $result4 = PostLike::where([['post_id', $post_id],['liker_email',$email_id]])->get();

    if (count($result4)>0) {
                        foreach($result4 as $roww) {
                          $LikeInfo = $roww["like_unlike"];
      
                          
                        }
                        }
                    $likeCount= PostLike::where('post_id','=', $post_id)->get();
                    $likeCcount = $likeCount->count();
                    $linkeCC=0;
                    $showK=FALSE;
                    if ($likeCcount>1000)
                        {
                            $showK=TRUE;
                              $moduleValue=$likeCcount%100;
                              $fristValue=$likeCcount/100;
                              $linkeCC=$fristValu.'.'.$moduleValue;
    
                        }else
                            {
                                 $linkeCC=$likeCcount.'';
                            }
  
                    
                  if($LikeInfo=='Like'){
        
        ?>
               <img src="ProfileImages/icons/likegreen.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');"><label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
               <?php
               if($showK==TRUE){
               ?>
               <label>k</label>
               <?php
               }
               ?>
               
      
        
        <?php
        
        
    }else   if($LikeInfo=='DisLike')
    {
        ?>
        
            <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');">

        
        <?php
        
    }else
    {
        ?>
         <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');">
         <label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
     
           
        
        <?php
        
    }
    
    
             
             ?>
             
             </div>
              <div class="col-sm-4 col-sm-offset-4" style="margin-top:12px;">
                       <?php 
                $collapserCounter=$collapserCounter+1;
                ?>
                <a  data-bs-toggle="collapse"  data-bs-target="#<?php echo $collapserCounter;?>">View comments</a>
            
               </div>
            </div><br>
                            <div class="row">
       
           
               <div class="col-md-1"></div>
               <div class="col-md-11">
             
                   
                  
  <div id="<?php echo $collapserCounter;?>" class="collapse" style=" font-size: 18px;">
      
      
            <br>
      <div class="row">
           <div class="col-md-2"><b>Comments:</b></div>
             <div class="col-md-4"> <textarea  style="background-color:white;" name="commentsBox<?php echo $post_id ;?>" rows="4" cols="25" id="commentsBox<?php echo $post_id ;?>" placeholder="add comments here"></textarea></div>
            <div class="col-md-3">     <button type="button" style="width:50%;" onclick="addComments('<?php echo $post_id ;?>');">Post</button></div>
          
      </div>
            <br>
      

                         <div class="row" style="display:none;" id="addComment1<?php echo $post_id ;?>" >
                                                   <hr style="width:80%;">
                               <div class="col-md-1"><img src="{{$profile_image}}" class="img-circle"  width="50" height="50"> </div>
                                           <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullName;?></b> <br>
                                   <label style="margin-left:20px;" id="commentsDateTime<?php echo $post_id ;?>"></label>
                                   
                                   </div>
                           </div>
                               <div class="row"  id="addComment2<?php echo $post_id ;?>" style="display:none;">
                               <div class="col-md-1"></div>
                                   <div class="col-md-10" style="margin-left:20px;" id="addCommentuser<?php echo $post_id ;?>"></div>
                           </div>
        

        
    
        <?php
        
         $result6 = comments_adds::where('post_id', $post_id)->get();

    if (count($result6)>0) {
                        foreach($result6 as $roww) {
                          $commentsTxt = $roww["comments_txt"];
                           $liker_Email = $roww["liker_email"];
                              $comments_date_time= $roww["created_at"];
                           
                           $profile_image_liker="";
                           $fullNameShow="";
                        $result7 = Education::where('email_id', $liker_Email)->get();

                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
                          
      $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                          
                        }
                        }else
                        {
                       $result7 = Individual::where('email_id', $liker_Email)->get();
                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
            $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                          
                        }
                        }else{
                            
                            
                                      $result7 = Organisation::where('email_id', $liker_Email)->get();
                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
      
                                $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                        }
                        }
                            
                        }
                            
                        }

                           ?>
                           
                                 
        
        
        
        
        
        
        
          <hr style="width:80%;">
                           
                           <div class="row">
                               <div class="col-md-1"><img src="ProfileImages/Images/<?php echo $profile_image_liker;?>" class="img-circle"  width="50" height="50"> </div>
                                   <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullNameShow;?></b> <br>
                                   <label style="margin-left:20px;"><?php echo $comments_date_time;?></label>
                                   
                                   </div>
                           </div>
                               <div class="row">
                               <div class="col-md-1"></div>
                                   <div class="col-md-10" style="margin-left:20px;"> <?php echo    $commentsTxt;?> </div>
                           </div>
                               <hr style="width:80%;">
                           <?php
                         
                          
                          
                        }
                        }
                        
                        ?>
        
  </div>
  
         </div>
         </div>
                             
                             
                             
                             </div> <br>
                            
                              
                           <?php
                                 }
                               }
                          }else{
       
                            ?>
                <br>
                <div class="row loginPanel" style="width:98%;margin-left:2%;">
                    <div class="row ">
                        <br>
                        <div class="col-sm-2" style="margin-left:2%;">
                          <?php 
                    if(strlen($profile_image)>0){
                    ?>
                      <img src="{{$profile_image}}" alt="" width="90" height="80"
                        style="border-radius: 50%;">
                    <?php
                    }
                    ?>
                        </div>

                        <div class="col-sm-7">
                            <label><?php echo $roww["FullName"];  ?></label><br>
                            <label>Time: <?php echo $roww["DateTime"];  ?></label>
                        </div>
                    </div>
               
         
                    <div class="row">
                        <hr style="width:80%;text-align:left;margin-left:20px;">

                        <div class="col-sm-12" style="justify-content: left;margin-left:2%;">
                            
                            <div class="row">    
                           <div class="col-sm-12" style="justify-content: left;display: flex;margin-left:2%;">
                            <h3 ><?php echo $roww["PostText"];  ?></h3> 
                            </div>
                            <br>
                   
                            </div>
                      
                           
                                 <div class="row">  
                              <div class="col-sm-12" style="justify-content: left;margin-left:2%;">
                            <?php
                            if(empty( $files )==false){
                              foreach ($files as $imgURL) {
                                 
                               $postImgeUrl ="PostImages/".$emailID."/".$imgList."/".$imgURL;
                            
                            ?>
                          
                               <?php 
                    if(strlen($imgURL)>3){
    
                    ?>
              
                      <img src="{{$postImgeUrl}}" alt="" width="265" height="300" style=" border: 2px solid #555;margin-top:5px;">
                       &nbsp;
                    <?php
                    }
                    ?>
                            <?php 
                              }
                            }
                            ?>

                              </div>
                            </div>
                            <hr style="width:90%;text-align:left;margin-left:20px;">
                <div class="row">
                <div class="col-sm-2 col-sm-offset-1">
                    <?php
                         $LikeInfo="";
          $result4 = PostLike::where([['post_id', $post_id],['liker_email',$email_id]])->get();

    if (count($result4)>0) {
                        foreach($result4 as $roww) {
                          $LikeInfo = $roww["like_unlike"];
      
                          
                        }
                        }
                    $likeCount= PostLike::where('post_id','=', $post_id)->get();
                    $likeCcount = $likeCount->count();
                    $linkeCC=0;
                    $showK=FALSE;
                    if ($likeCcount>1000)
                        {
                            $showK=TRUE;
                              $moduleValue=$likeCcount%100;
                              $fristValue=$likeCcount/100;
                              $linkeCC=$fristValu.'.'.$moduleValue;
    
                        }else
                            {
                                 $linkeCC=$likeCcount.'';
                            }
  
                    
                  if($LikeInfo=='Like'){
        
        ?>
               <img src="ProfileImages/icons/likegreen.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');"><label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
               <?php
               if($showK==TRUE){
               ?>
               <label>k</label>
               <?php
               }
               ?>
               
      
        
        <?php
        
        
    }else   if($LikeInfo=='DisLike')
    {
        ?>
        
            <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');">

        
        <?php
        
    }else
    {
        ?>
         <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" width="45" height="45" onclick="LikeFunction('<?php echo $post_id ;?>');">
         <label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
     
           
        
        <?php
        
    }
    
    
             
             ?>
             
             </div>
              <div class="col-sm-4 col-sm-offset-4" style="margin-top:12px;">
                       <?php 
                $collapserCounter=$collapserCounter+1;
                ?>
                <a  data-bs-toggle="collapse"  data-bs-target="#<?php echo $collapserCounter;?>">View comments</a>
            
               </div>
            </div>
            
            <div class="row">
       
           
               <div class="col-md-1"></div>
               <div class="col-md-11">
             
                   
                  
  <div id="<?php echo $collapserCounter;?>" class="collapse" style=" font-size: 18px;">
      
      
            <br>
      <div class="row">
           <div class="col-md-2"><b>Comments:</b></div>
               <div class="col-md-4"> <textarea  style="background-color:white;" name="commentsBox<?php echo $post_id ;?>" rows="4" cols="25" id="commentsBox<?php echo $post_id ;?>" placeholder="add comments here"></textarea></div>
            <div class="col-md-3">     <button type="button" style="width:50%;" onclick="addComments('<?php echo $post_id ;?>');">Post</button></div>
          
      </div>
            <br>
      

                         <div class="row" style="display:none;" id="addComment1<?php echo $post_id ;?>" >
                                                   <hr style="width:80%;">
                               <div class="col-md-1"><img src="{{$profile_image}}" class="img-circle"  width="50" height="50"> </div>
                                           <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullName;?></b> <br>
                                   <label style="margin-left:20px;" id="commentsDateTime<?php echo $post_id ;?>"></label>
                                   
                                   </div>
                           </div>
                               <div class="row"  id="addComment2<?php echo $post_id ;?>" style="display:none;">
                               <div class="col-md-1"></div>
                                   <div class="col-md-10" style="margin-left:20px;" id="addCommentuser<?php echo $post_id ;?>"></div>
                           </div>
        

        
    
        <?php
        
         $result6 = comments_adds::where('post_id', $post_id)->get();

    if (count($result6)>0) {
                        foreach($result6 as $roww) {
                          $commentsTxt = $roww["comments_txt"];
                           $liker_Email = $roww["liker_email"];
                              $comments_date_time= $roww["created_at"];
                           
                           $profile_image_liker="";
                           $fullNameShow="";
                        $result7 = Education::where('email_id', $liker_Email)->get();

                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
                          
      $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                          
                        }
                        }else
                        {
                       $result7 = Individual::where('email_id', $liker_Email)->get();
                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
            $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                          
                        }
                        }else{
                            
                            
                                      $result7 = Organisation::where('email_id', $liker_Email)->get();
                   if (count($result7)>0) {
                        foreach($result7 as $roww) {
                          $profile_image_liker = $roww["profile_picture"];
      
                                $fullNameShow = $roww["first_name"].' '.$roww["second_name"];
                        }
                        }
                            
                        }
                            
                        }

                           ?>
                           
                                 
        
        
        
        
        
        
        
          <hr style="width:80%;">
                           
                           <div class="row">
                               <div class="col-md-1"><img src="ProfileImages/Images/<?php echo $profile_image_liker;?>" class="img-circle"  width="50" height="50"> </div>
                                   <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullNameShow;?></b> <br>
                                   <label style="margin-left:20px;"><?php echo $comments_date_time;?></label>
                                   
                                   </div>
                           </div>
                               <div class="row">
                               <div class="col-md-1"></div>
                                   <div class="col-md-10" style="margin-left:20px;"> <?php echo    $commentsTxt;?> </div>
                           </div>
                               <hr style="width:80%;">
                           <?php
                         
                          
                          
                        }
                        }
                        
                        ?>
        
  </div>
  
         </div>
         </div>
           

                          
                        </div>
                        <br>
                        <br>
                        <br>

                    </div>
                
            </div><br>

 





                  <?php 
                      
                              
                          }
                        }
                    }  
                  ?>





       </div>



    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 110px;overflow-y: auto;">

                    <div class="modal-body">
                        alert 1
                        <br>
                        alert 1
                        <br>
                        alert 2
                        <br>
                        alert 3
                        <br>
                        alert 4
                        <br>
                        alert 5
                        <br>
                        alert 6
                        <br>
                        alert 7
                        <br>
                        alert 8
                        <br>
                        alert 9
                        <br>
                        alert 10
                        <br>
                    </div>
                </div>

            </div>
        </div>
    </div>




    <!-- Modal2 -->
    <div class="modal fade" id="exampleModa2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabe2"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 110px;overflow-y: auto;">

                    <div class="modal-body">
                        alert 1
                        <br>
                        alert 1
                        <br>
                        alert 2
                        <br>
                        alert 3
                        <br>
                        alert 4
                        <br>
                        alert 5
                        <br>
                        alert 6
                        <br>
                        alert 7
                        <br>
                        alert 8
                        <br>
                        alert 9
                        <br>
                        alert 10
                        <br>
                    </div>
                </div>

            </div>
        </div>
    </div>













    <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width:350px;">
                <div class="modal-header" style="text-align: center;">
                    <label><h3><b>Create Post</b></h3></label>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-body">

                        <form method="POST" action="{{route('UploadPostMobile')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                 <div class="col-sm-10">
                                <div class="col-sm-2">
                                    
                   <?php 
                    if(strlen($profile_image)>0){
                    ?>

                     <img src="<?php echo $profile_image;?>" alt="" width="60"
                                        height="60" style="border-radius: 50%;">
                    <?php
                    }
                    ?>
                                    
                                    
                                    
                               
                                </div>
                                <div class="col-sm-5" style="margin-right:1%;">

                                    <label id="post"><?php echo $myFullName; ?></label>

                                </div>
                            </div>
                            </div>

                            <div class="row">


                                <div class="col-md-12" style="margin-left:0px;">
                                    <br>
                                    <textarea class="form-control" id="postboxx" name="postboxx" rows="4"
                                        placeholder="write your post" style=" border: none; outline: none;resize: none;"></textarea>
                                    <input type="hidden" value="<?php echo $email_id;?>" name="postEmailid"
                                        id="postEmailid">
                                    <input type="hidden" value="<?php echo $myFullName ?>" name="fullname" id="fullname">
                                </div>
                            </div>

                            <div class="row" style="margin-top:2px;">

                                <div class="col-sm-12 " style="margin-left:1px;" id="placehere" >
          
                                     <div class="col-sm-12" id="imgUploaderView" style="background-color:#C0C0C0; height: 200px;" onclick="UploadClick();">
                                         <div  class="col-sm-12" style="margin-top:10%;">  <img src="logos/uploadIcon.png"  alt="" width="60" height="60"
                                        id="viewImgPost" style="margin-top:20%;"></div>
                                            <div><b>Upload Photo's</b></div>
                                            
                                     </div>
                                     
                                     
                                     
                                          <div class="col-sm-12"  id="subPanelHolderImg" style="background-color:white; height: 350px;display:none;">
                                           <button type="button" class="close"  aria-label="Close" onclick="clearImages();">
                                             <span aria-hidden="true">&times;</span>
          
                                             </button>
                                             
                                         <div class="col-sm-12"  id="imageAppender" style="background-color:white; height:350px;
  overflow-y: scroll;text-align: left;">
                                                            
                                         </div>
                                            
                                           </div>
      
                                    <br>
                              

                                </div>
                            </div>
                            <div class="row">
                                <br>

                                <div class="col-md-11" style="border-radius: 6px; border: 2px solid black; padding: 0px;margin-left:18px;height:45px;">
                                    <div class="row">

                                        <div class="col-sm-4">
                                            <label style="margin-top:8px;margin-left:4px;" onclick="UploadClick();">Add to your post</label>
                                                     <input type="file" multiple style="display:none;" id="uploadImg" name="uploadImg[]"
                                                onchange="PreviewImage();">
                                                
                                                <input type="file" multiple style="display:none;" id="uploadImg1" name="uploadImg1[]"
                                                onchange="PreviewImage();">
                                             <input type="file" multiple style="display:none;" id="uploadImg2" name="uploadImg2[]"
                                                onchange="PreviewImage();">
                                            <input type="file" multiple style="display:none;" id="uploadImg3" name="uploadImg3[]"
                                                onchange="PreviewImage();">
                                          <input type="file" multiple style="display:none;" id="uploadImg4" name="uploadImg4[]"
                                                onchange="PreviewImage();">
                                                        <input type="file" multiple style="display:none;" id="uploadImg5" name="uploadImg5[]"
                                                onchange="PreviewImage();">
                                       <input type="file" multiple style="display:none;" id="uploadImg6" name="uploadImg6[]"
                                                onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg7" name="uploadImg7[]"
                                                onchange="PreviewImage();">
                                          <input type="file" multiple style="display:none;" id="uploadImg8" name="uploadImg8[]"
                                                onchange="PreviewImage();">


                                            <img src="logos/imgicon.png" alt="" width="20" height="20"
                                                style="margin-top:2px;margin-left:4px;margin-left:25%;" onclick="UploadClick();">
                                            <img src="logos/person.png" alt="" width="20" height="20"
                                                style="margin-top:2px;margin-left:4px;" onclick="UploadClick();">
                                            <img src="logos/smilly.png" alt="" width="20" height="20"
                                                style="margin-top:2px;margin-left:4px;margin-right:2px;" onclick="UploadClick();">
                                        </div>

                                    









                                    </div>
                                </div>
                            </div>


                          
                            <div class="col-md-11">
                                <br>
                                <button type="submit" class="btn btn-secondary"
                                    style="width:110%;"><b>Post</b></button>


                            </div>
                        </form>




                    </div>
                </div>
            </div>
        </div>

    </div>


















    <div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body">
                    <div class="row">
                        <img src="logos//cover.png" width="100%" height="20%">
                    </div><br>
                    <div class="row">
                        <div class="col-sm-2">
                            <a href="" name="profilePage" id="profilePage"> <img src="logos//img.png"
                                    alt="" width="50" height="50" style="border-radius: 50%;"
                                    id="profilepic" name="profilepic"></a>
                        </div>
                        <div class="col-sm-10">
                            <hr style="width:100%;text-align:left;margin-left:0">
                        </div>

                    </div>

                    <div class="row">
                        <br>
                        <div class="col-sm-5">
                            <label id="fullName"></label>
                        </div>
                        <div class="col-sm-7">
                            <label id="location"></label>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-5">
                            <label id="followerCount" name="followerCount">followers: 0k</label>
                        </div>

                    </div>
                    <br>
                    <br>

                    <div class="row">
                        <div class="col-sm-2">
                        </div>
                        <div class="col-sm-5">
                            <input type="hidden" id="email_id" value="notset">
                            <input type="hidden" id="accType" name="accType" value="<?php echo $acountType;?>">
                            <input type="hidden" id="myfullName" name="myfullName" value="<?php echo $myFullName;?>">


                            <button type="button" class="btn btn-success" onclick="postFollow();"
                                id="followButton">Follow</button>
                            <img src="logos//check.png" id="goodFlag" style="width:30px;height:30px;visibility:hidden;">
                        </div>
                        <div class="col-sm-5">
                            <button type="button" class="btn btn-info">Contact</button>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>



<div id="editWorkExperience" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:98%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
              
       </div>
  
      </div>
      <form method="POST" action="updateWorkExperience">
<div class="modal-body">
    
    
    <table class="table  table-fit" >

  <tbody>



     @csrf
    <?php
    
      $email_id = Session::get('emailId');
             $recCounter=0;
      $resultt=  WorkingExperience::where('email_address','=', $email_id)->get();
                  $recordCounter=0;
                        if (count($resultt)>0) {
                            foreach($resultt as $row) {
                                $recCounter=$recCounter+1;
                          
                                ?>     
                                   <tr>
                                <td><?php echo $recCounter;?></td>
                                 <td>Job Title</td>
                                  <td><input type="text" style="width:90px;" id="jobtitle<?php echo $recCounter;?>" name="jobtitle<?php echo $recCounter;?>" value="<?php echo $row['job_title'];?>"></td>
                                  </tr>
                                  
                                <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>Company name</td>
                                   <td><input type="text" style="width:85px;" id="company<?php echo $recCounter;?>" name="company<?php echo $recCounter;?>" value="<?php echo $row['company'];?>"></td>
                                 </tr>
                                 
                                 <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>From year</td>
                                    <td><input type="text" style="width:50px;" id="yearfromWorkExp<?php echo $recCounter;?>" name="yearfromWorkExp<?php echo $recCounter;?>" value="<?php echo $row['from_year'];?>"></td>
                                 </tr>
                                   <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>To year</td>
                                   <td><input type="text" style="width:50px;" id="yeartoWorkExp<?php echo $recCounter;?>"  name="yeartoWorkExp<?php echo $recCounter;?>" value="<?php echo $row['to_year'];?>"></td>
                                      <td><input class="form-check-input" style="margin-left:2px;" type="checkbox" value=""  id="stillWorkingWorkingExp<?php echo $recCounter;?>" value="0"  name="stillWorkingWorkingExp<?php echo $recCounter;?>" onclick="stillWorkingWorkingExp(this.id);"></td>
                                 </tr>
                                 
                                 
                                 
                                 
                                 
                                 <?php    
                                
                                
                            }
                        }
                        
                        if(count($resultt)==0){
                            ?>
                             <tr>
                                  <td>1</td>
                                   <td>Job Title</td>
                                  <td><input  style="width:90px;" type="text" id="jobtitle1" name="jobtitle1" value=""></td>
                               </tr>
                                <tr>
                                  <td>1</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;" type="text" id="company1" name="company1" value=""></td>
                                </tr>
                                 <tr>
                                  <td>1</td>
                                  <td>From year</td>
                                  <td><input  style="width:50px;" type="text" id="yearfromWorkExp1" name="yearfromWorkExp1" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>1</td>
                                  <td>To year</td> 
                                  
                                  <td><input  style="width:50px;" type="text" id="yeartoWorkExp1"  name="yeartoWorkExp1" value=""></td>
                                  <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp1" value="0"  name="stillWorkingWorkingExp1" onclick="stillWorkingWorkingExp(this.id);"></td>
                                   </tr>
                                   
                                 <tr>
                                  <td>2</td>
                                   <td>Job Title</td>
                                  <td><input  style="width:90px;"  type="text" id="jobtitle2" name="jobtitle2" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;" type="text" id="company2" name="company2" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input style="width:50px;" type="text" id="yearfromWorkExp2" name="yearfromWorkExp2" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input style="width:50px;" type="text" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                                 
                                   </tr>
                                   
                                   
                                 <tr>
                                  <td>3</td>
                                   <td>Job Title</td>
                                  <td><input style="width:90px;" type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;" type="text" id="company3" name="company3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input style="width:50px;" type="text" id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input style="width:50px;" type="text" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                                
                                   </tr>
                                   
                     
                            <?php
                        }
                        
                            if(count($resultt)==1){
                            ?>
                     
                     
                                <tr>
                                  <td>2</td>
                                   <td>Job Title</td>
                                  <td><input style="width:90px;" type="text" id="jobtitle2" name="jobtitle2" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;" type="text" id="company2" name="company2" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input style="width:50px;" type="text" id="yearfromWorkExp2" name="yearfromWorkExp2" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input style="width:50px;" type="text" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                                  
                                   </tr>
                                   
                                   
                                 <tr>
                                  <td>3</td>
                                   <td>Job Title</td>
                                  <td><input style="width:90px;" type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;" type="text" id="company3" name="company3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:50px;" id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:50px;" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                                 
                                   </tr>
                     
                     
                     
                     
                     
                     
                            <?php
                        }
                            if(count($resultt)==2){
                            ?>
                        
                                      
                                 <tr>
                                  <td>3</td>
                                   <td>Job Title</td>
                                  <td><input style="width:90px;"  type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Company name</td>
                                  <td><input style="width:85px;"  type="text" id="company3" name="company3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:50px;"   id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:50px;" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                                  
                                   </tr>
                        
                        
                            <?php
                        }
    
    ?>

</tbody>
</table>
    <br>
    <br>
    
    <div class="row"  style="text-align:center;">
        
        <button type="submit" class="btn btn-warning" style="width:20%;" >Update</button>

    </div>

    <br>
    <br>
</div>
</form>
<div class="modal-footer"></div>
               </div>
             </div>





</div>







<div id="GSCCModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:0px;"><br>
               <h5 style="text-align: center ;margin-right:10px;">Followers</h5>
       </div>
  
      </div>
      <div class="modal-body">
       
   <?php
               $emailArray=array();
               $imgUrlArray=array();
               $fullNameArray=array();
               $cityNameArray=array();
                $countryNameArray=array();
                $locationArray=array();
                $type=array();
                   $followInfo=array();
                
                       $email_id = Session::get('emailId');
                        $followUpCount=0;
                        $resultt=  Follower::where('email_id','=', $email_id)->get();
                        
                      $recordCounter=0;
                    
                       if (count($resultt)>0) {
                        foreach($resultt as $row) {
                            $whomeFollowingID = $row["follower_email_id"];
                           
                            
                            
                            $resultIndividual = Individual::where('email_id','=' , $whomeFollowingID)->get();
                             
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                            $recordCounter=$recordCounter+1;
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                            $cityName = $rowInd["city_name"];
                            $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                            array_push($emailArray,$whomeFollowingID);
                             array_push($imgUrlArray,$imgUrl);
                              array_push($fullNameArray,$fullName);
                               array_push($cityNameArray,$cityName);
                               array_push($countryNameArray,$countryName);
                              array_push($locationArray,$location);
                               array_push($type,'Ind');
                              $resultFollower = Follower::where([['follower_email_id','=' , $email_id],['email_id','=' , $whomeFollowingID]])->count();
                              if($resultFollower>0){
                              array_push($followInfo,"true");
                              }else
                              {
                              array_push($followInfo,"false"); 
                              }
                              
                           $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                          
                          
                            if($recordCounter<6){
                               
                    ?>
                         <div class="row" style="width:100%;;text-align:center;" id="rowId<?php  echo $recordCounter?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                          <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"> <img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>"></a>
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLink<?php  echo $recordCounter?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?>(Ind)</b></lable>
                            </a><br>
                             <label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label><br>
                                 <label >Followers(<label id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></label>) </label><br>
                 
                        </div>
                         <div class="col-2">
                             <?php
                               
                             if($resultFollower >0){
                        
                                 ?>
                                       <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">UnFollow</button>
                                 
                                 <?php
                                 
                             }else
                             {
                              
                                ?>   
                                 <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</button>
                                   <?php 
                             }
                             ?>
                             
                             
                      
                 
                        </div>
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>

              
                            
                            <?php
                         
                        }
                            }
                       }
                       
                       
                       
                       
                       //.......................................................................................................................
                        $resultIndividual = Education::where('email_id','=' , $whomeFollowingID)->get();
                         
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                              $recordCounter=$recordCounter+1;
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                            $cityName = $rowInd["city_name"];
                           $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                             array_push($emailArray,$whomeFollowingID);
                             array_push($imgUrlArray,$imgUrl);
                             array_push($fullNameArray,$fullName);
                             array_push($cityNameArray,$cityName);
                             array_push($countryNameArray,$countryName);
                             array_push($locationArray,$location);
                             array_push($type,'Edu');
                             $resultFollower = Follower::where([['follower_email_id','=' , $email_id],['email_id','=' , $whomeFollowingID]])->count();
                              if($resultFollower>0){
                              array_push($followInfo,"true");
                              }else
                              {
                              array_push($followInfo,"false"); 
                              }
                              $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                                     if($recordCounter<6){
                            ?>
                         <div class="row" style="width:100%;;text-align:center;" id="rowId<?php  echo $recordCounter?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                           <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>"></a> 
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLink<?php  echo $recordCounter?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?>(Edu)</b></lable>
                            </a><br>
                             <label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label><br>
                                 <label >Followers(<label id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></label>) </label><br>
                 
                        </div>
                         <div class="col-2">
                             <?php
                              
                             if($resultFollower >0){
                                       
                                 
                                 ?>
                                       <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">UnFollow</button>
                                 
                                 <?php
                                 
                             }else
                             {
                                       
                                ?>   
                                 <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</button>
                                   <?php 
                             }
                             ?>
                             
                             
                      
                 
                        </div>
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>

                            
                            <?php
                                     }
                        }
                       }
                       
                       //..........................................................................................................................................................
                       
                                          $resultIndividual = Organisation::where('email_id','=' , $whomeFollowingID)->get();
                                          
                                       
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                            $recordCounter=$recordCounter+1;
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                            $cityName = $rowInd["city_name"];
                           $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                            array_push($emailArray,$whomeFollowingID);
                             array_push($imgUrlArray,$imgUrl);
                             array_push($fullNameArray,$fullName);
                             array_push($cityNameArray,$cityName);
                             array_push($countryNameArray,$countryName);
                            array_push($locationArray,$location);
                              array_push($type,'Org');
                              
                            $resultFollower = Follower::where([['follower_email_id','=' , $email_id],['email_id','=' , $whomeFollowingID]])->count();
                              if($resultFollower>0){
                              array_push($followInfo,"true");
                              }else
                              {
                              array_push($followInfo,"false"); 
                              }
                           $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                    
                                        if($recordCounter<6){
                       ?>
                     <div class="row" style="width:100%;;text-align:center;" id="rowId<?php  echo $recordCounter?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                         <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>"></a> 
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLink<?php  echo $recordCounter?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?>(Org)</b></lable>
                            </a><br>
                             <label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label><br>
                                 <label >Followers(<label id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></label>) </label><br>
                 
                        </div>
                         <div class="col-2">
                             <?php
                        
                             if($resultFollower >0){
                              
                                 ?>
                                       <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">UnFollow</button>
                                 
                                 <?php
                                 
                             }else
                             {
                               
                                ?>   
                                 <button type="button" class="btn btn-warning"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</button>
                                   <?php 
                             }
                             ?>
                             
                             
                      
                 
                        </div>
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>


           
                            
                            <?php
                         
                        }
                            }
                       }
                       
                       
                       
                       
                       
                        }
                       }
               $recCount=count($emailArray);
              if($recCount%5==0){
                          $recCount=$recCount/5;
               $recCount=(int)$recCount;
               }else{
               $recCount=$recCount/5;
               $recCount=(int)$recCount+1;
               }
               //echo '<pre>'; print_r($emailArray); echo '</pre>';
                //  echo '<pre>'; print_r($imgUrlArray); echo '</pre>';
                //   echo '<pre>'; print_r($fullNameArray); echo '</pre>';
                //   echo '<pre>'; print_r($cityNameArray); echo '</pre>';
                //     echo '<pre>'; print_r($countryNameArray); echo '</pre>';
                //       echo '<pre>'; print_r($locationArray); echo '</pre>';
               //  echo '<pre>'; print_r($followInfo); echo '</pre>';
    ?>
<script>
    var page=0;
    var startRec=5;
    var endRec=5;
    var counterRec=0;
    var emailArray = <?php echo json_encode($emailArray); ?>;
    var imgUrlArray = <?php echo json_encode($imgUrlArray); ?>;
    var fullNameArray = <?php echo json_encode($fullNameArray); ?>;
    var cityNameArray = <?php echo json_encode($cityNameArray); ?>;
    var countryNameArray = <?php echo json_encode($countryNameArray); ?>;
    var locationArray = <?php echo json_encode($locationArray); ?>;
    var type= <?php echo json_encode($type); ?>;
    var followInfo=<?php echo json_encode($followInfo); ?>;
            
      
 function nextEntry(){
       page=page+1;
       startRec=startRec*page;
       startRec=startRec;
       endRec=endRec*page;
       endRec=endRec+5;
       for(var kk=1;kk<6;kk++){
          
            document.getElementById("rowId"+kk).style.display='none';
               
       }
       for(var m=startRec; m<endRec;m++){
           if(emailArray.length>m){
               counterRec=counterRec+1;
               document.getElementById("rowId"+counterRec).style.display='block';
               document.getElementById("ProfileImagee"+counterRec).src='ProfileImages/Images/'+imgUrlArray[m];
               document.getElementById('fullName'+counterRec).innerHTML =fullNameArray[m]+"("+type[m]+")";
               document.getElementById('profileLink'+counterRec).href="{{route('UserProfile')}}?email_ID_Visiter="+emailArray[m]+" & email_ID_User=<?php echo $email_id?>";

              var elements =document.getElementsByName('followBTN'+counterRec);
              
          

               if (elements.length) {
                     elements[0].id=emailArray[m];;
                
                   } 
                   if(followInfo[m]=="true"){
                       document.getElementById(emailArray[m]).innerHTML="UnFollow";
                 
                 }else
                 {
                 
                      document.getElementById(emailArray[m]).innerHTML="Follow";
                          
                 }
               document.getElementById('pageCount').innerHTML =page+1;
          
               
           }
           
       }
               startRec=5;
               endRec=5;
               counterRec=0;
            }
            
              function previousEntry(){
                  page=page-1;
                  startRec=startRec*page;
                  var localpage=0;
                  if(page==0){
                      localpage=1;
                  }else
                  {
                     localpage= page;
                  }
       startRec=startRec;
       endRec=endRec*page;
       endRec=endRec+5;
       for(var kk=1;kk<6;kk++){
          
            document.getElementById("rowId"+kk).style.display='none';
               
       }
       for(var m=startRec; m<endRec;m++){
           if(emailArray.length>m){
               counterRec=counterRec+1;
               document.getElementById("rowId"+counterRec).style.display='block';
               document.getElementById("ProfileImagee"+counterRec).src='ProfileImages/Images/'+imgUrlArray[m];
               document.getElementById('fullName'+counterRec).innerHTML =fullNameArray[m]+"("+type[m]+")";
                document.getElementById('profileLink'+counterRec).href="{{route('UserProfile')}}?email_ID_Visiter="+emailArray[m]+" & email_ID_User=<?php echo $email_id?>";
                 

              var elements =document.getElementsByName('followBTN'+counterRec);

               if (elements.length) {
                     elements[0].id=emailArray[m];;
                   } 
                 
                if(followInfo[m]=="true"){
              
                     document.getElementById(emailArray[m]).innerHTML="UnFollow";
                 }else
                 {
                     document.getElementById(emailArray[m]).innerHTML="Follow";
                 }
                document.getElementById('pageCount').innerHTML =localpage;
           }
           
       }
               startRec=5;
               endRec=5;
               counterRec=0;
            }
</script>
      </div>
      <div class="modal-footer">
    <div class="row" style="text-align:center;margin-right:10px;">
         <div class="col-3">  <button type="button" class="btn btn-warning" style="width:100px;" onclick="previousEntry();">Previous</button></div>
         
         
         <div class="col-4"> 
     <label>Page <label id="pageCount">1</label> Of <?php echo $recCount;?></label>
         </div>
           <div class="col-sm-4"> <button type="button" class="btn btn-warning" style="width:100px;" onclick="nextEntry();">Next</button></div>
    </div>
      </div>
    </div>
  </div>
</div>





<div id="GSCCModalFollowing" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:100%;">
    
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:0px;"><br>
               <h5 style="text-align: center ;margin-right:10px;">Following</h5>
       </div>
  
      </div>
      <div class="modal-body">
    
   <?php
               $emailArray1=array();
               $imgUrlArray1=array();
               $fullNameArray1=array();
               $cityNameArray1=array();
                $countryNameArray1=array();
                $locationArray1=array();
                $type1=array();
  
                $recCount1=0;
                       $email_id = Session::get('emailId');
                        $followUpCount=0;
                        $resultt=  Follower::where('follower_email_id','=', $email_id)->get();
                        
                      $recordCounter1=0;
                    
                       if (count($resultt)>0) {
                        foreach($resultt as $row) {
                            $whomeFollowingID = $row["email_id"];
                           
                            
                            
                            $resultIndividual = Individual::where('email_id','=' , $whomeFollowingID)->get();
                             
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                            $recordCounter1=$recordCounter1+1;
         
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                         
                            $cityName = $rowInd["city_name"];
                            $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                            array_push($emailArray1,$whomeFollowingID);
                            array_push($imgUrlArray1,$imgUrl);
                            array_push($fullNameArray1,$fullName);
                            array_push($cityNameArray1,$cityName);
                            array_push($countryNameArray1,$countryName);
                            array_push($locationArray1,$location);
                            array_push($type1,'Ind');
                   
                          $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                                
                            if($recordCounter1<6){
                               
                    ?>
                         <div class="row" style="width:100%;text-align: center ;" id="rowIdfollowing<?php  echo $recordCounter1;?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                           <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>"><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1;?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Ind)</b></lable>
                            </a><br>
                             <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label><br>
                             <label >Followers(<?php echo $followerCC;?>) </label><br>
                        </div>
              
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>

              
                            
                            <?php
                         
                        }
                            }
                       }
                       
                       
                       
                       
                       //.......................................................................................................................
                        $resultIndividual = Education::where('email_id','=' , $whomeFollowingID)->get();
                         
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                              $recordCounter1=$recordCounter1+1;
                      
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                            $cityName = $rowInd["city_name"];
                           $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                             array_push($emailArray1,$whomeFollowingID);
                             array_push($imgUrlArray1,$imgUrl);
                              array_push($fullNameArray1,$fullName);
                               array_push($cityNameArray1,$cityName);
                               array_push($countryNameArray1,$countryName);
                              array_push($locationArray1,$location);
                               array_push($type1,'Ind');
                            $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                            
                                     if($recordCounter1<6){
                            ?>
                         <div class="row" style="width:100%;text-align: center ;" id="rowIdfollowing<?php  echo $recordCounter1?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Edu)</b></lable>
                            </a><br>
                             <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label><br>
                               <label >Followers(<?php echo $followerCC?>) </label><br>
                 
                        </div>
                     
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>

                            
                            <?php
                                     }
                        }
                       }
                       
                       //..........................................................................................................................................................
                       
                                          $resultIndividual = Organisation::where('email_id','=' , $whomeFollowingID)->get();
                                          
                                       
                          if (count($resultIndividual)>0) {
                            foreach($resultIndividual as $rowInd) {
                            $recordCounter1=$recordCounter1+1;
                                            
                            $imgUrl=$rowInd["profile_picture"];
                            $fullName=$rowInd["first_name"].'  '.$rowInd["second_name"];
                            $cityName = $rowInd["city_name"];
                           $countryName = $rowInd["country_name"];
                            $location =$cityName.','.$countryName;
                            
                       array_push($emailArray1,$whomeFollowingID);
                             array_push($imgUrlArray1,$imgUrl);
                              array_push($fullNameArray1,$fullName);
                               array_push($cityNameArray1,$cityName);
                               array_push($countryNameArray1,$countryName);
                              array_push($locationArray1,$location);
                               array_push($type1,'Ind');
                           $followerCC = Follower::where('email_id','=' , $whomeFollowingID)->count();
                         if($followerCC > 1000)
                          {
                              $firstV = $followerCC/1000;
                              $secondV = round($firstV, 2);
                              $followerCC = $secondV.'k';
                          }
                   
                    
                                        if($recordCounter1<6){
                       ?>
                     <div class="row" style="width:100%;text-align: center ;" id="rowIdfollowing<?php  echo $recordCounter1?>">
                           
                            
                            
                             
    

                        <div class="col-3">
                                         <?php 
                    if(strlen($imgUrl)>0){
                    ?>
                   
                           <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                                style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                                
                    <?php
                    }
                    ?>
                            
                            
                          
                        </div>

                        <div class="col-5">
                            <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1;?>">
                                <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Org)</b></lable>
                            </a><br>
                             <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label><br>
                                <label >Followers(<?php echo $followerCC?>) </label><br>
                 
                        </div>
                     
                         <hr style="width:85%;text-align:left;margin-left:0%;"> 
                    </div>


           
                            
                            <?php
                         
                        }
                            }
                       }
                       
                       
                       
                       
                       
                        }
                       }
               $recCount1=count($emailArray1);

               if($recCount1%5==0){
                          $recCount1=$recCount1/5;
               $recCount1=(int)$recCount1;
               }else{
               $recCount1=$recCount1/5;
               $recCount1=(int)$recCount1+1;
               }
               //echo '<pre>'; print_r($emailArray); echo '</pre>';
                //  echo '<pre>'; print_r($imgUrlArray); echo '</pre>';
                //   echo '<pre>'; print_r($fullNameArray); echo '</pre>';
                //   echo '<pre>'; print_r($cityNameArray); echo '</pre>';
                //     echo '<pre>'; print_r($countryNameArray); echo '</pre>';
                //       echo '<pre>'; print_r($locationArray); echo '</pre>';
               //  echo '<pre>'; print_r($followInfo); echo '</pre>';
    ?>

      </div>
      <div class="modal-footer">
    <div class="row" style="text-align: center ;margin-right:15px;" >
         <div class="col-3">  <button type="button" class="btn btn-warning" style="width:100px;" onclick="previousEntryFollowing();">Previous</button></div>
         
         
         <div class="col-4"> 
     <label>Page <label id="pageCountfollowing">1</label> Of <?php echo $recCount1;?></label>
         </div>
           <div class="col-sm-4"> <button type="button" class="btn btn-warning" style="width:100px;" onclick="nextEntryFollowing();">Next</button></div>
    </div>
      </div>
    </div>
  </div>
</div>





<script>
    var page1=0;
    var startRec1=5;
    var endRec1=5;
    var counterRec1=0;
    var emailArray1 = <?php echo json_encode($emailArray1); ?>;
     var imgUrlArray1 = <?php echo json_encode($imgUrlArray1); ?>;
      var fullNameArray1 = <?php echo json_encode($fullNameArray1); ?>;
        var cityNameArray1 = <?php echo json_encode($cityNameArray1); ?>;
         var countryNameArray1 = <?php echo json_encode($countryNameArray1); ?>;
            var locationArray1 = <?php echo json_encode($locationArray1); ?>;
            var type1= <?php echo json_encode($type1); ?>;
         
            
      
 function nextEntryFollowing(){

     counterRec1=0;
       page1=page1+1;
       startRec1=startRec1*page1;
       startRec1=startRec1;
       endRec1=endRec1*page1;
       endRec1=endRec1+5;
       for(var kk=1;kk<6;kk++){
          
            document.getElementById("rowIdfollowing"+kk).style.display='none';
               
       }

       for(var m=startRec1; m<endRec1;m++){
           if(emailArray1.length>m){

               counterRec1=counterRec1+1;
               document.getElementById("rowIdfollowing"+counterRec1).style.display='block';
            
               document.getElementById("ProfileImageefollowing"+counterRec1).src='ProfileImages/Images/'+imgUrlArray1[m];
               document.getElementById('fullNamefollowing'+counterRec1).innerHTML =fullNameArray1[m]+"("+type1[m]+")";
               document.getElementById('profileLinkfollowing'+counterRec1).href="{{route('UserProfile')}}?email_ID_Visiter="+emailArray1[m]+" & email_ID_User=<?php echo $email_id?>";

              var elements =document.getElementsByName('followBTN'+counterRec1);
              
          

               if (elements.length) {
                     elements[0].id=emailArray1[m];;
                
                   } 
            //       if(followInfo[m]=="true"){
            //           document.getElementById(emailArray1[m]).innerHTML="UnFollow";
                 
            //      }else
            //      {
                 
            //  document.getElementById(emailArray1[m]).innerHTML="Follow";
                          
            //      }
               document.getElementById('pageCountfollowing').innerHTML =page1+1;
          
               
           }
           
       }
               startRec1=5;
               endRec1=5;
               counterRec1=0;
            }
            
              function previousEntryFollowing(){
                  page1=page1-1;
                  startRec1=startRec1*page1;
                  var localpage1=0;
                  if(page1==0){
                      localpage1=1;
                  }else
                  {
                     localpage1= page1;
                  }
       startRec1=startRec1;

       endRec1=endRec1*page1;
       endRec1=endRec1+5;
   
       for(var kk=1;kk<6;kk++){
          
            document.getElementById("rowIdfollowing"+kk).style.display='none';
               
       }
       for(var m=startRec1; m<endRec1;m++){
           if(emailArray1.length>m){
               counterRec1=counterRec1+1;
               document.getElementById("rowIdfollowing"+counterRec1).style.display='block';
               document.getElementById("ProfileImageefollowing"+counterRec1).src='ProfileImages/Images/'+imgUrlArray1[m];
               document.getElementById('fullNamefollowing'+counterRec1).innerHTML =fullNameArray1[m]+"("+type1[m]+")";
                document.getElementById('profileLinkfollowing'+counterRec1).href="{{route('UserProfile')}}?email_ID_Visiter="+emailArray1[m]+" & email_ID_User=<?php echo $email_id?>";
                 

              var elements =document.getElementsByName('followBTN'+counterRec1);

               if (elements.length) {
                     elements[0].id=emailArray1[m];;
                   } 
                 
                // if(followInfo1[m]=="true"){
              
                //      document.getElementById(emailArray1[m]).innerHTML="UnFollow";
                //  }else
                //  {
                //      document.getElementById(emailArray1[m]).innerHTML="Follow";
                //  }
                document.getElementById('pageCountfollowing').innerHTML =localpage1;
           }
           
       }
               startRec1=5;
               endRec1=5;
               counterRec1=0;
            }
</script>





<div id="uploadiconpanel" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
              
       </div>
  
      </div>
<div class="modal-body">
    <div class="row" style="text-align:center;">
        
        <label>add a new profile picture </label>
    </div><br>
        <div class="row" style="text-align:center;">
        
         <img src="{{$profile_image}}" alt="" width="100" height="100"
                        style="border-radius: 50%;" id="updateProfileImage" name="updateProfileImage">
    </div>
     <br>
       <div class="row" style="text-align:center;display:none" id="confirmUploadFromOld"> 
           <div class="col-12"  style="text-align:center;"> <button type="button" class="btn btn-warning" style="width:40%;background-color:green;" onclick="updateProfileImageFromPrevious();">Confirm Upload</button></div>
           <inputy type="hidden" id="imageName"></inputy>
    </div>
     <form method="POST" action="{{route('uploadUpdatedProfile')}}"  enctype="multipart/form-data">
           @csrf
    <div class="row" style="text-align:center;display:none" id="confirmUpload"> 
           <div class="col-12"  style="text-align:center;"> <button type="submit" class="btn btn-warning" style="width:40%;background-color:green;">Confirm Upload</button></div>
    </div>
   
    <br>
    <br>
    <br>
     <div class="row" style="text-align:center;">
        
       <input  style="text-align:center;"  value="Upload"  type="file" accept=".png,.jpg,.jpeg" class="form-control" id="customFile" name ="customFile" onchange="PreviewImagetOnChange();"  />
    </div><br>
    </form>
         <div class="row" style="text-align:center;">
               <div class="col-6">  <button type="button close" data-dismiss="modal" class="btn btn-warning" style="width:60%;background-color:red;">Cancel</button></div>
               <br>
          <div class="col-6" > <button type="button" class="btn btn-warning" style="width:60%;" data-bs-toggle="modal" data-bs-target="#previousImages">Previous Pictures</button></div>
         
      
    </div><br>
    
</div>
               <div class="modal-footer"></div>
               </div>
             </div>





</div>





<div id="previousImages" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:98%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
              
       </div>
  
      </div>
<div class="modal-body">
    <div class="row" style="text-align:center;">
        
        <label>Previous Profiles Pictures </label>
      </div>
      <div class="row">
     <?php
       $email_id = Session::get('emailId');
         $resultIndividual = profile_images::where('email_id','=' , $email_id)->latest()->take(20)->get();

      foreach($resultIndividual as $rowInd) {
                         
                        
                            
         ?>
                            
                       <img src="ProfileImages/Images/<?php echo $rowInd["image_name"];?>" alt="" width="120" height="120"
                        style="border-radius: 50%;margin-left:20px; border: 5px solid #555;"  onclick="selectOldProfileImage('<?php echo $rowInd["image_name"];?>');">             
                            
                            
        <?php
      }
     ?>
     </div>
</div>
<div class="modal-footer"></div>
               </div>
             </div>





</div>









<div id="GSCCModalAddLinksPersonal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
              
       </div>
  
      </div>
<div class="modal-body">
    <div class="row"> <h3 style="text-align: center ;"><b>Social Media Links</b></h3></div>
      <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//facebook.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >facebook</h4></div>
                 <div class="col-sm-8"> <input  style="margin-top:13px;" id="facebookURL" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="showFacebook();">Add Link</button></div>
      </div>
      <hr>
      
     <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//linkdin.png" alt="" width="40" height="40" style="margin-left:13px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >linkedin</h4></div>
                 <div class="col-sm-8"> <input  id="linkdinURL"  style="margin-top:13px;" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="linkdin();">Add Link</button></div>
      </div>
      <hr>
        <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >instagram</h4></div>
                 <div class="col-sm-8"> <input  id="instagramURL" style="margin-top:10px;" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="instagram();">Add Link</button></div>
      </div>
      <hr>
        <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:8px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >youtube</h4></div>
                 <div class="col-sm-8"> <input  id="youtubeURL"  style="margin-top:10px;" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="youtube();">Add Link</button></div>
      </div>
      <hr>
      <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:8px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >github</h4></div>
                 <div class="col-sm-8"> <input id="githubURL" style="margin-top:10px;" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="github();">Add Link</button></div>
      </div>
      <hr>
            <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:8px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >artstation</h4></div>
                 <div class="col-sm-8"> <input id="artstationURL"  style="margin-top:10px;" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="artstation();">Add Link</button></div>
      </div>
      <hr>
       <div class="row" style="text-align: center ;"> 
      <div class="col-sm-2">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:8px;margin-top:6px;"></div>
      <div class="col-sm-7">
          <div class="row">
               <div class="col-sm-4" style="margin-top:10px;"> <h4 >twitter</h4></div>
                 <div class="col-sm-8"> <input id="twitterURL"  style="margin-top:10px;" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url"></div>
          </div>
      </div>
      <div class="col-sm-3"><button type="button" class="btn btn-warning" style="margin-left:10px;margin-top:12px;" onclick="twitter();">Add Link</button></div>
      </div>
      
      
        </div>
               <div class="modal-footer"></div>
               </div>
             </div>



<script>
    function showFacebook(){
        document.getElementById("personalFacebook").style.display = "block";
       document.getElementById("personalFacebookUrl").innerHTML=document.getElementById("facebookURL").value;
       document.getElementById('personalFacebookUrl').href = document.getElementById("facebookURL").value;
       addSocialLinkToDB(document.getElementById("facebookURL").value,"facebook");
    }
    
    
  function linkdin(){
        document.getElementById("personalLinkdin").style.display = "block";
       document.getElementById("personalLinkdinUrl").innerHTML=document.getElementById("linkdinURL").value;
       document.getElementById('personalLinkdinUrl').href = document.getElementById("linkdinURL").value;
       addSocialLinkToDB(document.getElementById("linkdinURL").value,"linkdin");
    }
               
      function instagram(){
        document.getElementById("personalInstagram").style.display = "block";
       document.getElementById("personalInstagramUrl").innerHTML=document.getElementById("instagramURL").value;
       document.getElementById('personalInstagramUrl').href = document.getElementById("instagramURL").value;
       addSocialLinkToDB(document.getElementById("instagramURL").value,"instagram");
    }
         function youtube(){
        document.getElementById("personalYoutube").style.display = "block";
       document.getElementById("personalYoutubeUrl").innerHTML=document.getElementById("youtubeURL").value;
       document.getElementById('personalYoutubeUrl').href = document.getElementById("youtubeURL").value;
       addSocialLinkToDB(document.getElementById("youtubeURL").value,"youtube");
    }
    
     function github(){
        document.getElementById("personalGithub").style.display = "block";
       document.getElementById("personalGithubUrl").innerHTML=document.getElementById("githubURL").value;
       document.getElementById('personalGithubUrl').href = document.getElementById("githubURL").value;
       addSocialLinkToDB(document.getElementById("githubURL").value,"github");
    }
     
      function artstation(){
        document.getElementById("personalArtstation").style.display = "block";
       document.getElementById("personalArtstationUrl").innerHTML=document.getElementById("artstationURL").value;
       document.getElementById('personalArtstationUrl').href = document.getElementById("artstationURL").value;
       addSocialLinkToDB(document.getElementById("artstationURL").value,"artstation");
    }
    
          function twitter(){
        document.getElementById("personaltwiter").style.display = "block";
       document.getElementById("personaltwiterUrl").innerHTML=document.getElementById("twitterURL").value;
       document.getElementById('personaltwiterUrl').href = document.getElementById("twitterURL").value;
       addSocialLinkToDB(document.getElementById("twitterURL").value,"twitter");
    }
        
    function addSocialLinkToDB(url,type){
               $.ajax({
           type:'POST',
           url:"{{ route('addSocialLink.post') }}",
           data:{'urlLink':url,'urlType':type},
          success:function(data){
         
  
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
        
        
    }
    
</script>

</div>



<div id="editDiploma" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog" style="width:95%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   <div class="row" style="text-align: center ;">
       <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;"><br>
              
       </div>
  
      </div>
      
<form method="POST" action="updateDiplomaInfo">
<div class="modal-body">
    
    
    <table class="table">

  <tbody>


     @csrf
    <?php
    
      $email_id = Session::get('emailId');
             $recCounter=0;
      $resultt=  diploma_education::where('email_address','=', $email_id)->get();
                  $recordCounter=0;
                        if (count($resultt)>0) {
                            foreach($resultt as $row) {
                                $recCounter=$recCounter+1;
                          
                                ?>     
                                
                                
                                  <tr>
                                <td><?php echo $recCounter;?></td>
                                 <td>Diploma</td>
                                             <td><input style="width:90px;" type="text" id="dipname<?php echo $recCounter;?>" name="dipname<?php echo $recCounter;?>" value="<?php echo $row['diploma_name'];?>"></td>
                                  </tr>
                                  
                                <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>Institution name</td>
                                               <td><input type="text" style="width:90px;" id="insname<?php echo $recCounter;?>" name="insname<?php echo $recCounter;?>" value="<?php echo $row['Institution_name'];?>"></td>
                                 </tr>
                                 
                                 <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>From year</td>
                                         <td><input type="text" style="width:90px;" id="yearfrom<?php echo $recCounter;?>" name="yearfrom<?php echo $recCounter;?>" value="<?php echo $row['from_year'];?>"></td>
                                 </tr>
                                   <tr>
                                  <td><?php echo $recCounter;?></td>
                                 <td>To year</td>
                        
                                 <td><input type="text" style="width:90px;" id="yearto<?php echo $recCounter;?>"  name="yearto<?php echo $recCounter;?>" value="<?php echo $row['to_year'];?>"></td>
                                 <td><input class="form-check-input" type="checkbox" value=""  id="stillworking<?php echo $recCounter;?>" value="0"  name="stillworking<?php echo $recCounter;?>" onclick="stillWorking(this.id);"></td>
                                 </tr>
                                 
                                 
                
                                 <?php    
                                
                                
                            }
                        }
                      if (count($resultt)==0) {
                        ?>   
                                  <tr>
                                  <td>1</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname1" name="dipname1" value=""></td>
                               </tr>
                                <tr>
                                  <td>1</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname1" name="insname1" value=""></td>
                                </tr>
                                 <tr>
                                  <td>1</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfromWorkExp1" name="yearfromWorkExp1" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>1</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:90px;" id="yeartoWorkExp1"  name="yeartoWorkExp1" value=""></td>
                                 
                                   </tr>
                                   
                                 <tr>
                                  <td>2</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname2" name="dipname2" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname2" name="insname2" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfrom2" name="yearfrom2" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:90px;" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                                 
                                   </tr>
                                   
                                   
                                 <tr>
                                  <td>3</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname3" name="dipname3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>3</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname3" name="insname3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>3</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfrom3" name="yearfrom3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>3</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:90px;" id="yearto3"  name="yearto3" value=""></td>
                                 
                                   </tr>
                                   

                  
                       <?php   
                      }
                        if (count($resultt)==1) {
                        ?>   
                         <tr>
                                  <td>2</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname2" name="dipname2" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>2</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname2" name="insname2" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>2</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfrom2" name="yearfrom2" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>2</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:50px;" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                                  
                                   </tr>
                                   
                                   
                                 <tr>
                                  <td>3</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname3" name="dipname3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>3</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname3" name="insname3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>3</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfrom3" name="yearfrom3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>3</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:90px;" id="yearto3"  name="yearto3" value=""></td>
                                
                                   </tr>  
                       <?php   
                      }
                         if (count($resultt)==2) {
                        ?>   
                                <tr>
                                  <td>3</td>
                                   <td>Diploma</td>
                                  <td><input type="text" style="width:90px;" id="dipname3" name="dipname3" value=""></td>
                                 </tr>
                                  <tr>
                                  <td>3</td>
                                  <td>Institution name</td>
                                  <td><input type="text" style="width:90px;" id="insname3" name="insname3" value=""></td>
                                  </tr>
                                 <tr>
                                  <td>3</td>
                                  <td>From year</td>
                                  <td><input type="text" style="width:90px;" id="yearfrom3" name="yearfrom3" value=""></td>
                                  </tr>
                                   <tr>
                                  <td>3</td>
                                  <td>To year</td> 
                                  
                                  <td><input type="text" style="width:90px;" id="yearto3"  name="yearto3" value=""></td>
                                 
                                   </tr>    
                       <?php   
                      }
    ?>

</tbody>
</table>
    <br>
    <br>
    
    <div class="row"  style="text-align:center;">
        
        <button type="submit" class="btn btn-warning" style="width:20%;" >Update</button>

    </div>

    <br>
    <br>
</div>
</form>
<div class="modal-footer"></div>
               </div>
             </div>





</div>

</body>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" src="js//url.js"></script>

<script>
   var count = 0;
       $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    
    
        function updateProfileImageFromPrevious(){
        var imageName= document.getElementById('imageName').value;
          document.getElementById("original_profile_image").src = "ProfileImages/Images/"+imageName;
    
    
    window.location = "{{ route('UpdateProfileImageFromOldImages.get') }}?imageName="+imageName;
        
      
        
        
        
        
        
        
    }  
    
    
function PreviewImagetOnChange() {
        var fileName = document.getElementById('customFile').value;
   document.getElementById('confirmUploadFromOld').style.display="none";
      
  if(fileName.includes(".png") || fileName.includes(".jpg") || fileName.includes(".jpeg")){
   var oFReader = new FileReader();
     oFReader.readAsDataURL(document.getElementById("customFile").files[0]);

        oFReader.onload = function (oFREvent) {
            document.getElementById("updateProfileImage").src = oFREvent.target.result;

      };
      }else
      {
        document.getElementById('customFile').value=null;
      }
        
        document.getElementById('confirmUpload').style.display="block";
     
};
    
        function stillWorkingWorkingExp(id){
       
            if(id=='stillWorkingWorkingExp1'){
            document.getElementById("stillWorkingWorkingExp2").checked = false;
            document.getElementById("stillWorkingWorkingExp3").checked = false;
             if(document.getElementById("stillWorkingWorkingExp1").checked ==false){
             document.getElementById("yeartoWorkExp1").style.display = 'block';
              document.getElementById("stillWorkingWorkingExp1").value=0;
             }else{
            document.getElementById("yeartoWorkExp1").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp1").value=1;
             }
            document.getElementById("yeartoWorkExp2").style.display = 'block';
            document.getElementById("yeartoWorkExp3").style.display = 'block';
            }
           if(id=='stillWorkingWorkingExp2'){
            document.getElementById("stillWorkingWorkingExp1").checked = false;
            document.getElementById("stillWorkingWorkingExp3").checked = false;
             if(document.getElementById("stillWorkingWorkingExp2").checked ==false){
             document.getElementById("yeartoWorkExp2").style.display = 'block';
                 document.getElementById("stillWorkingWorkingExp2").value=0;
             }else{
            document.getElementById("yeartoWorkExp2").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp2").value=1;
             }
         
            document.getElementById("yeartoWorkExp1").style.display = 'block';
            document.getElementById("yeartoWorkExp3").style.display = 'block';
            
            }
            if(id=='stillWorkingWorkingExp3'){
            document.getElementById("stillWorkingWorkingExp1").checked = false;
            document.getElementById("stillWorkingWorkingExp2").checked = false;
       
              if(document.getElementById("stillWorkingWorkingExp3").checked ==false){
             document.getElementById("yeartoWorkExp3").style.display = 'block';
                          document.getElementById("stillWorkingWorkingExp3").value=0;
             }else{
            document.getElementById("yeartoWorkExp3").style.display = 'none';
              document.getElementById("stillWorkingWorkingExp3").value=1;
             }
             document.getElementById("yeartoWorkExp1").style.display = 'block';
            document.getElementById("yeartoWorkExp2").style.display = 'block';
            }
            
        }
        function selectOldProfileImage(image_name){
        
         document.getElementById("updateProfileImage").src = "ProfileImages/Images/"+image_name;
         document.getElementById('confirmUploadFromOld').style.display="block";
         document.getElementById("closePreviousImages").click();
                  document.getElementById('imageName').value=image_name;
                  
                   $('#previousImages').modal('hide');
         
    }
    
    
    
    
    
    
    
        function UploadClick(){
             
            
             var len=  document.getElementById("uploadImg").files.length;
      if(len==0){
         
           document.getElementById('uploadImg').click(); 
      }else 
      {
                   
         len=  document.getElementById("uploadImg1").files.length;
         if(len==0){
                 document.getElementById('uploadImg1').click();  
         }else
         {
            len=  document.getElementById("uploadImg2").files.length; 
            if(len==0){
                 document.getElementById('uploadImg2').click();  
                }else
                {
                    len=  document.getElementById("uploadImg3").files.length; 
                    if(len==0){
                 document.getElementById('uploadImg3').click();  
                             }else
                             {
                                     len=  document.getElementById("uploadImg4").files.length; 
                                      if(len==0){
                 document.getElementById('uploadImg4').click();  
                                               }else{
                                                        len=  document.getElementById("uploadImg5").files.length; 
                                                                   if(len==0){
                 document.getElementById('uploadImg5').click(); 
                                                                   }else
                                                                   {
                                                                       len=  document.getElementById("uploadImg6").files.length;
                                                                                                               if(len==0){
                                                                               document.getElementById('uploadImg6').click(); 
                                                                                                               }else
                                                                                                               {
                                                                                      len=  document.getElementById("uploadImg7").files.length;
                                                                                      if(len==0){
                 document.getElementById('uploadImg7').click(); 
                                                                                      }else
                                                                                      {
                                                                                           len=  document.getElementById("uploadImg8").files.length; 
                                                                                           
                                                                                                                               if(len==0){
                 document.getElementById('uploadImg8').click(); 
                                                                                                                               }
                                                                                          
                                                                                      }
                                                                                                               }
                                                                       
                                                                   }
                                               }
                             }
                }
         }
          
      }
        }
        
            function PreviewImage() {
       
$('#imageAppender').empty();
    document.getElementById("subPanelHolderImg").style.display = "block";

          var element = document.getElementById("imgUploaderView");
        element.style.display = "none";
        count = count + 1;
        
        var oFReader = new FileReader();
        
         var imageFiles = document.getElementById("uploadImg"),
    filesLength = imageFiles.files.length;

    for (var i = 0; i < filesLength; i++) {
   
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
               
                elem.setAttribute("height", "110");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
                
               
    }
      imageFiles = document.getElementById("uploadImg1");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
              imageFiles = document.getElementById("uploadImg2");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
              imageFiles = document.getElementById("uploadImg4");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
                   imageFiles = document.getElementById("uploadImg5");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
   
              imageFiles = document.getElementById("uploadImg6");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
              imageFiles = document.getElementById("uploadImg7");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
                imageFiles = document.getElementById("uploadImg8");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "130");
                elem.setAttribute("width", "240");
                elem.setAttribute("alt", "Flower");
 
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
      
    
        
       
             //  document.getElementById("placehere").appendChild( document.getElementById("imageAppender"));

        

        
        // var file_data = $('#uploadImg').prop('files')[0];
        // var form_data = new FormData();
        // form_data.append('uploadImg', file_data);
        
        // $.ajax({
        //     headers: {
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     },
        //     url: '/UploadPostImg', // <-- point to server-side PHP script 
        //     dataType: 'text', // <-- what to expect back from the PHP script, if anything
        //     cache: false,
        //     contentType: false,
        //     processData: false,
        //     data: form_data,
        //     type: 'post',
        //     success: function (php_script_response) {

        //     }
        // });     
    };
    
    function clearImages(){
      // var element = document.getElementById("imgUploaderView");
        //element.style.display = "block";
        
        
        
        
        
            var element = document.getElementById("subPanelHolderImg");
            
   
$('#imageAppender').empty();
document.getElementById('uploadImg').value = "";
document.getElementById('uploadImg1').value = "";
document.getElementById('uploadImg2').value = "";
document.getElementById('uploadImg3').value = "";
document.getElementById('uploadImg4').value = "";
document.getElementById('uploadImg5').value = "";
document.getElementById('uploadImg6').value = "";
document.getElementById('uploadImg7').value = "";
document.getElementById('uploadImg8').value = "";
        element.style.display = "none";
        
          var element = document.getElementById("imgUploaderView");
        element.style.display = "block";
   
}
    function showPopup(img, fullName, location, emailID, followerCount) {

            document.getElementById("followerCount").innerHTML = followerCount + " followers";
            document.getElementById("followButton").innerHTML = "Follow";
            var x = document.getElementById('goodFlag');
            x.style.visibility = 'hidden';
            document.getElementById("email_id").value = emailID;
            document.getElementById("profilepic").src = "ProfileImages/Images/" + img;
            document.getElementById("fullName").innerHTML = fullName;
            document.getElementById("location").innerHTML = location;
            var followerEmailId = document.getElementById("userEmail").value;

            $("#exampleModal3").modal();



            document.getElementById("profilePage").href = "/UserProfile?email_ID_User=" + emailID;


            var objXMLHttpRequest = new XMLHttpRequest();
            objXMLHttpRequest.onreadystatechange = function () {
                if (objXMLHttpRequest.readyState === 4) {
                    if (objXMLHttpRequest.status === 200) {

                        //   alert(objXMLHttpRequest.responseText);
                        if (objXMLHttpRequest.responseText == 'yes') {
                            document.getElementById("followButton").innerHTML = "unfollow";
                            var x = document.getElementById('goodFlag');
                            x.style.visibility = 'visible';
                        }

                    } else {

                        if (objXMLHttpRequest.status == 500) {


                        }

                    }
                }
            }
            objXMLHttpRequest.open('GET', '/CheckFollower?emailID=' + emailID + '&followerEmail=' +
                followerEmailId);
            objXMLHttpRequest.send();

        }



        function postFollow() {

            var emailID = document.getElementById("email_id").value;
            var buttonTxt = document.getElementById("followButton").innerHTML;
            var followerEmailID = document.getElementById("userEmail").value;
            var accType = document.getElementById("accType").value;
            var fullName = document.getElementById("myfullName").value;


            let length = followerEmailID.length;
            if (length == 0) {
                window.location.href = "/";
            }

            if (buttonTxt == 'Follow') {
                var objXMLHttpRequest = new XMLHttpRequest();
                objXMLHttpRequest.onreadystatechange = function () {
                    if (objXMLHttpRequest.readyState === 4) {
                        if (objXMLHttpRequest.status === 200) {
                            document.getElementById("followButton").innerHTML = "unfollow";


                            var x = document.getElementById('goodFlag');

                            x.style.visibility = 'visible';
                            // alert(objXMLHttpRequest.responseText);
                        } else {

                            if (objXMLHttpRequest.status == 500) {


                            }

                        }
                    }
                }
                objXMLHttpRequest.open('GET', '/FollowsAddToDb?emailID=' + emailID + '&followerEmailId=' +
                    followerEmailID);
                objXMLHttpRequest.send();
            } else {





                var objXMLHttpRequest = new XMLHttpRequest();
                objXMLHttpRequest.onreadystatechange = function () {
                    if (objXMLHttpRequest.readyState === 4) {
                        if (objXMLHttpRequest.status === 200) {
                            document.getElementById("followButton").innerHTML = "Follow";


                            var x = document.getElementById('goodFlag');

                            x.style.visibility = 'hidden';
                        } else {

                            if (objXMLHttpRequest.status == 500) {


                            }

                        }
                    }
                }
                objXMLHttpRequest.open('GET', '/UnFollowsAddToDb?emailID=' + emailID + '&followerEmailId=' +
                    followerEmailID);
                objXMLHttpRequest.send();

            }
            window.location.href = "/home";

        }
    </script>
<script>





    $(document).ready(function () {

        $('#search_data').autocomplete({
            source: "{{ route('searchResult.get') }}",
            minLength: 1,
            select: function (event, ui) {
                $('#search_data').val(ui.item.value);
            }
        }).data('ui-autocomplete')._renderItem = function (ul, item) {
            return $("<li class='ui-autocomplete-row'></li>")
            .data("item.autocomplete", item)
            .append(item.label)
             
            .appendTo(ul);
        };

    });
</script>

<script>




    


        function addFollows(personEmail){
var valueShow=document.getElementById('followLink'+personEmail).innerHTML;


if(valueShow=='<b>Follow</b>'){
              $.ajax({
           type:'POST',
           url:"{{ route('addFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){
              document.getElementById('followLink'+personEmail).innerHTML ='<b>UnFollow</b>';
                    var countt=   document.getElementById('countFollow'+personEmail).innerHTML;
                    if(countt.includes("k")){
                        
                    }else
                    {
                        var d = parseInt(countt);
                        d=d+1;
                          document.getElementById('countFollow'+personEmail).innerHTML=d+'';
                   
                    }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
}else if(valueShow=='<b>UnFollow</b>'){
               $.ajax({
           type:'POST',
           url:"{{ route('addUnFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){
              document.getElementById('followLink'+personEmail).innerHTML ='<b>Follow</b>';
                    var countt=   document.getElementById('countFollow'+personEmail).innerHTML;
                    if(countt.includes("k")){
                        
                    }else
                    {
                        var d = parseInt(countt);
                        d=d-1;
                          document.getElementById('countFollow'+personEmail).innerHTML=d+'';
                   
                    }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
}
        }
            
        function addComments(postID){
 
                var email_id=document.getElementById("postEmailid").value ;
        var commentsTxt=document.getElementById("commentsBox"+postID).value ;
      
        document.getElementById("commentsBox"+postID).value='';
                      document.getElementById("addCommentuser"+postID).innerHTML= commentsTxt;
                     
             
                      var dateTimee = '<?php echo date("d-m-y h:i:s"); ?>';
                         
        $.ajax({
          type:'POST',
          url:"{{ route('AddingComments.post') }}",
          data:{'email_id':email_id,'commentsTxt':commentsTxt,'post_id':postID},
          success:function(data){
      
               
              if(data=='done'){
                
                      document.getElementById("addComment1"+postID).style.display = "block";
                      document.getElementById("addComment2"+postID).style.display = "block";
                     document.getElementById("commentsDateTime"+postID).innerHTML  =dateTimee;

              }
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    }
    
           function LikeFunction(postID){
        var email_id=document.getElementById("postEmailid").value ;
        var post_liker_email_id=document.getElementById("postEmailid").value ;
      
        
        $.ajax({
           type:'POST',
           url:"{{ route('LikePost.post') }}",
           data:{'email_id':email_id, 'postID':postID},
          success:function(data){
         
               
               if(data=='done'){
                   document.getElementById("likeButton"+postID).src = "ProfileImages/icons/likegreen.png";
                   
                      var countt=document.getElementById("likeCounting"+postID).textContent;
                      if(countt.length==0){
                          countt="1";
                      }else
                      {
                           var b = parseInt(countt);
                           b=b+1;
                          countt=b+""; 
                      }
                   document.getElementById("likeCounting"+postID).textContent=countt;
   
               }
               if(data=='unlike'){
                   
                    document.getElementById("likeButton"+postID).src = "ProfileImages/icons/like.png";
                   
                      var countt=document.getElementById("likeCounting"+postID).textContent;
                      if(countt.length==0){
                          countt="1";
                      }else
                      {
                           var b = parseInt(countt);
                           b=b-1;
                          countt=b+""; 
                      }
                   document.getElementById("likeCounting"+postID).textContent=countt;
               }
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
        

    }


   function addFollowsForFollowerss(personEmail){
  
var valueShow=document.getElementById(personEmail).innerHTML;



if(valueShow=='Follow'){
              $.ajax({
           type:'POST',
           url:"{{ route('addFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){

              document.getElementById(personEmail).innerHTML ='UnFollow';
              
                 var counted= document.getElementById('follwerCounting'+personEmail).innerHTML;
                
                 if (counted.indexOf("k") === -1){
                  var b = parseInt(counted);
                  b=b+1;
               document.getElementById('follwerCounting'+personEmail).innerHTML=b;
               
               
               counted=document.getElementById('FollowerCountLoginUsers').innerHTML;
         
            let index = emailArray.indexOf(personEmail);
         
             followInfo[index] = "true";
    
              if (counted.indexOf("k") === -1){
                  var b = parseInt(counted);
                  b=b+1;
                  document.getElementById('FollowerCountLoginUsers').innerHTML=b;
        
                  
              }
             
        
                  
              }
                
              
              
                    // var countt=   document.getElementById('countFollow'+personEmail).innerHTML;
                    // if(countt.includes("k")){
                        
                    // }else
                    // {
                    //     var d = parseInt(countt);
                    //     d=d+1;
                    //       document.getElementById('countFollow'+personEmail).innerHTML=d+'';
                   
                    // }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
}else if(valueShow=='UnFollow'){
               $.ajax({
           type:'POST',
           url:"{{ route('addUnFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){
              document.getElementById(personEmail).innerHTML ='Follow';
                    var countt=   document.getElementById(personEmail).innerHTML;
                    
                    
                    
                                     var counted= document.getElementById('follwerCounting'+personEmail).innerHTML;
                 if (counted.indexOf("k") === -1){
                  var b = parseInt(counted);
                  b=b-1;
               document.getElementById('follwerCounting'+personEmail).innerHTML=b;  
                    
                    
                    
                    
                    
             counted=document.getElementById('FollowerCountLoginUsers').innerHTML;
             
                   let index = emailArray.indexOf(personEmail);
         
             followInfo[index] = "false";
              if (counted.indexOf("k") === -1){
                  var b = parseInt(counted);
                  b=b-1;
                  document.getElementById('FollowerCountLoginUsers').innerHTML=b;
        
                  
              }
    
        
                  
              }
                    // if(countt.includes("k")){
                        
                    // }else
                    // {
                    //     var d = parseInt(countt);
                    //     d=d-1;
                    //       document.getElementById('countFollow'+personEmail).innerHTML=d+'';
                   
                    // }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
}
        }
        
  

                
    function deleteSocialMediaLink(rowid){
        
        document.getElementById(rowid).style.display = "none";
        if(rowid=='personalFacebook'){
          sendReqToDelete('facebook');
        }
       if(rowid=='personalLinkdin'){
          sendReqToDelete('linkdin');
        }
        if(rowid=='personalInstagram'){
          sendReqToDelete('instagram');
        }
        if(rowid=='personalYoutube'){
          sendReqToDelete('youtube');
        }
       if(rowid=='personalGithub'){
          sendReqToDelete('github');
        }
      if(rowid=='personalArtstation'){
          sendReqToDelete('artstation');
        }
        
              if(rowid=='personaltwiter'){
          sendReqToDelete('twitter');
        }
    }
    function sendReqToDelete(type){
         $.ajax({
           type:'POST',
           url:"{{ route('deleteLink.post') }}",
           data:{'linkType':type},
          success:function(response){
       

     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    }
    
                 function stillWorking(id){
       
            if(id=='stillworking1'){
            document.getElementById("stillworking2").checked = false;
            document.getElementById("stillworking3").checked = false;
             if(document.getElementById("stillworking1").checked ==false){
             document.getElementById("yearto1").style.display = 'block';
              document.getElementById("stillworking1").value=0;
             }else{
            document.getElementById("yearto1").style.display = 'none';
            document.getElementById("stillworking1").value=1;
             }
            document.getElementById("yearto2").style.display = 'block';
            document.getElementById("yearto3").style.display = 'block';
            }
           if(id=='stillworking2'){
            document.getElementById("stillworking1").checked = false;
            document.getElementById("stillworking3").checked = false;
             if(document.getElementById("stillworking2").checked ==false){
             document.getElementById("yearto2").style.display = 'block';
                 document.getElementById("stillworking2").value=0;
             }else{
            document.getElementById("yearto2").style.display = 'none';
            document.getElementById("stillworking2").value=1;
             }
         
            document.getElementById("yearto1").style.display = 'block';
            document.getElementById("yearto3").style.display = 'block';
            
            }
            if(id=='stillworking3'){
            document.getElementById("stillworking1").checked = false;
            document.getElementById("stillworking2").checked = false;
       
              if(document.getElementById("stillworking3").checked ==false){
             document.getElementById("yearto3").style.display = 'block';
                          document.getElementById("stillworking3").value=0;
             }else{
            document.getElementById("yearto3").style.display = 'none';
              document.getElementById("stillworking3").value=1;
             }
             document.getElementById("yearto1").style.display = 'block';
            document.getElementById("yearto2").style.display = 'block';
            }
            
        }
</script>
 @include('mobile/SetActiveMobile')
</html>