<?php
  session_start();
  function isMobile() {
      return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
  }
  
  $isMobile="false";
  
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
    <script src="/path/to/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

  </head>
  <script>
    var isScroll=false;
        window.addEventListener("wheel", event => {
     if(isScroll==true){
         return;
     }
            if (event.deltaY < 0)
     {
      console.log('scrolling up');
    
       document.getElementById('iam').scrollTop -= 30;
     }
     else if (event.deltaY > 0)
     {
      console.log('scrolling down');
         document.getElementById('iam').scrollTop += 30;
     }
            
            
    
    });
    
    function mouseEnter(){
    isScroll=true;
    }
    function mouseOut(){
        isScroll=false;
    }
    
    
    
    function clickOnJobViewPage(){
    var jobPosted="<?php echo $viewJobPost;?>";
    if(jobPosted=='yes'){
    
        document.getElementById("viewJobPageWithFilter").click();
    } 
    }
  </script>
  <body onscroll="scrolling();"  onload="clickOnJobViewPage()">
    <input type="hidden" value="<?php echo $email_id?>" id="userEmail">
    <?php
      if($acountType=="org")
      {
        
      ?>
    @include('homedesktopheaderorg')
    <?php 
      }else
      {
             ?>
    @include('homedesktopheader')
    <?php 
      }
      
      ?>
    <div class="container-fluid">
      <div class="row row-with-left-sidebar">
        <?php 
          if($acountType=="personal")
          {
               
              ?>
        <div class="col-md-3 left-col">      
          <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">

            <div>
              <?php 
                if(strlen($profile_image)>0){
                ?>
    
              <div class="profile-avatar-box">
                <div class="img-box">                      
                  <img class="edit-icon" src="logos/camera.png" title="Change Profile Image" alt="" data-bs-toggle="modal" data-bs-target="#uploadiconpanel">
                  <img class="user-img" src="{{$profile_image}}" id="original_profile_image" alt="user image...">
                </div>
                <div class="user-info-box">
                  <h4 class="fw-bold mb-1"><?php echo $fullName; ?></h4>
                  <p class="mb-0 text-mini"><?php echo $statusDes; ?></p>
                  <p class="mb-0 text-mini"><?php echo $cityCountryName;?></p>
                </div>
              </div>

              <?php
                }
                ?>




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

                <div class="square-small-boxes mt-4 mx-auto">
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/followers.png" alt="img"></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal">Followers<span class="count"><?php echo $followUpCount;?></span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/following.png" alt="img"></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing">Following<span class="count" id="FollowerCountLoginUsers"><?php echo $followingCount;?></span></a></div>
                  </div>

                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/groups.png" alt="img"></div>
                      <a href="#">Groups<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/3.png" alt="img"></div>
                      <a href="#">Exams<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/students.png" alt="img"></div>
                      <a href="#">Interviews<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/interest.png" alt="img"></div>  
                      <a href="#">Interests<span class="count">-</span></a>
                    </div>
                  </div>
                </div>
              

              <div class="mt-3 border border-light p-3 rounded">
                <?php
                  if(strlen($exp1)>15){
                      ?>
                <p class="mb-0"><?php echo $exp1;?></p>
                <?php
                  }
                  
                  if(strlen($exp2)>15){
                    ?>
                <p class="mb-0"><?php echo $exp2;?></p>
                <?php
                  }
                    if(strlen($exp3)>15){
                    ?>
                <p class="mb-0"><?php echo $exp3;?></p>
                <?php
                  }
                  ?>
              </div>

              <div class="add-edit-tile mt-3">
                <div class="icon-box">
                  <img src="ProfileImages/icons/addsocaillink.png" title="Edit" width="50" height="50">
                </div>
                <div class="title-box">
                  <a href="#" data-bs-toggle="modal" data-bs-target="#editWorkExperience"  style="font-size: 16px;"><b>Edit Work Experience</b></a>
                </div>
              </div>

              <div class="add-edit-tile mt-2">
                <div class="icon-box">
                  <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50">
                </div>
                <div class="title-box">
                  <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a>
                </div>
              </div>

              <div class="add-edit-tile mt-2">
                <div class="icon-box">
                  <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50">
                </div>
                <div class="title-box">
                  <a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit Education</b></a>
                </div>
              </div>

              
            </div>

            <div class="loginPanel">
              
              <?php
                $urlLink="";
                  $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                    foreach($resultt as $row) {
                          $urlLink= $row["url_link"];
                    }
                    if(strlen($urlLink)>0){
                    ?>
              <div class="row" id="personalFacebook">
                <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personalFacebook" style="display: none;">
                <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" id="personalFacebookUrl" style="word-wrap:break-word;" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personalLinkdin" style="display: none;">
                <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row"  id="personalInstagram" style="display: none;">
                <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personalYoutube" style="display: none;">
                <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personalGithub" style="display: none;">
                <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personalArtstation" style="display: none;">
                <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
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
                <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }else
                {
                  ?>
              <div class="row" id="personaltwiter" style="display: none;">
                <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                  <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
              </div>
              <?php
                }
                ?>
                
            </div>

            <div class="mt-3 border border-light rounded p-3">
              
              <div class="row">
                <?php
                  if(strlen($dip1)>15){
                      ?>
                <label><?php echo $dip1;?></label>  
                <?php
                  }
                  
                  if(strlen($dip2)>15){
                    ?>
                <label><?php echo $dip2;?></label> 
                <?php
                  }
                    if(strlen($dip3)>15){
                    ?>
                <label><?php echo $dip3;?></label>
                <?php
                  }
                  ?>
              </div>
               
            </div>
            
            <div class="mt-3 pt-3 rounded bg-white">
              <h4 class="fw-bold mb-4 px-3">Recent Job Offers</h4>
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

                <div class="profile-avatar-box align-items-start mb-2">
                  <div class="img-box">
                    <img class="user-img" src="ProfileImages/jobs/<?php echo $posted_person_email;?>/<?php echo $img_profile_name?>" alt="" name="original_profile_image" id="original_profile_image" style="border-radius: 50%;">
                  </div>
                  <div class="user-info-box">
                    <h6 class="fw-bold mb-0 text-capitalize">
                      <a class="no-decoration text-primary d-block mb-2 text-primary" href="javascript:void(0)"><?php echo $job_name;?></a>
                      <div class="text-mini"><?php echo $city_name;?>,<?php echo $country_name;?></div>
                    </h6>
                    <p class="mb-0 text-mini"><?php echo $salary;?>$ <?php echo $mode;?></p>
                    <p class="mb-0 text-mini text-end">
                      <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);" style="color:blue"><?php echo $days_between;?> days ago</a>
                    </p>
                  </div>
                </div>
              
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
        <div class="col-md-3 left-col">
          
          <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
          <div>

              <div class="profile-avatar-box">
                <div class="img-box">
                  <?php 
                    if(strlen($profile_image)>0){
                    ?>
                  
                    <img class="edit-icon" src="logos/camera.png" title="Change Profile Image" alt="" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                    <img class="user-img" src="{{$profile_image}}" id="original_profile_image" alt="user image..."></img>
                  
                  <?php
                    }
                    ?>
                </div>
                <div class="user-info-box">
                  <h4 class="fw-bold mb-1"><?php echo $fullName; ?></h4>
                  <p class="mb-0 text-mini"><?php echo $cityCountryName;?></p>
                </div>
              </div>
              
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

                <div class="square-small-boxes mt-4 mx-auto">
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/followers.png" alt="img" /></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal">Followers<span class="count"><?php echo $followUpCount;?></span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/following.png" alt="img" /></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" >Following<span class="count" id="FollowerCountLoginUsers"><?php echo $followingCount;?></span></a></div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/employees.png" alt="img" /></div>
                      <a href="#">Employees<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/programs.png" alt="img" /></div>
                      <a href="#">Programs<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/students.png" alt="img" /></div>
                      <a href="#">Students<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/groups.png" alt="img" /></div>  
                      <a href="#">Internship Groups<span class="count">-</span></a>
                    </div>
                  </div>
                </div>

                <div class="add-edit-tile mt-4">
                  <div class="icon-box">
                    <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ></img>
                  </div>
                  <div class="title-box">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a>
                  </div>
                </div>
                <!-- Hidden elements -->
                <div>
                    <?php
                      $urlLink="";
                        $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                          foreach($resultt as $row) {
                                $urlLink= $row["url_link"];
                          }
                          if(strlen($urlLink)>0){
                          ?>
                    <div class="row" id="personalFacebook">
                      <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalFacebook" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalLinkdin" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row"  id="personalInstagram" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalYoutube" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalGithub" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalArtstation" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personaltwiter" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }
                      ?>
                </div>
                <!-- Hidden Elements End -->

                <div class="add-edit-tile mt-2">
                  <div class="icon-box">
                    <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ></img>
                  </div>
                  <div class="title-box">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit Education</b></a>
                  </div>
                </div>
                <!-- Hidden elements -->
                <div>
                  <?php
                    if(strlen($dip1)>15){
                        ?>
                  <label><?php echo $dip1;?></label>  
                  <?php
                    }
                    
                    if(strlen($dip2)>15){
                      ?>
                  <label><?php echo $dip2;?></label> 
                  <?php
                    }
                      if(strlen($dip3)>15){
                      ?>
                  <label><?php echo $dip3;?></label>
                  <?php
                    }
                  ?>
                </div>
                <!-- Hidden elements End-->
            </div>
            <!-- <div class="row" style="text-align: center ; background-color:white;height:710px;">
              <?php 
                if(strlen($profile_image)>0){
                ?>
              <div>
                <img style="position: relative;top: 20px; left: 75px;" src="logos/camera.png" title="Change Profile Image" alt="" width="20" height="20"
                  style="border-radius: 50%;" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                <img src="{{$profile_image}}" alt="" width="90" height="80"
                  style="border-radius: 50%;" id="original_profile_image"></img>
              </div>
              <?php
                }
                ?>
              
              <label><?php echo $entreprise_name; ?></label>
              
              <label><?php echo $cityCountryName;?></label>
              
              <a href="<?php echo $entreprise_web_url;?>" style="color:blue;" target="_blank"><b><?php echo $entreprise_web_url;?></b></a>
              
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
              
              <label><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" > Following(<label id="FollowerCountLoginUsers"><?php echo $followingCount;?></label>)</a></label>
              
              <label>job offers(0)</label>
              
              <label>employees(0)</label>
              
              <label>recruiters (0)</label>
              
              
              
               
            </div>
            
            <div class="row">
              <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                
                <div class="row" style="margin-left:10px;">
                  <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a></img>
                </div>
                
                <?php
                  $urlLink="";
                    $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                      foreach($resultt as $row) {
                            $urlLink= $row["url_link"];
                      }
                      if(strlen($urlLink)>0){
                      ?>
                <div class="row" id="personalFacebook">
                  <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personalFacebook" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personalLinkdin" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row"  id="personalInstagram" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personalYoutube" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personalGithub" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personalArtstation" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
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
                  <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }else
                  {
                    ?>
                <div class="row" id="personaltwiter" style="display: none;">
                  <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                  <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                  <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                    <span aria-hidden="true">&times;</span>
                    </button> 
                  </div>
                </div>
                <?php
                  }
                  ?>
                  
              </div>
            </div>

            <div class="row">
              <div class="col-sm-12 loginPanel" style="text-align: left ; background-color:white;">
                
                <div class="row" style="margin-left:10px;">
                  <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ><a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit</b></a></img>
                </div>
                <div class="row" style="text-align: center;">
                  <label  >
                    <b >
                      <h3>Education</h3>
                    </b>
                  </label>
                </div>
                <div class="row" style="text-align: center;">
                  <hr style="width:100%;text-align:left;margin-left:0;color:black">
                  <?php
                    if(strlen($dip1)>15){
                        ?>
                  <label><?php echo $dip1;?></label>  
                  <?php
                    }
                    
                    if(strlen($dip2)>15){
                      ?>
                  <label><?php echo $dip2;?></label> 
                  <?php
                    }
                      if(strlen($dip3)>15){
                      ?>
                  <label><?php echo $dip3;?></label>
                  <?php
                    }
                    ?>
                </div>
                  
              </div>
            </div> -->
          </div>
          
        </div>
        <?php
          }
          ?>
        <?php 
          if($acountType=="edu")
          {
            
          ?>
        <div class="col-md-3 left-col">
          <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
            <div>

              <div class="profile-avatar-box">
                <div class="img-box">
                  <?php 
                    if(strlen($profile_image)>0){
                    ?>
                  
                    <img class="edit-icon" src="logos/camera.png" title="Change Profile Image" alt="" data-bs-toggle="modal" data-bs-target="#uploadiconpanel"></img>
                    <img class="user-img" src="{{$profile_image}}" id="original_profile_image" alt="user image..."></img>
                  
                  <?php
                    }
                    ?>
                </div>
                <div class="user-info-box">
                  <h4 class="fw-bold mb-1"><?php echo $fullName; ?></h4>
                  <p class="mb-0 text-mini"><?php echo $cityCountryName;?></p>
                </div>
              </div>
              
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

                <div class="square-small-boxes mt-4 mx-auto">
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/followers.png" alt="img" /></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModal">Followers<span class="count"><?php echo $followUpCount;?></span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/following.png" alt="img" /></div>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalFollowing" >Following<span class="count" id="FollowerCountLoginUsers"><?php echo $followingCount;?></span></a></div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/employees.png" alt="img" /></div>
                      <a href="#">Employees<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/programs.png" alt="img" /></div>
                      <a href="#">Programs<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/students.png" alt="img" /></div>
                      <a href="#">Students<span class="count">-</span></a>
                    </div>
                  </div>
                  <div class="square-small-boxes-col">
                    <div class="small-square">
                      <div class="icon"><img src="logos/groups.png" alt="img" /></div>  
                      <a href="#">Internship Groups<span class="count">-</span></a>
                    </div>
                  </div>
                </div>

                <div class="add-edit-tile mt-4">
                  <div class="icon-box">
                    <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ></img>
                  </div>
                  <div class="title-box">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#GSCCModalAddLinksPersonal"  style="font-size: 16px;"><b>Add Links</b></a>
                  </div>
                </div>
                <!-- Hidden elements -->
                <div>
                    <?php
                      $urlLink="";
                        $resultt=  social_media_link::where('email_id','=', $email_id)->where('url_type','=', 'facebook')->get();
                          foreach($resultt as $row) {
                                $urlLink= $row["url_link"];
                          }
                          if(strlen($urlLink)>0){
                          ?>
                    <div class="row" id="personalFacebook">
                      <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalFacebook" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//facebook.png" alt="" width="55" height="55" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalFacebookUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalFacebook')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalLinkdin" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//linkdin.png" alt="" width="45" height="45" style="margin-left:15px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalLinkdinUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalLinkdin')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row"  id="personalInstagram" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//instagram1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalInstagramUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalInstagram')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalYoutube')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalYoutube" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//youtube1.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalYoutubeUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalYoutube')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalGithub')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalGithub" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//github.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalGithubUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalGithub')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personalArtstation')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personalArtstation" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//artstation.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personalArtstationUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personalArtstation')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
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
                      <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="<?php echo $urlLink;?>" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"><?php echo $urlLink;?></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close" onclick="deleteSocialMediaLink('personaltwiter')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }else
                      {
                        ?>
                    <div class="row" id="personaltwiter" style="display: none;">
                      <div class="col-sm-3">  <img src="logos//twiter.png" alt="" width="50" height="50" style="margin-left:10px;margin-top:6px;"></div>
                      <div class="col-sm-6" style="margin-top:20px;"><a href="linkdin" style="word-wrap:break-word;" id="personaltwiterUrl" target="_blank"></a> </div>
                      <div class="col-sm-2" style="margin-top:20px;"><button type="button" class="close" aria-label="Close"  onclick="deleteSocialMediaLink('personaltwiter')">
                        <span aria-hidden="true">&times;</span>
                        </button> 
                      </div>
                    </div>
                    <?php
                      }
                      ?>
                </div>
                <!-- Hidden Elements End -->

                <div class="add-edit-tile mt-2">
                  <div class="icon-box">
                    <img src="ProfileImages/icons/addsocaillink.png" title="Like" width="50" height="50" ></img>
                  </div>
                  <div class="title-box">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#editDiploma"  style="font-size: 16px;"><b>Edit Education</b></a>
                  </div>
                </div>
                <!-- Hidden elements -->
                <div>
                  <?php
                    if(strlen($dip1)>15){
                        ?>
                  <label><?php echo $dip1;?></label>  
                  <?php
                    }
                    
                    if(strlen($dip2)>15){
                      ?>
                  <label><?php echo $dip2;?></label> 
                  <?php
                    }
                      if(strlen($dip3)>15){
                      ?>
                  <label><?php echo $dip3;?></label>
                  <?php
                    }
                  ?>
                </div>
                <!-- Hidden elements End-->
            </div>
            
          </div>
        </div>
        <?php
          }
          ?>
        <div class="col-md-6 center-col postPanel" id="iam">
          <div class="post-creater-block loginPanel">
            
            <div class="user-img-box">
              <?php 
                if(strlen($profile_image)>0){
                ?>
              <img src="{{$profile_image}}" alt="" width="70" height="70"
                style="border-radius: 50%;">
              <?php
                }
                ?>
            </div>
            <div class="editor-box">
              <input type="text" id="messagepost" class="form-control" placeholder="write your thoughts" data-bs-toggle="modal" data-bs-target="#exampleModal1" id="postmessagee">
              <div class="row" >
                <div class="col-md-4">
                  <img src="logos/imgicon.png" alt="" width="25" height="25"><label
                    style="font-size:12px;"> Photo/video</label>
                </div>
                <div class="col-md-4">
                  <img src="logos/person.png" alt="" width="25" height="25"><label
                    style="font-size:12px"> Tag friends</label>
                </div>
                <div class="col-md-4">
                  <img src="logos/smilly.png" alt="" width="25" height="25"><label
                    style="font-size:12px;"> Feeling/activity</label>
                </div>
              </div>
              
            </div>
          </div>
         
          <div class="posts-container">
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
              <div class="single-post mt-4">
                <div class="job-post">
                  <div class="p-3 border-bottom">
                    <div><span class="text-capitalize fw-bold"><?php echo $roww["FullName"];  ?></span> posted a <a href="javascript(void:0)" class="text-secondary no-decoration">new job offer</a></div>
                  </div>
                  <div class="job-image">
                    <img src="ProfileImages/jobs/<?php echo $imgUrl;?>" class="w-100" alt="img" />
                  </div>
                  
                  
                  <div class="p-3">
                    <div class="row gy-3 mb-3">
                      <div class="col-md-6">
                        <div><b>Job Title</b></div>
                        <div><?php echo $rowJob["job_title"];?></div>
                      </div>
                      <div class="col-md-6">
                        <div><b>Salary</b></div>
                        <div><?php echo $rowJob["job_salary"];?></div>
                      </div>
                    </div>

                    <div class="row gy-3 mb-3">
                      <div class="col-md-6">
                        <div><b>Field</b></div>
                        <div><?php echo $rowJob["job_field"];?></div>
                      </div>
                      <div class="col-md-6">
                        <div><b>Mode</b></div>
                        <div><?php echo $rowJob["job_mode"];?></div>
                      </div>
                    </div>

                    <div class="row gy-3">
                      <div class="col-md-6">
                        <div><b>Address</b></div>
                        <div><?php echo $rowJob["job_addres"];?></div>
                      </div>
                      <div class="col-md-6">
                        <div><b>Detail</b></div>
                        <div><a href="javascript:void(0)" class="text-secondary">View</a></div>
                      </div>
                    </div>

                  </div>

                  <div class="px-3 pb-3">
                    <div class="post-actions">
                      <div class="post-like-action">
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
                        <img src="ProfileImages/icons/likegreen.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');"><label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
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
                        <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');">
                        <?php
                          }else
                          {
                              ?>
                        <img src="ProfileImages/icons/like.png"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');">
                        <label id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><b><?php echo $linkeCC;?></b></label>
                        <?php
                          }
                          
                          
                                  
                                  ?>
                      </div>
                      <div class="post-comments-action ms-auto text-secondary">
                        <?php 
                          $collapserCounter=$collapserCounter+1;
                          ?>
                        <a class="no-decoration" data-bs-toggle="collapse"  data-bs-target="#<?php echo $collapserCounter;?>">View comments</a>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-11">
                      <div id="<?php echo $collapserCounter;?>" class="collapse">
                        
                        <div class="row">
                          <div class="col-md-2"><b>Comments:</b></div>
                          <div class="col-md-7"><input type="text" style="width:100%;" id="commentsBox<?php echo $post_id ;?>" placeholder="add comments here" ></div>
                          <div class="col-md-3">     <button type="button" style="width:50%;" onclick="addComments('<?php echo $post_id ;?>');">Post</button></div>
                        </div>
                        
                        <div class="row" style="display:none;" id="addComment1<?php echo $post_id ;?>" >
                          <hr style="width:80%;">
                          <div class="col-md-1"><img src="{{$profile_image}}" class="img-circle"  width="50" height="50"> </div>
                          <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullName;?></b> 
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
                          <div class="col-md-10" ><b style="margin-left:20px;"><?php echo    $fullNameShow;?></b> 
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
              </div>
            
            <?php
              }
              }
              }else{
              
              ?>
            
            <div class="single-post mt-4">
              <div class="profile-avatar-box">
                <div class="img-box">
                  <?php 
                    if(strlen($profile_image)>0){
                    ?>
                  <img class="user-img" src="{{$profile_image}}" alt="img"/>
                  <?php
                    }
                    ?>
                  </div>
                <div class="user-info-box">
                  <h4 class="fw-bold mb-1"><?php echo $roww["FullName"];  ?></h4>
                  <p class="mb-0 text-mini">Time: <?php echo $roww["DateTime"];  ?></p>
                </div>
              </div>
              

              
              <div class="post-bottom-content">
                <div class="post-description">
                  <p ><?php echo $roww["PostText"];  ?></p>
                </div>
                <div class="post-image">
                  <?php
                    if(empty( $files )==false){
                      foreach ($files as $imgURL) {
                        
                      $postImgeUrl ="PostImages/".$emailID."/".$imgList."/".$imgURL;
                    
                    ?>
                  <?php 
                    if(strlen($imgURL)>3){
                    
                    ?>
                  <img src="{{$postImgeUrl}}" alt="post image"/>
                  
                  <?php
                    }
                    ?>
                  <?php 
                    }
                    }
                    ?>
                </div>
                
                <div class="post-actions">
                  <div class="post-like-action">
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
                    <img src="ProfileImages/icons/likegreen.png"  style="cursor: pointer;" id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');">
                    <span id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><?php echo $linkeCC;?></span>
                    <?php
                      if($showK==TRUE){
                      ?>
                    <span>k</span>
                    <?php
                      }
                      ?>
                    <?php
                      }else   if($LikeInfo=='DisLike')
                      {
                          ?>
                    <img src="ProfileImages/icons/like.png"  style="cursor: pointer;" id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');">
                    <?php
                      }else
                      {
                          ?>
                    <img src="ProfileImages/icons/like.png" style="cursor: pointer;"  id="likeButton<?php echo $post_id ;?>" data-bs-toggle="tooltip" title="Like" onclick="LikeFunction('<?php echo $post_id ;?>');">
                    <span id="likeCounting<?php echo $post_id ;?>"  style="margin-left:10px;"><?php echo $linkeCC;?></span>
                    <?php
                      }
                    ?>
                  </div>
                  <div class="post-comments-action ms-auto text-secondary">
                    <?php 
                      $collapserCounter=$collapserCounter+1;
                     
                      ?>
                    <a class="no-decoration" style="cursor: pointer;" data-bs-toggle="collapse"  data-bs-target="#tab<?php echo $collapserCounter;?>">View comments</a>
                  </div>
                </div>

                <div class="post-commnets-area">
                  <div>
                    <div class="mt-3" id="tab<?php echo $collapserCounter;?>" class="collapse">
                      <span class="d-block text-mini mb-2"><b>Comments:</b></span>
                      <div class="commnet-writing-area">
                        <div class="inner1">
                          <input type="text" class="form-control" id="commentsBox<?php echo $post_id ;?>" placeholder="add comments here" >
                        </div>
                        <div class="inner2">
                          <button class="wf-btn wf-btn-secondary" type="button" onclick="addComments('<?php echo $post_id ;?>');">Post</button>
                        </div>
                      </div>
                      
         
                      <div class="row" style="display:none;" id="addComment1<?php echo $post_id ;?>">
                        <div class="col-md-2"><img src="{{$profile_image}}" class="img-circle"  width="60" height="60" style="border-radius: 50%;"> </div>
                        <div class="col-md-8" ><b style="margin-left:0px;"><?php echo    $fullName;?></b> 
                          <label style="margin-left:0px;" id="commentsDateTime<?php echo $post_id ;?>"></label>
                        </div>
                      </div>
                      <div class="row"  id="addComment2<?php echo $post_id ;?>" style="display:none;">
                        <div class="col-md-2"></div>
                        <div class="col-md-8" style="margin-left:0px;" id="addCommentuser<?php echo $post_id ;?>">sdfsf</div>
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
                      
                      <div class="single-commnet">
                        <div class="user-img">
                          <img src="ProfileImages/Images/<?php echo $profile_image_liker;?>" class="img-circle">
                        </div>
                        <div class="commnets-content">
                          <div class="commnet-content-header">
                            <div class="user-name"><?php echo $fullNameShow;?> </div>
                            <div class="comment-date"><?php echo $comments_date_time;?></div>
                          </div>

                          <div class="commnet-text">
                            <?php echo $commentsTxt;?>
                          </div>
                        </div>
                      </div>
                      
                      
                      <?php
                        }
                        }
                        
                        ?>
                    </div>
                  </div>
                </div>
              </div>
              
            </div>

            <?php 
              }
                }
              }  
              ?>
          </div>
        </div>
        <div class="col-md-3 right-col" onmousemove="mouseEnter(event)" onmouseout="mouseOut()" >
          
          <?php
            if( $isMobile == "false")
            {
            ?>
          <div>
            
            
            <h4 class="fw-bold mb-4">Suggestions</h4>
            <div class="suggestions-box stylish-scroll">
            <?php
              $fullName="";
              $imgUrl="";
              $emailID="";
              $location="";
              
              
              // if($freeSearch=='no'){
              //     $result = Individual::where('email_id','!=' , $email_id)->get();
              // }else{
              // }
              $result = Individual::where('email_id','!=' , $email_id)->get();
                
                $counter = 0;
                if (count($result)>0) {
                  foreach($result as $row) {
                    $counter++;
                    if($counter==3){
                      break;
                    }
                  $fullName = $row["first_name"].' '.$row["second_name"];
                  $imgUrl = $row["profile_picture"];
                  $cityName = $row["city_name"];
                  $countryName = $row["country_name"];
                  $emailID = $row["email_id"];
              
              
                $followersCountt = '0';
              
              $resultt=  Follower::where('email_id','=', $emailID)->get();
              $followUpCount = $resultt->count();
                if($followUpCount > 1000)
                {
                    $firstV = $followUpCount/1000;
                    $secondV = round($firstV, 2);
                    $followUpCount = $secondV.'k';
                }   
                
                $location=$cityName.','.$countryName; 
            ?>  
            
            <div class="profile-avatar-box align-items-start mb-2">
              <div class="img-box">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt=""
                  name="profile_img" id="profile_img" style="border-radius: 50%;"
                  onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                <?php
                  }
                  ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID?> & email_ID_User=<?php echo $email_id?>">
                    <?php echo $fullName; ?>
                  </a>
                  <div class="text-mini">Ind (<span id="countFollow<?php echo $emailID?>" ><?php echo $followUpCount;?> </span> followers)</div>
                </h6>

                <?php
                  $session_emailId = Session::get('emailId');
                  
                  $isFollowe=  Follower::where([['email_id','=', $emailID],['follower_email_id','=', $session_emailId]])->get();
                  $isFolloww="Follow";
                  if (count($isFollowe)>0) {
                        $isFolloww="UnFollow";
                  }else
                  {
                        $isFolloww="Follow";
                  }
                ?>
                <p class="mb-0 text-mini"><?php echo $location?></p>
                <p class="mb-0 text-mini text-end">
                  <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);" style="color:blue" id="followLink<?php echo $emailID?>" onclick="addFollows('<?php echo $emailID?>');"><?php echo $isFolloww;?></a>
                </p>
              </div>
            </div>
            
            <?php
              }
              }
            ?>

            <?php
              }
            ?>

            <?php
              $fullName="";
              $imgUrl="";
              $location="";
              $emailID="";
              
              // if($freeSearch=='no'){
              //   $result = Education::where('email_id','!=' , $email_id)->get();
              // }else{
              // }
              $result = Education::where('email_id','!=' , $email_id)->get();
              
              $counter = 0;
              
              if (count($result)>0) {
                  foreach($result as $row) {
                    $counter++;
                    if($counter==3)
                    {
                        break;
                    }
                    $fullName = $row["first_name"].' '.$row["second_name"];
                    $imgUrl = $row["profile_picture"];
                    $cityName = $row["city_name"];
                    $countryName = $row["country_name"];
                    $emailID = $row["email_id"];
                
                    $followersCountt = '0';
              
              
              $resultt=  Follower::where('email_id','=', $emailID)->get();
              $followUpCount = $resultt->count();
                if($followUpCount > 1000)
                {
                    $firstV = $followUpCount/1000;
                    $secondV = round($firstV, 2);
                    $followUpCount = $secondV.'k';
                }
                
                    $location=$cityName.','.$countryName;
            ?>

            <div class="profile-avatar-box align-items-start mb-2">
              <div class="img-box">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="img" name="profile_img" id="profile_img"
                  onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                <?php
                  }
                ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID?> & email_ID_User=<?php echo $email_id?>">
                    <?php echo $fullName; ?>
                  </a>
                  <div class="text-mini">Edu (<span id="countFollow<?php echo $emailID?>" ><?php echo $followUpCount;?> </span> followers)</div>
                </h6>

                <?php
                  $session_emailId = Session::get('emailId');
                  
                  $isFollowe=  Follower::where([['email_id','=', $emailID],['follower_email_id','=', $session_emailId]])->get();
                  $isFolloww="Follow";
                  if (count($isFollowe)>0) {
                        $isFolloww="UnFollow";
                  }else
                  {
                        $isFolloww="Follow";
                  }
                ?>
                <p class="mb-0 text-mini"><?php echo $location?></p>
                <p class="mb-0 text-mini text-end">
                  <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);" style="color:blue" id="followLink<?php echo $emailID?>" onclick="addFollows('<?php echo $emailID?>');"><?php echo $isFolloww;?></a>
                </p>
              </div>
            </div>

            <?php
              }
              }
            ?>
            
            <?php
              $fullName="";
              $imgUrl="";
              $location="";
              $emailID="";
              
              
              
              // if($freeSearch=='no'){
              //     $result = Organisation::where('email_id','!=' , $email_id)->get();
              // }else{
              // }
              $result = Organisation::where('email_id','!=' , $email_id)->get();
              $counter=0;
              
              if (count($result)>0) {
                foreach($result as $row) {
                  $counter++;
                  if($counter==3)
                  {
                      break;
                  }
                  $fullName = $row["first_name"].' '.$row["second_name"];
                  $imgUrl = $row["profile_picture"];
                  $cityName = $row["city_name"];
                  $countryName = $row["country_name"];
                  $emailID = $row["email_id"];
              $followersCountt = '0';
              
                $resultt=  Follower::where('email_id','=', $emailID)->get();
                $followUpCount = $resultt->count();
                  if($followUpCount > 1000)
                  {
                      $firstV = $followUpCount/1000;
                      $secondV = round($firstV, 2);
                      $followUpCount = $secondV.'k';
                  }
              
                $location =$cityName.','.$countryName;
                
            ?>

            <div class="profile-avatar-box align-items-start mb-2">
              <div class="img-box">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt=""
                  name="profile_img" id="profile_img" style="border-radius: 50%;"
                  onmouseover="showPopup('<?php echo $imgUrl; ?>','<?php echo $fullName; ?>','<?php echo $location; ?>','<?php echo $emailID; ?>','<?php echo $followersCountt; ?>')">
                <?php
                  }
                ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID?> & email_ID_User=<?php echo $email_id?>">
                    <?php echo $fullName; ?>
                  </a>
                  <div class="text-mini">Org (<span id="countFollow<?php echo $emailID?>" ><?php echo $followUpCount;?> </span> followers)</div>
                </h6>

                <?php
                  $session_emailId = Session::get('emailId');
                  
                  $isFollowe=  Follower::where([['email_id','=', $emailID],['follower_email_id','=', $session_emailId]])->get();
                  $isFolloww="Follow";
                  if (count($isFollowe)>0) {
                        $isFolloww="UnFollow";
                  }else
                  {
                        $isFolloww="Follow";
                  }
                ?>
                <p class="mb-0 text-mini"><?php echo $location?></p>
                <p class="mb-0 text-mini text-end">
                  <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);" style="color:blue" id="followLink<?php echo $emailID?>" onclick="addFollows('<?php echo $emailID?>');"><?php echo $isFolloww;?></a>
                </p>
              </div>
            </div>
            
            <?php
              }
              }
              ?>
            </div>
          </div>
          <button type="button" class="wf-btn wf-btn-primary w-100" data-bs-toggle="modal" data-bs-target="#ChatModel1">Message</button>
        </div>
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
              
              alert 1
              
              alert 2
              
              alert 3
              
              alert 4
              
              alert 5
              
              alert 6
              
              alert 7
              
              alert 8
              
              alert 9
              
              alert 10
              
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
              
              alert 1
              
              alert 2
              
              alert 3
              
              alert 4
              
              alert 5
              
              alert 6
              
              alert 7
              
              alert 8
              
              alert 9
              
              alert 10
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Write Your Post Modal -->
    <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
      aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5>Create Post</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            

            <form method="POST" action="{{route('UploadPost')}}" enctype="multipart/form-data">
              @csrf
              
              <div class="profile-avatar-box">
                <div class="img-box bg-light">
                  <?php 
                    if(strlen($profile_image)>0){
                    ?>
                  <img class="user-img" src="<?php echo $profile_image;?>" id="original_profile_image" alt="user image...">
                  <?php
                    }
                  ?>
                </div>
                <div class="user-info-box">
                  <h4 class="fw-bold mb-1" id="post"><?php echo $myFullName; ?></h4>
                  <p class="mb-0 text-mini">New York, USA</p>
                </div>
              </div>

              <div class="mb-3">
                <textarea class="form-control" id="postboxx" name="postboxx" rows="4"
                  placeholder="write your post..."></textarea>
                <input type="hidden" class="form-control" value="<?php echo $email_id;?>" name="postEmailid"
                  id="postEmailid">
                <input type="hidden" class="form-control" value="<?php echo $myFullName ?>" name="fullname" id="fullname">
              </div>

              <div id="placehere" class="bg-lightgrey p-3 rounded text-center mb-3">
                <div id="imgUploaderView" onclick="UploadClick();">
                  <div>
                    <img src="logos/uploadIcon.png" class="mb-2" style="opacity:.5" alt="" width="30" id="viewImgPost" />
                  </div>
                  <div>Upload Photo's</div>
                </div>
                <div class="text-start" id="subPanelHolderImg" style="display:none;">
                  <button type="button" class="btn-close mb-2" onclick="clearImages();"></button>
                  <div id="imageAppender" class="stylish-scroll stylish-scroll-thin post-image-uploader" style="max-height:208px;
                    overflow-y: auto;">
                  </div>
                </div>
              </div>

              <div class="border rounded mb-3" style="height:45px;">
                <div class="row">
                  <div class="col-sm-6">
                    <label style="margin-top:10px;margin-left:4px;" onclick="UploadClick();">Add to your post</label>
                  </div>
                  <div class="col-sm-6" style="text-align: right;">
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
                      style="margin-top:10px;margin-left:4px;" onclick="UploadClick();">
                    <img src="logos/person.png" alt="" width="20" height="20"
                      style="margin-top:10px;margin-left:4px;" onclick="UploadClick();">
                    <img src="logos/smilly.png" alt="" width="20" height="20"
                      style="margin-top:10px;margin-left:4px;margin-right:2px;" onclick="UploadClick();">
                  </div>
                </div>
              </div>
              <div class="modal-footer border-0 p-0">
                <button type="submit" class="wf-btn wf-btn-secondary">Post</button>
              </div>
            </form>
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
            </div>
            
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

    <!-- Followers Modal -->
    <div id="GSCCModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Followers</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center">
              <img src="logos//logo1.png" alt="" width="100">  
            </div>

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
            
            <div class="mt-4"></div>
            <div class="profile-avatar-box align-items-start mb-2 border" id="rowId<?php  echo $recordCounter?>">
              <div class="img-box">
              <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>">
                  <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>">
                </a>
                <?php
                  }
                  ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"  id="profileLink<?php  echo $recordCounter?>">
                    <b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?> (Ind)</b>
                  </a>
                  <div class="text-mini">Followers (<span id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></span>)</div>
                  
                </h6>
                <p class="mb-0 text-mini"><label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label></p>
                <p class="mb-0 text-mini text-end">

                <?php
                  if($resultFollower >0){
                  
                      ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Unfollow</a>
                <?php
                  }else
                  {
                   
                     ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</a>
                <?php 
                  }
                  ?>
                </p>
              </div>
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


<div class="profile-avatar-box align-items-start mb-2 border" id="rowId<?php  echo $recordCounter?>">
              <div class="img-box">
              <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>">
                  <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>">
                </a>
                <?php
                  }
                  ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"  id="profileLink<?php  echo $recordCounter?>">
                    <b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?> (Ind)</b>
                  </a>
                  <div class="text-mini">Followers (<span id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></span>)</div>
                  
                </h6>
                <p class="mb-0 text-mini"><label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label></p>
                <p class="mb-0 text-mini text-end">

                <?php
                  if($resultFollower >0){
                  
                      ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Unfollow</a>
                <?php
                  }else
                  {
                   
                     ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</a>
                <?php 
                  }
                  ?>
                </p>
              </div>
            </div>


            <!-- <div class="row" id="rowId<?php  echo $recordCounter?>">
              <div class="col-sm-3">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                  style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>"></a> 
                <?php
                  }
                  ?>
              </div>
              <div class="col-sm-5">
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLink<?php  echo $recordCounter?>">
                  <lable style="color:blue;font-size:14px;"><b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?>(Edu)</b></lable>
                </a>
                
                <label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label>
                <label >Followers(<label id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></label>) </label>
              </div>
              <div class="col-sm-2">
                <?php
                  if($resultFollower >0){
                            
                      
                      ?>
                <button type="button" class="wf-btn wf-btn-secondary"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">UnFollow</button>
                <?php
                  }else
                  {
                            
                     ?>   
                <button type="button" class="wf-btn wf-btn-secondary"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</button>
                <?php 
                  }
                  ?>
              </div>
              <hr style="width:85%;text-align:left;margin-left:0%;">
            </div> -->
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

<div class="profile-avatar-box align-items-start mb-2 border" id="rowId<?php  echo $recordCounter?>">
              <div class="img-box">
              <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>">
                  <img class="user-img" src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>">
                </a>
                <?php
                  }
                  ?>
              </div>
              <div class="user-info-box">
                <h6 class="fw-bold mb-0 text-capitalize">
                  <a class="no-decoration text-primary d-block mb-2 text-primary" href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"  id="profileLink<?php  echo $recordCounter?>">
                    <b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?> (Ind)</b>
                  </a>
                  <div class="text-mini">Followers (<span id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></span>)</div>
                  
                </h6>
                <p class="mb-0 text-mini"><label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label></p>
                <p class="mb-0 text-mini text-end">

                <?php
                  if($resultFollower >0){
                  
                      ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Unfollow</a>
                <?php
                  }else
                  {
                   
                     ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</a>
                <?php 
                  }
                  ?>
                </p>
              </div>
            </div>

            <!-- <div class="row" id="rowId<?php  echo $recordCounter?>">
              <div class="col-sm-3">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>"><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                  style="border-radius: 50%;" id="ProfileImagee<?php  echo $recordCounter?>"></a> 
                <?php
                  }
                  ?>
              </div>
              <div class="col-sm-5">
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLink<?php  echo $recordCounter?>">
                  <lable style="color:blue;font-size:14px;"><b id="fullName<?php  echo $recordCounter?>"><?php echo $fullName; ?>(Org)</b></lable>
                </a>
                
                <label id="location<?php  echo $recordCounter?>"><?php echo $location?> </label>
                <label >Followers(<label id="follwerCounting<?php  echo $whomeFollowingID;?>"><?php echo $followerCC?></label>) </label>
              </div>
              <div class="col-sm-2">
                <?php
                  if($resultFollower >0){
                   
                      ?>
                <button type="button" class="wf-btn wf-btn-secondary"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">UnFollow</button>
                <?php
                  }else
                  {
                    
                     ?>   
                <button type="button" class="wf-btn wf-btn-secondary"  onclick="addFollowsForFollowerss(this.id)" id="<?php  echo $whomeFollowingID?>" name="followBTN<?php  echo $recordCounter;?>">Follow</button>
                <?php 
                  }
                  ?>
              </div>
              <hr style="width:85%;text-align:left;margin-left:0%;">
            </div> -->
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
            <div class="row w-100 g-0 align-items-center">
              <div class="col-4">  
                <button type="button" class="wf-btn wf-btn-secondary" onclick="previousEntry();">Previous</button>
              </div>
              <div class="col-4 text-center text-mini"> 
                <label>Page <label id="pageCount">1</label> Of <?php echo $recCount;?></label>
              </div>
              <div class="col-4 text-end">
                <button type="button" class="wf-btn wf-btn-secondary" onclick="nextEntry();">Next</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="GSCCModalFollowing" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Following</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="row">
              <img src="logos//logo1.png" alt="" width="130" height="100">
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
            <div class="row" style="width:70%;margin-left:20%;" id="rowIdfollowing<?php  echo $recordCounter1;?>">
              <div class="col-sm-3">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>"><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                  style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                <?php
                  }
                  ?>
              </div>
              <div class="col-sm-5">
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1;?>">
                  <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Ind)</b></lable>
                </a>
                
                <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label>
                <label >Followers(<?php echo $followerCC;?>) </label>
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
            <div class="row" style="width:70%;margin-left:20%;" id="rowIdfollowing<?php  echo $recordCounter1?>">
              <div class="col-sm-3">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                  style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                <?php
                  }
                  ?>
              </div>
              <div class="col-sm-5">
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1?>">
                  <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Edu)</b></lable>
                </a>
                
                <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label>
                <label >Followers(<?php echo $followerCC?>) </label>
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
            <div class="row" style="width:70%;margin-left:20%;" id="rowIdfollowing<?php  echo $recordCounter1?>">
              <div class="col-sm-3">
                <?php 
                  if(strlen($imgUrl)>0){
                  ?>
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" ><img src="<?php echo 'ProfileImages/Images/'.$imgUrl;  ?>" alt="" width="60" height="60"
                  style="border-radius: 50%;" id="ProfileImageefollowing<?php  echo $recordCounter1;?>"></a>
                <?php
                  }
                  ?>
              </div>
              <div class="col-sm-5">
                <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $whomeFollowingID;?> & email_ID_User=<?php echo $email_id;?>" style="color: blue;" id="profileLinkfollowing<?php  echo $recordCounter1;?>">
                  <lable style="color:blue;font-size:14px;"><b id="fullNamefollowing<?php  echo $recordCounter1;?>"><?php echo $fullName; ?>(Org)</b></lable>
                </a>
                
                <label id="locationfollowing<?php  echo $recordCounter1;?>"><?php echo $location;?> </label>
                <label >Followers(<?php echo $followerCC?>) </label>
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
            <div class="row">
              <div class="col-sm-3">  <button type="button" class="wf-btn wf-btn-secondary" style="width:100px;" onclick="previousEntryFollowing();">Previous</button></div>
              <div class="col-sm-4"> 
                <label>Page <label id="pageCountfollowing">1</label> Of <?php echo $recCount1;?></label>
              </div>
              <div class="col-sm-4"> <button type="button" class="wf-btn wf-btn-secondary" style="width:100px;" onclick="nextEntryFollowing();">Next</button></div>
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

    <!-- Add Social Links Modal -->
    <div id="GSCCModalAddLinksPersonal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Social Media Links</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <img src="logos//logo1.png" alt="" width="100" class="mb-4">
            </div>
            <div class="d-flex flex-wrap align-items-center mb-2">
              <div><img src="logos//facebook.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Facebook</label>
                <input id="facebookURL" type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="showFacebook();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//linkdin.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Linkedin</label>
                <input id="linkdinURL" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="linkdin();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//instagram1.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Instagram</label>
                <input  id="instagramURL" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="instagram();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//youtube1.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Youtube</label>
                <input  id="youtubeURL"  type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="youtube();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//github.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Github</label>
                <input id="githubURL" type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="github();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//artstation.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Artstation</label>
                <input id="artstationURL"  type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="artstation();">Add Link</span></div>
            </div>

            <div class="d-flex flex-wrap align-items-center mb-2">
              <div>  <img src="logos//twiter.png" style="margin-top: 22px;" alt="" width="50" height="50"></div>
              <div class="ps-3" style="width: calc(100% - 128px);">
                <label>Twitter</label>
                <input id="twitterURL"  type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter url">
              </div>
              <div class="ps-3"><span style="margin-top: 15px" class="text-secondary cursor-pointer d-block" onclick="twitter();">Add Link</span></div>
            </div>

          </div>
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

    <!-- Add Profile Picutre Modal -->
    <div id="uploadiconpanel" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" style="width:40%;">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Add a new profile picture</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-5">
              <img src="logos//logo1.png" alt="" width="100">  
            </div>
            <div class="text-center mb-4">
              <img src="{{$profile_image}}" alt="img" width="100" height="100" style="border-radius: 50%;" id="updateProfileImage" name="updateProfileImage" />
            </div>
            <div style="display:none" id="confirmUploadFromOld">
              <div style="my-3">
                <button type="button" class="wf-btn wf-btn-primary" onclick="updateProfileImageFromPrevious();">Confirm Upload</button>
              </div>
              <input type="hidden" id="imageName"></input>
            </div>
            <form method="POST" action="{{route('uploadUpdatedProfile')}}"  enctype="multipart/form-data">
              @csrf
              <div class="row my-3" style="display:none" id="confirmUpload">
                <div class="col-sm-12 text-center"> <button type="submit" class="wf-btn wf-btn-primary">Confirm Upload</button></div>
              </div>
              <div>
                <input value="Upload"  type="file" accept=".png,.jpg,.jpeg" class="form-control" id="customFile" name ="customFile" onchange="PreviewImagetOnChange();"  />
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <div class="row w-100 g-0">
              <div class="col-md-6">  <button type="button close" data-dismiss="modal" class="wf-btn wf-btn-secondary" >Cancel</button></div>
              <div class="col-md-6 text-end"> <button type="button" class="wf-btn wf-btn-secondary" data-bs-toggle="modal" data-bs-target="#previousImages">Previous Pictures</button></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Previous Profile Pictures Modal -->
    <div id="previousImages" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" style="width:40%;">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Previous profiles pictures</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-4">
              <img src="logos//logo1.png" alt="" width="100">  
            </div>
            <div class="text-center">
              <?php
                $email_id = Session::get('emailId');
                  $resultIndividual = profile_images::where('email_id','=' , $email_id)->latest()->take(20)->get();
                
                foreach($resultIndividual as $rowInd) {              
                  ?>
              <img src="ProfileImages/Images/<?php echo $rowInd["image_name"];?>" alt="" width="120" height="120"
                style="border-radius: 50%;"  onclick="selectOldProfileImage('<?php echo $rowInd["image_name"];?>');">             
              <?php
                }
                ?>
            </div>
          </div>
          <!-- <div class="modal-footer"></div> -->
        </div>
      </div>
    </div>

    <!-- Edit Education Modal -->
    <div id="editDiploma" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" style="width:70%;">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Edit Education</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST" action="updateDiplomaInfo">
            <div class="modal-body">
              <div class="text-center mb-3">
                <img src="logos//logo1.png" alt="" width="100">
              </div>
              <div class="table-responsive">
                <table class="table table-striped"> 
                  <thead>
                    <tr>
                      <th scope="col">SNO</th>
                      <th scope="col">Diploma</th>
                      <th scope="col">Institution name</th>
                      <th scope="col">From year</th>
                      <th scope="col">To year</th>
                      <th scope="col">Now</th>
                    </tr>
                  </thead>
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
                      <td><input type="text" id="dipname<?php echo $recCounter;?>" name="dipname<?php echo $recCounter;?>" value="<?php echo $row['diploma_name'];?>"></td>
                      <td><input type="text" id="insname<?php echo $recCounter;?>" name="insname<?php echo $recCounter;?>" value="<?php echo $row['Institution_name'];?>"></td>
                      <td><input type="text" id="yearfrom<?php echo $recCounter;?>" name="yearfrom<?php echo $recCounter;?>" value="<?php echo $row['from_year'];?>"></td>
                      <td><input type="text" id="yearto<?php echo $recCounter;?>"  name="yearto<?php echo $recCounter;?>" value="<?php echo $row['to_year'];?>"></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking<?php echo $recCounter;?>" value="0"  name="stillworking<?php echo $recCounter;?>" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <?php    
                      }
                      }
                      if (count($resultt)==0) {
                      ?>   
                    <tr>
                      <td>1</td>
                      <td><input type="text" id="dipname1" name="dipname1" value=""></td>
                      <td><input type="text" id="insname1" name="insname1" value=""></td>
                      <td><input type="text" id="yearfrom1" name="yearfrom1" value=""></td>
                      <td><input type="text" id="yearto1"  name="yearto1" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking1" value="0"  name="stillworking1" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td><input type="text" id="dipname2" name="dipname2" value=""></td>
                      <td><input type="text" id="insname2" name="insname2" value=""></td>
                      <td><input type="text" id="yearfrom2" name="yearfrom2" value=""></td>
                      <td><input type="text" id="yearto2"  name="yearto2" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking2" value="0"  name="stillworking2" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="dipname3" name="dipname3" value=""></td>
                      <td><input type="text" id="insname3" name="insname3" value=""></td>
                      <td><input type="text" id="yearfrom3" name="yearfrom3" value=""></td>
                      <td><input type="text" id="yearto3"  name="yearto3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking3" value="0"  name="stillworking3" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <?php   
                      }
                        if (count($resultt)==1) {
                        ?>   
                    <tr>
                      <td>2</td>
                      <td><input type="text" id="dipname2" name="dipname2" value=""></td>
                      <td><input type="text" id="insname2" name="insname2" value=""></td>
                      <td><input type="text" id="yearfrom2" name="yearfrom2" value=""></td>
                      <td><input type="text" id="yearto2"  name="yearto2" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking2" value="0"  name="stillworking2" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="dipname3" name="dipname3" value=""></td>
                      <td><input type="text" id="insname3" name="insname3" value=""></td>
                      <td><input type="text" id="yearfrom3" name="yearfrom3" value=""></td>
                      <td><input type="text" id="yearto3"  name="yearto3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking3" value="0"  name="stillworking3" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <?php   
                      }
                        if (count($resultt)==2) {
                        ?>   
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="dipname3" name="dipname3" value=""></td>
                      <td><input type="text" id="insname3" name="insname3" value=""></td>
                      <td><input type="text" id="yearfrom3" name="yearfrom3" value=""></td>
                      <td><input type="text" id="yearto3"  name="yearto3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillworking3" value="0"  name="stillworking3" onclick="stillWorking(this.id);"></td>
                    </tr>
                    <?php   
                      }
                      ?>
                  </tbody>
                </table>
              </div>
            </div>
          </form>
          <div class="modal-footer">
            <button type="submit" class="wf-btn wf-btn-secondary">Update</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Work Experence Modal -->
    <div id="editWorkExperience" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="mb-0">Edit Work Experience</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST" action="updateWorkExperience">
            <div class="modal-body">
              <div class="text-center mb-3">
                <img src="logos//logo1.png" alt="" width="100">
              </div>

              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th scope="col">SNO</th>
                      <th scope="col">Job Title</th>
                      <th scope="col">Company name</th>
                      <th scope="col">From year</th>
                      <th scope="col">To year</th>
                      <th scope="col">Now</th>
                    </tr>
                  </thead>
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
                      <td><input type="text" id="jobtitle<?php echo $recCounter;?>" name="jobtitle<?php echo $recCounter;?>" value="<?php echo $row['job_title'];?>"></td>
                      <td><input type="text" id="company<?php echo $recCounter;?>" name="company<?php echo $recCounter;?>" value="<?php echo $row['company'];?>"></td>
                      <td><input type="text" id="yearfromWorkExp<?php echo $recCounter;?>" name="yearfromWorkExp<?php echo $recCounter;?>" value="<?php echo $row['from_year'];?>"></td>
                      <td><input type="text" id="yeartoWorkExp<?php echo $recCounter;?>"  name="yeartoWorkExp<?php echo $recCounter;?>" value="<?php echo $row['to_year'];?>"></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp<?php echo $recCounter;?>" value="0"  name="stillWorkingWorkingExp<?php echo $recCounter;?>" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <?php    
                      }
                      }
                      
                      if(count($resultt)==0){
                      ?>
                    <tr>
                      <td>1</td>
                      <td><input type="text" id="jobtitle1" name="jobtitle1" value=""></td>
                      <td><input type="text" id="company1" name="company1" value=""></td>
                      <td><input type="text" id="yearfromWorkExp1" name="yearfromWorkExp1" value=""></td>
                      <td><input type="text" id="yeartoWorkExp1"  name="yeartoWorkExp1" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp1" value="0"  name="stillWorkingWorkingExp1" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td><input type="text" id="jobtitle2" name="jobtitle2" value=""></td>
                      <td><input type="text" id="company2" name="company2" value=""></td>
                      <td><input type="text" id="yearfromWorkExp2" name="yearfromWorkExp2" value=""></td>
                      <td><input type="text" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp2" value="0"  name="stillWorkingWorkingExp2" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                      <td><input type="text" id="company3" name="company3" value=""></td>
                      <td><input type="text" id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                      <td><input type="text" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp3" value="0"  name="stillWorkingWorkingExp3" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <?php
                      }
                      
                          if(count($resultt)==1){
                          ?>
                    <tr>
                      <td>2</td>
                      <td><input type="text" id="jobtitle2" name="jobtitle2" value=""></td>
                      <td><input type="text" id="company2" name="company2" value=""></td>
                      <td><input type="text" id="yearfromWorkExp2" name="yearfromWorkExp2" value=""></td>
                      <td><input type="text" id="yeartoWorkExp2"  name="yeartoWorkExp2" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp2" value="0"  name="stillWorkingWorkingExp2" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                      <td><input type="text" id="company3" name="company3" value=""></td>
                      <td><input type="text" id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                      <td><input type="text" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp3" value="0"  name="stillWorkingWorkingExp3" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <?php
                      }
                          if(count($resultt)==2){
                          ?>
                    <tr>
                      <td>3</td>
                      <td><input type="text" id="jobtitle3" name="jobtitle3" value=""></td>
                      <td><input type="text" id="company3" name="company3" value=""></td>
                      <td><input type="text" id="yearfromWorkExp3" name="yearfromWorkExp3" value=""></td>
                      <td><input type="text" id="yeartoWorkExp3"  name="yeartoWorkExp3" value=""></td>
                      <td><input class="form-check-input" type="checkbox" value=""  id="stillWorkingWorkingExp3" value="0"  name="stillWorkingWorkingExp3" onclick="stillWorkingWorkingExp(this.id);"></td>
                    </tr>
                    <?php
                      }
                      
                      ?>
                  </tbody>
                </table>
              </div>
              
            </div>
          </form>
          <div class="modal-footer">
            <button type="submit" class="wf-btn wf-btn-secondary">Update</button>
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>
    </div>

    <!-- Modal -->
    <div class="modal" id="ChatModel1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
      <div class="modal-dialog" role="document" style="width:22%;height:300px;;margin-top:24%;margin-left:78%;margin-bottom:0%;">
      <div class="modal-content">
        <div class="modal-header">
          <div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="row">
            <div class="col-md-4 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender1Imge" width="40" height="40" style="border-radius: 50%;visibility:hidden;">
              <a href="javascript:chatPanel1Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color:green;text-decoration: underline;"><label id="sender1Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;"></label></a>
            </div>
            <div class="col-md-4 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender2Imge" width="40" height="40" style="border-radius: 50%;visibility:hidden;">
              <a href="javascript:chatPanel2Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color:green;text-decoration:underline;"><label id="sender2Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;"></label></a>
            </div>
            <div class="col-md-4 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender3Imge" width="40" height="40" style="border-radius: 50%;visibility:hidden;">
              <a href="javascript:chatPanel3Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color:green;text-decoration:underline;"><label id="sender3Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;"></label></a>
            </div>
          </div>
        </div>
        <div class="modal-body" style="width:50%;height:300px;display:block;" id="chat1Body">
          <div id="MessageHistory1" style="height: 250px;width:350px;  overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: block;
            scrollbar-width: none;">
          </div>
        </div>
        <div class="modal-footer" id="chat1Footer" style="display:none;">
          <div class="row">
            <div class="row">
              <div class="column" style="float: left;
                width:12%;text-align:right;margin-left:3px;"><img src="logos//plusicon.png" alt="" width="28" height="28" style="margin-top:8px;"></div>
              <div class="column" style="float: left;
                width: 75%;"> <textarea class="form-control rounded" id="messageSend1" rows="1"  style="background-color:#e0e1e1;width:94%;height:40px; resize: none;margin-left:6px;"></textarea></div>
              <div class="column" style="float: left;
                width: 8%;text-align:left;"><img src="logos//sendmessage.png" alt="" width="25" height="25" style="margin-top:8px;" onclick=" appendChat1();"></div>
            </div>
          </div>
        </div>
        <div class="modal-body" style="width:50%;height:300px;display:none;" id="chat2Body">
          <div id="MessageHistory2" style="height: 250px;width:350px;  overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
            scrollbar-width: none;">
          </div>
        </div>
        <div class="modal-footer" id="chat2Footer" style="display:none;">
          <div class="row">
            <div class="row">
              <div class="column" style="float: left;
                width:12%;text-align:right;margin-left:3px;"><img src="logos//plusicon.png" alt="" width="28" height="28" style="margin-top:8px;"></div>
              <div class="column" style="float: left;
                width: 75%;"> <textarea class="form-control rounded" id="messageSend2" rows="1"  style="background-color:#e0e1e1;width:94%;height:40px; resize: none;margin-left:6px;"></textarea></div>
              <div class="column" style="float: left;
                width: 8%;text-align:left;"><img src="logos//sendmessage.png" alt="" width="25" height="25" style="margin-top:8px;" onclick=" appendChat2();"></div>
            </div>
          </div>
        </div>
        <div class="modal-body" style="width:50%;height:300px;display:none;" id="chat3Body">
          <div id="MessageHistory3" style="height: 250px;width:350px;  overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
            scrollbar-width: none;">
          </div>
        </div>
        <div class="modal-footer" id="chat3Footer" style="display:none;">
          <div class="row">
            <div class="row">
              <div class="column" style="float: left;
                width:12%;text-align:right;margin-left:3px;"><img src="logos//plusicon.png" alt="" width="28" height="28" style="margin-top:8px;"></div>
              <div class="column" style="float: left;
                width: 75%;"> <textarea class="form-control rounded" id="messageSend3" rows="1"  style="background-color:#e0e1e1;width:94%;height:40px; resize: none;margin-left:6px;"></textarea></div>
              <div class="column" style="float: left;
                width: 8%;text-align:left;"><img src="logos//sendmessage.png" alt="" width="25" height="25" style="margin-top:8px;" onclick=" appendChat3();"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
  <script>
    function chatPanel1Visible(){
        document.getElementById("chat1Body").style.display='block';
        document.getElementById("chat1Footer").style.display='block';
        document.getElementById("chat2Body").style.display='none';
        document.getElementById("chat2Footer").style.display='none';
        document.getElementById("chat3Body").style.display='none';
        document.getElementById("chat3Footer").style.display='none';
        
        
    }
    function chatPanel2Visible(){
        document.getElementById("chat1Body").style.display='none';
        document.getElementById("chat1Footer").style.display='none';
        document.getElementById("chat2Body").style.display='block';
        document.getElementById("chat2Footer").style.display='block';
        document.getElementById("chat3Body").style.display='none';
        document.getElementById("chat3Footer").style.display='none';
        
        
    }
    function chatPanel3Visible(){
             document.getElementById("chat1Body").style.display='none';
        document.getElementById("chat1Footer").style.display='none';
        document.getElementById("chat2Body").style.display='none';
        document.getElementById("chat2Footer").style.display='none';
        document.getElementById("chat3Body").style.display='block';
        document.getElementById("chat3Footer").style.display='block';
        
        
    }
    var userFullName='<?php echo $fullName; ?>';
      function appendChat1(){
     var text=document.getElementById("messageSend1").value;
     document.getElementById("messageSend1").value="";
    
     var today = new Date();
     var h = today.getHours();
     var m = today.getMinutes();
     var timeStmp = document.createElement('div');
            timeStmp.setAttribute("style","margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
     var newNode = document.createElement('div');
     newNode.setAttribute("style","background-color:#54d7d7; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:80px;");
     var imgsrc = document.createElement('img');
     imgsrc.src ='<?php echo $profile_image;?>';
     imgsrc.setAttribute("style","width:25px;height:25px;border-radius: 50%;margin-left:85px;margin-top:3px;margin-bottom:0px;float:left;");
    // newNode.innerHTML ="<b style='color:green;'>"+userFullName+'</b>'+" : "+text;
        newNode.innerHTML ="<b style='color:white;margin-left:2px;'>"+userFullName+'</b>'+''+'<label>'+text+'</label>';
     timeStmp.innerHTML ="Time:"+h+":"+m;
     newNode.style.width = '70%';
     var theDiv=document.getElementById("MessageHistory1");
    
     theDiv.appendChild(imgsrc);
       newNode.appendChild(timeStmp);
     theDiv.appendChild(newNode);
     
     $.ajax({
           type:'POST',
           url:"{{ route('submitChat.post') }}",
           data:{'chatText':text,'visiter_email':senderEmail1},
          success:function(response){
        
                     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
    const element = document.getElementById('MessageHistory1');
    
    element.scrollTop = element.scrollHeight;
    
    }
    
    
    function appendChat2(){
     var text=document.getElementById("messageSend2").value;
     document.getElementById("messageSend2").value="";
    
     var today = new Date();
     var h = today.getHours();
     var m = today.getMinutes();
     var timeStmp = document.createElement('div');
    timeStmp.setAttribute("style","margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
     var newNode = document.createElement('div');
    newNode.setAttribute("style","background-color:#54d7d7; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:80px;");
     var imgsrc = document.createElement('img');
     imgsrc.src ='<?php echo $profile_image;?>';
     imgsrc.setAttribute("style","width:25px;height:25px;border-radius: 50%;margin-left:65px;margin-top:3px;margin-bottom:0px;float:left;");
           newNode.innerHTML ="<b style='color:white;margin-left:2px;'>"+userFullName+'</b>'+''+'<label>'+text+'</label>';
     timeStmp.innerHTML ="Time:"+h+":"+m;
     newNode.style.width = '70%';
     var theDiv=document.getElementById("MessageHistory2");
    
     theDiv.appendChild(imgsrc);
       newNode.appendChild(timeStmp);
     theDiv.appendChild(newNode);
     
     $.ajax({
           type:'POST',
           url:"{{ route('submitChat.post') }}",
           data:{'chatText':text,'visiter_email':senderEmail2},
          success:function(response){
        
                     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
    const element = document.getElementById('MessageHistory2');
    
    element.scrollTop = element.scrollHeight;
    
    }
    
    function appendChat3(){
     var text=document.getElementById("messageSend3").value;
     document.getElementById("messageSend3").value="";
    
     var today = new Date();
     var h = today.getHours();
     var m = today.getMinutes();
     var timeStmp = document.createElement('div');
      timeStmp.setAttribute("style","margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
     var newNode = document.createElement('div');
     newNode.setAttribute("style","background-color:#54d7d7; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:80px;");
     var imgsrc = document.createElement('img');
     imgsrc.src ='<?php echo $profile_image;?>';
     imgsrc.setAttribute("style","width:25px;height:25px;border-radius: 50%;margin-left:65px;margin-top:3px;margin-bottom:0px;float:left;");
       newNode.innerHTML ="<b style='color:white;margin-left:2px;'>"+userFullName+'</b>'+''+'<label>'+text+'</label>';
     timeStmp.innerHTML ="Time:"+h+":"+m;
     newNode.style.width = '70%';
     var theDiv=document.getElementById("MessageHistory3");
    
     theDiv.appendChild(imgsrc);
       newNode.appendChild(timeStmp);
     theDiv.appendChild(newNode);
     
     $.ajax({
           type:'POST',
           url:"{{ route('submitChat.post') }}",
           data:{'chatText':text,'visiter_email':senderEmail3},
          success:function(response){
        
                     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
    const element = document.getElementById('MessageHistory3');
    
    element.scrollTop = element.scrollHeight;
    
    }    
    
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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js//url.js"></script>
  <script type="text/javascript">
    $.ajaxSetup({
     headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
    });
    
    
    function selectOldProfileImage(image_name){
     
      document.getElementById("updateProfileImage").src = "ProfileImages/Images/"+image_name;
      document.getElementById('confirmUploadFromOld').style.display="block";
      document.getElementById("closePreviousImages").click();
               document.getElementById('imageName').value=image_name;
      
    }
    
    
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
             
                   document.getElementById("addComment1"+postID).style.display = "flex";
                   document.getElementById("addComment2"+postID).style.display = "flex";
                  document.getElementById("commentsDateTime"+postID).innerHTML  =dateTimee;
    
           }
    
    },error:function(xhr, status, error){ 
     alert(xhr.responseText);
    }
     });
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
    
    function addFollows(personEmail){
    var valueShow=document.getElementById('followLink'+personEmail).innerHTML;

    
    if(valueShow=='Follow'){
           $.ajax({
        type:'POST',
        url:"{{ route('addFollows.post') }}",
        data:{'email_id':personEmail},
       success:function(response){
           document.getElementById('followLink'+personEmail).innerHTML ='UnFollow';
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
    }else if(valueShow=='UnFollow'){
            $.ajax({
        type:'POST',
        url:"{{ route('addUnFollows.post') }}",
        data:{'email_id':personEmail},
       success:function(response){
           document.getElementById('followLink'+personEmail).innerHTML ='Follow';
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
    
    function addFollowsForFollowerss(personEmail){
    
    var valueShow=document.getElementById(personEmail).innerHTML;
    
    
    
    if(valueShow=='Follow'){
           $.ajax({
        type:'POST',
        url:"{{ route('addFollows.post') }}",
        data:{'email_id':personEmail},
       success:function(response){
           document.getElementById(personEmail).innerHTML ='UnFollow';
           
           var counted=document.getElementById('FollowerCountLoginUsers').innerHTML;
         let index = emailArray.indexOf(personEmail);
      
          followInfo[index] = "true";
    
           if (counted.indexOf("k") === -1){
               var b = parseInt(counted);
               b=b+1;
               document.getElementById('FollowerCountLoginUsers').innerHTML=b;
     
               
           }
             var counted= document.getElementById('follwerCounting'+personEmail).innerHTML;
              if (counted.indexOf("k") === -1){
               var b = parseInt(counted);
               b=b+1;
            document.getElementById('follwerCounting'+personEmail).innerHTML=b;
     
               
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
                 
         var counted=document.getElementById('FollowerCountLoginUsers').innerHTML;
          
                let index = emailArray.indexOf(personEmail);
      
          followInfo[index] = "false";
           if (counted.indexOf("k") === -1){
               var b = parseInt(counted);
               b=b-1;
               document.getElementById('FollowerCountLoginUsers').innerHTML=b;
     
               
           }
                    var counted= document.getElementById('follwerCounting'+personEmail).innerHTML;
              if (counted.indexOf("k") === -1){
               var b = parseInt(counted);
               b=b-1;
            document.getElementById('follwerCounting'+personEmail).innerHTML=b;
     
               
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
    
  </script>
  <script type="text/javascript">
    function showPopup(img, fullName, location, emailID, followerCount) {
    var followerEmailID = document.getElementById("userEmail").value;
    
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
    
    
    
            document.getElementById("profilePage").href = "/UserProfile;
    
    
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
                followerEmailID);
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
    var count = 0;
    
    function UploadClick() {
      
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
    
    function PreviewImage() {
        
    $('#imageAppender').empty();
    document.getElementById("subPanelHolderImg").style.display = "block";
    
          var element = document.getElementById("imgUploaderView");
        element.style.display = "none";
        count = count + 1;
    
        
    var imageFiles = document.getElementById("uploadImg");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
     
    
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
    
        imageFiles = document.getElementById("uploadImg1");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
              imageFiles = document.getElementById("uploadImg2");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
              imageFiles = document.getElementById("uploadImg4");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
                   imageFiles = document.getElementById("uploadImg5");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
    
              imageFiles = document.getElementById("uploadImg6");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
              imageFiles = document.getElementById("uploadImg7");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
                imageFiles = document.getElementById("uploadImg8");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {
    
       var elem = document.createElement("img");
                elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "110");
                elem.setAttribute("alt", "Flower");
    
                document.getElementById("imageAppender").appendChild(elem);
                 document.getElementById("imageAppender").appendChild (document.createTextNode ("  "));
    }
        
    
    // var form_data = new FormData();
    
    //   // Read selected files
    //   var totalfiles = document.getElementById('uploadImg').files.length;
    
    //   for (var index = 0; index < totalfiles; index++) {
    //       form_data.append("uploadImg[]", document.getElementById('uploadImg').files[index]);
    //   }
    // $.ajaxSetup({
    //   headers: {
    //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //   }
    // });
    //   // AJAX request
    //   $.ajax({
    //      url: '/UploadPostImg', 
    //      type: 'post',
    //      data: form_data,
    //      dataType: 'json',
    //      contentType: false,
    //      processData: false,
    
    //      success: function (response) {
    //          alert(response);
    
    //       for(var index = 0; index < response.length; index++) {
    //          var src = response[index];
    
    //          // Add img element in <div id='preview'>
    //          $('#preview').append('<img src="'+src+'" width="200px;" height="200px">');
    //       }
    
    //      }
    //   });
    
    
    //           var form_data = new FormData();
    
    //   // Read selected files
    //   var totalfiles = document.getElementById('uploadImg').files.length;
    //   for (var index = 0; index < totalfiles; index++) {
    //       form_data.append("uploadImg[]", document.getElementById('uploadImg').files[index]);
    //   }
        
        
        
    //       //  form_data.append('uploadImg', file_data);
        
    //         $.ajax({
    //             headers: {
    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //             },
    //             url: '/UploadPostImg', // <-- point to server-side PHP script 
    //             dataType: 'text', // <-- what to expect back from the PHP script, if anything
    //             cache: false,
    //             contentType: false,
    //             processData: false,
    //             data: form_data,
    //             type: 'post',
    //             success: function (php_script_response) {
    //                 alert("error");
    
    //             },
    //         error: function(){
    //                   alert("errordddd");
    //         }
            
    //         });     
    };
    
    
    
    
    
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
  </script>
  <script type="text/javascript">
    $('.modal-content').resizable({
      //alsoResize: ".modal-dialog",
      minHeight: 300,
      minWidth: 300
    });
    $('.modal-dialog').draggable();
    
    $('#myModal').on('show.bs.modal', function() {
      $(this).find('.modal-body').css({
        'max-height': '100%'
      });
    });
  </script>
  @include('SetActive')
  <script>
    chatDialogBox="false";
     chatOnInbox="false";
  </script>
</html>