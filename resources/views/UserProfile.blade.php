<?php
session_start();

$collapserCounter = 0;

use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostLike;
use App\Models\VideoChat;
use App\Models\Follower;
use App\Models\comments_adds;
use App\Models\profile_image_change_record;


// Paste This Code In Home Controller For User Profile

$email_id_liker_user = Session::get('emailId');


$userInfo = Session::get('userInfo');



?>
<!DOCTYPE html>
<html lang="en">

<head>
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
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="css/videocall.css">

  <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
 
  <script src="js/countrypicker.js"></script>
  <script type="text/javascript" src="js/custom.js"></script>
  <script type="text/javascript" src="js//url.js"></script>

    <style type="text/css">
    .ui-autocomplete-row {
        padding: 8px;
        background-color: #f4f4f4;
        border-bottom: 1px solid #ccc;
        font-weight: bold;
    }

    .ui-autocomplete-row:hover {
        background-color: #ddd;
    }

    .postPanel {
        -ms-overflow-style: none;
        /* for Internet Explorer, Edge */
        scrollbar-width: none;
        /* for Firefox */
        overflow-y: scroll;
    }

    .postPanel::-webkit-scrollbar {
        display: none;
        /* for Chrome, Safari, and Opera */
    }

    ::-webkit-scrollbar {
        display: none;
    }
    .minmaxCon{
      height: 35px;
      bottom: 1px;
      margin-right:30px;
      right: 1px;
      position: fixed;
      right: 1px;
      z-index: 9999;
    }
    </style>
</head>
<script>
var isScroll = false;
window.addEventListener("wheel", event => {

    if (isScroll == true) {
        return;
    }
    if (event.deltaY < 0) {
        console.log('scrolling up');

        document.getElementById('iam').scrollTop -= 30;
    } else if (event.deltaY > 0) {
        console.log('scrolling down');
        document.getElementById('iam').scrollTop += 30;
    }



});

function mouseEnter() {
    isScroll = true;
}

function mouseOut() {
    isScroll = false;
}


//   function showLiveChatDialogBox(){
//  //    var    refreshIntervalId= setInterval(function () {

//  //  document.getElementById("chatButton").click();
//  //   const element = document.getElementById('MessageHistory');

//     //  element.scrollTop = element.scrollHeight;
//  // clearInterval(refreshIntervalId);

//    //   },1500); 

//   }
function scrollToBottomAuto() {

}
</script>


    <body> 
   <audio id="ringingTone" style="display:none;" preload loop>
    <source src="logos/ringing_tone.wav" type="audio/ogg">
   </audio> 
        <?php
        $isUserProfilePic = "yes";
            if ($userInfo["acountType"] == "org") {
            ?>
                @include('homedesktopheaderorg')
                <?php
             
            } else {
            ?>
                @include('homedesktopheader')
                
                <?php
               
            }
        ?>

        <div class="container-fluid">
            <div class="row row-with-left-sidebar">

                <!-- Personal Account Information Started here...........................-->
                <?php
                    if ($acountTypeProfile == "personal") {
                ?>
                <div class="col-md-3 left-col">
                    <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                        <div class="profile-avatar-box">
                            <div class="img-box">
                                @if($isUserAlive=='true')
                                <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @else
                                <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @endif
                                <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                            </div>
                            <div class="user-info-box">
                                <h4 class="fw-bold mb-1"><?php echo $myFullName; ?></h4>
                                <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                                <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    @if($isFollow=='true')
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                    @else
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                    @endif
                                </div>
                                <div class="col-md-6">
                            
               
                                    <button type="button" id="chatButton" class="wf-btn wf-btn-secondary w-100"
                                      
                                        onclick="popupChat('<?php echo $visiterEmailId ?>','<?php echo $profile_image_name?>','<?php echo $myFullName?>');">Message</button>


                 
                                </div>
                            </div>
                        </div>

                        <div class="mt-3"> 
                            <div class="row g-2">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                            </div>

                <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                 <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
               
                        </div>


                        <div class="square-small-boxes mt-4 mx-auto">
                            <?php
                                $email_id = Session::get('emailId');
                                $followUpCount = 0;
                                $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }


                                ?>

                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                            id="followreCountFromBtn"
                                            class="count"><?php echo $followUpCount; ?></span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">Groups<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">Exams<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">Interviews<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">Interests<span class="count">0</span></a>
                                </div>
                            </div>
                        </div>

                        @if(strlen($exp1)>15 || strlen($exp2)>15 || strlen($exp3)>15)

                        @endif
                        <div class="mt-3 border border-light p-3 rounded">
                            <?php
                                if (strlen($exp1) > 15) {
                                ?>
                                            <p class="mb-0"><?php echo $exp1; ?></p>
                                            <?php
                                }

                                if (strlen($exp2) > 15) {
                                ?>
                                            <p class="mb-0"><?php echo $exp2; ?></p>
                                            <?php
                                }
                                if (strlen($exp3) > 15) {
                                ?>
                                            <p class="mb-0"><?php echo $exp3; ?></p>
                                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
                <!-- Personal Account Information End Here...........................-->

                <!-- Organization  Account Information Started Here...........................-->
                <?php
                    if ($acountTypeProfile == "org") {
                ?>
                <div class="col-md-3 left-col">
                    <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                        <div class="profile-avatar-box">
                            <div class="img-box">
                                @if($isUserAlive=='true')
                                <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @else
                                <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @endif
                                <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                            </div>
                            <div class="user-info-box">
                                <h4 class="fw-bold mb-1"><?php echo $org_name; ?></h4>
                                <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                                <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    @if($isFollow=='true')
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                    @else
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                    @endif
                                </div>
                                <div class="col-md-6">
            
                                    <button type="button" id="chatButton" class="wf-btn wf-btn-secondary w-100"
                                    
                                        onclick="popupChat('<?php echo $visiterEmailId ?>','<?php echo $profile_image_name?>','<?php echo $myFullName?>');">Message</button>
              
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="row g-2">
                            <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $userInfo['fullName'];?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button" 
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                                        
                                        
                            </div>
                                     <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                     <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
                        </div>
                        <?php
                            $email_id = Session::get('emailId');
                            $followUpCount = 0;
                            $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                            $followUpCount = $resultt->count();
                            if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                            }
                        ?>

                        <div class="square-small-boxes mt-4 mx-auto">
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                            id="followreCountFromBtn"
                                            class="count"><?php echo $followUpCount; ?></span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">job offers<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">employees<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">recruiters<span class="count">0</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
                <!-- Org Account Information End Here...........................-->

                <!-- edu Account Information Startd Here...........................-->
                <?php
                    if ($acountTypeProfile == "edu") {
                ?>
                <div class="col-md-3 left-col">
                    <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                        <div class="profile-avatar-box">
                            <div class="img-box">
                                @if($isUserAlive=='true')
                                <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @else
                                <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                    id="liveStatus" />
                                @endif
                                <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                            </div>
                            <div class="user-info-box">
                                <h4 class="fw-bold mb-1"><?php echo $myFullName; ?></h4>
                                <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                                <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    @if($isFollow=='true')
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                    @else
                                    <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                        onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                   
         
                                    <button type="button" id="chatButton" class="wf-btn wf-btn-secondary w-100"
                 
                                        onclick="popupChat('<?php echo $visiterEmailId ?>','<?php echo $profile_image_name?>','<?php echo $myFullName?>');">Message</button>
                
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="row g-2">
                            <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $userInfo['fullName'];?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                            </div>
                                     <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                 <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
                        </div>
                        <?php
                            $email_id = Session::get('emailId');
                            $followUpCount = 0;
                            $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                            $followUpCount = $resultt->count();
                            if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                            }
                        ?>
                        <div class="square-small-boxes mt-4 mx-auto">

                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                            id="followreCountFromBtn"
                                            class="count"><?php echo $followUpCount; ?></span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">employees<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">programs<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">students<span class="count">0</span></a>
                                </div>
                            </div>
                            <div class="square-small-boxes-col">
                                <div class="small-square">
                                    <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                    <a href="javascript:void(0)">internship groups <span class="count">0</span></a>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
                <!-- Edu Account Information End Here...........................-->

                <!-- Post Section Started Here ...........................-->
                <div class="col-md-6 center-col postPanel" id="iam">

                    <?php
                        $result4 = PostData::where('email_id', $profile_user_email_id)->get();
                             $imageArraySize = 0;
                             $postModelCount=0;
                             $postModelCountSingleImage=0;
                             $postModelCountTwoImage=0;
                        if (count($result4) > 0) {
                            $fullName="";
                            foreach ($result4 as $roww) {
                            $collapserCounter = $collapserCounter + 1;
                            $imgList = $roww["PostImgeName"];
                            $emailID = $roww["email_id"];
                            $post_id = $roww["created_at"];
                            $fullName=$roww["FullName"];
                            $path = public_path("PostImages/" . $emailID . "/" . $imgList);
                            $resultForOrg = Organisation::where('email_id', $profile_user_email_id)->get();
                            if (count($resultForOrg) > 0) {
                              foreach ($resultForOrg as $rowOrg) {
                              $fullName=$rowOrg["entreprise_name"];
                              break;
                              }
              
                            }
                    
                            $files = [];
                            try {
                             $files = array_slice(scandir($path), 2);
                             $imageArraySize = count($files);
                              //  $files = scandir($path);
                            } catch (Exception $e) {
                        }
                    ?>
                    <div class="posts-container" id="postPanel">

                        <div class="single-post mt-4">
                            <div class="profile-avatar-box">
                                <div class="img-box">
                                    <img class="user-img" src="<?php echo $profile_imageProfile; ?>" alt="img">
                                </div>
                                <div class="user-info-box">
                                    <h4 class="fw-bold mb-1"><?php echo $fullName;  ?></h4>
                                    <p class="mb-0 text-mini">Time: <?php echo $roww["DateTime"];  ?></p>
                                </div>
                            </div>
                            <div class="post-bottom-content">
                                <div class="post-description">
                                    <p> <?php echo $roww["PostText"];  ?></p>
                                </div>
                              
                              
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                           
                              
                 <!-- for single image -->

                    <!-- for multiple images -->
                    <?php

                    if ($imageArraySize == 1) {
                        $postModelCountSingleImage=$postModelCountSingleImage+1;
                      $postImgeUrl = "PostImages/" . $emailID . "/" . $imgList . "/" . $files[0];
                    ?>
                      <div class="post-image-box post-image-box1" data-bs-toggle="modal" data-bs-target="#post-images-modal11<?php echo $postModelCountSingleImage;?>">
                        <div>
                          <img src="<?php echo $postImgeUrl; ?>" alt="post-img" />
                        </div>
                      </div>

                       <!-- post images modal for 1 images -->
                        <div class="modal fade" id="post-images-modal11<?php echo $postModelCountSingleImage;?>" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-dark">
                          <div class="modal-header border-0 pb-0">
                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div id="post-images-carousel11<?php echo $postModelCountSingleImage;?>" data-interval="false" class="carousel slide" data-bs-ride="carousel">
                              <div class="carousel-inner" style="text-align:center;">
                              <div class="carousel-item active">
                                  <img src="{{$postImgeUrl}}" alt="post-img" />
                                </div>
                              
                             
 
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel11<?php echo $postModelCountSingleImage;?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel11<?php echo $postModelCountSingleImage;?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- post images modal end -->


                    <?php
                    }
                    ?>


                    <?php
                    if ($imageArraySize == 2) {
                        $postModelCountTwoImage=$postModelCountTwoImage+1;
                      $postImgeUrl1 = "PostImages/" . $emailID . "/" . $imgList . "/" . $files[0];
                      $postImgeUrl2 = "PostImages/" . $emailID . "/" . $imgList . "/" . $files[1];
                    ?>
                      <div class="post-image-box post-image-box2" data-bs-toggle="modal" data-bs-target="#post-images-modal2<?php echo  $postModelCountTwoImage;?>">
                        <div>
                          <img src="<?php echo $postImgeUrl1; ?>" alt="post-img" />
                        </div>
                        <div>
                          <img src="<?php echo $postImgeUrl2; ?>" alt="post-img" />
                        </div>
                      </div>

                      <!-- post images modal for 2 images -->
                      <div class="modal fade" id="post-images-modal2<?php echo  $postModelCountTwoImage;?>" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-dark">
                          <div class="modal-header border-0 pb-0">
                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div id="post-images-carousel2<?php echo  $postModelCountTwoImage;?>" data-interval="false" class="carousel slide" data-bs-ride="carousel">
                              <div class="carousel-inner" style="text-align:center;">
                              <div class="carousel-item active">
                                  <img src="{{$postImgeUrl1}}" alt="post-img" />
                                </div>
                                <div class="carousel-item ">
                                  <img src="{{$postImgeUrl2}}" alt="post-img" />
                                </div>
                             
 
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel2<?php echo  $postModelCountTwoImage;?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel2<?php echo  $postModelCountTwoImage;?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- post images modal end -->


                    <?php
                    }
                    ?>
                    <?php
                    if ($imageArraySize > 2) {
                      $postModelCount=$postModelCount+1;
                    ?>
                      <div class="post-image-box post-image-box3" data-bs-toggle="modal" data-bs-target="#post-images-modal<?php echo $postModelCount;?>">
                        <div class="img-count">+<?php echo $imageArraySize - 2; ?></div>

                        <?php
                        if (empty($files) == false) {
                          foreach ($files as $imgURL) {

                            $postImgeUrl = "PostImages/" . $emailID . "/" . $imgList . "/" . $imgURL;

                        ?>
                            <?php
                            if (strlen($imgURL) > 3) {

                            ?>

                              <div><img src="{{$postImgeUrl}}" alt="post image"></div>
                            <?php
                            }
                            ?>
                        <?php
                          }
                        }
                        ?>

                      </div>
                      
                      <!-- post images modal -->
                     <div class="modal fade" id="post-images-modal<?php echo $postModelCount;?>" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-dark">
                          <div class="modal-header border-0 pb-0">
                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div id="post-images-carousel<?php echo $postModelCount?>" data-interval="false" class="carousel slide" data-bs-ride="carousel">
                              <div class="carousel-inner" style="text-align:center;">


                              <?php
                              $showActive=false;
                        if (empty($files) == false) {
                          foreach ($files as $imgURL) {
                           
                            $postImgeUrl = "PostImages/" . $emailID . "/" . $imgList . "/" . $imgURL;

                        ?>
                            <?php
                            if (strlen($imgURL) > 3) {
                              if ($showActive==false) {
                            ?>
                               <div class="carousel-item active">
                                  <img src="{{$postImgeUrl}}" alt="post-img" />
                                </div>
                              
                            <?php
                            $showActive=true;
                            }else{

                              ?>
                              <div class="carousel-item">
                                 <img src="{{$postImgeUrl}}" alt="post-img" />
                               </div>
                             
                           <?php

                            }
                          }



                            ?>
                        <?php
                          }
                        }
                        ?>
 
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel<?php echo $postModelCount?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel<?php echo $postModelCount?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- post images modal end -->

                    <?php
                    }
                    ?>

                   
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              

                                <div class="post-actions">
                                    <div class="post-like-action">

                                        <?php
                        $LikeInfo = "";
                        $result4 = PostLike::where([['post_id', $post_id], ['liker_email', $email_id_liker_user]])->get();
                        if (count($result4) > 0) {
                          foreach ($result4 as $roww) {
                            $LikeInfo = $roww["like_unlike"];
                          }
                        }
                        $likeCount = PostLike::where('post_id', '=', $post_id)->get();
                        $likeCcount = $likeCount->count();
                        $linkeCC = "0";
                        $showK = FALSE;
                        if ($likeCcount > 1000) {
                          $showK = TRUE;
                          $moduleValue = $likeCcount % 100;
                          $fristValue = $likeCcount / 100;
                          $linkeCC = $fristValu . '.' . $moduleValue;
                        } else {
                          $linkeCC = $likeCcount . '';
                        }
                        if ($LikeInfo == 'Like') {
                        ?>
                                        <img src="ProfileImages/icons/likegreen.png" style="cursor: pointer;"
                                            id="likeButton<?php echo $post_id; ?>" data-bs-toggle="tooltip" title="Like"
                                            onclick="LikeFunction('<?php echo $post_id; ?>');">
                                        <span id="likeCounting<?php echo $post_id; ?>"
                                            style="margin-left:10px;"><?php echo $linkeCC; ?></span>
                                        <?php
                          if ($showK == TRUE) {
                          ?>
                                        <label>k</label>
                                        <?php
                          }
                        } else if ($LikeInfo == 'DisLike') {

                          ?>
                                        <img src="ProfileImages/icons/like.png" style="cursor: pointer;"
                                            id="likeButton<?php echo $post_id; ?>" data-bs-toggle="tooltip" title="Like"
                                            onclick="LikeFunction('<?php echo $post_id; ?>');">
                                        <span id="likeCounting<?php echo $post_id; ?>"
                                            style="margin-left:10px;"><?php echo $linkeCC; ?></span>
                                        <?php

                        } else {
                        ?>
                                        <img src="ProfileImages/icons/like.png" style="cursor: pointer;"
                                            id="likeButton<?php echo $post_id; ?>" data-bs-toggle="tooltip" title="Like"
                                            onclick="LikeFunction('<?php echo $post_id; ?>');">
                                        <span id="likeCounting<?php echo $post_id; ?>"
                                            style="margin-left:10px;"><?php echo $linkeCC; ?></span>
                                        <?php
                        }
                        ?>
                                    </div>
                                    <div class="post-comments-action ms-auto text-secondary">
                                        <a data-bs-toggle="collapse" href="javascript:void(0);" class="text-secondary no-decoration"
                                            data-bs-target="#comm<?php echo $collapserCounter; ?>">View comments</a>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-11">
                                        <div id="comm<?php echo $collapserCounter; ?>" class="collapse"
                                            style=" font-size: 18px;">
                                            <br>

                                            <div class="post-commnets-area">

                                                <div class="mt-3" id="comm<?php echo $collapserCounter; ?>"
                                                    class="collapse">
                                                    <span class="d-block text-mini mb-2"><b>Comments:</b></span>
                                                    <div class="commnet-writing-area">
                                                        <div class="inner1">
                                                            <input type="text" class="form-control"
                                                                id="commentsBox<?php echo $post_id; ?>"
                                                                placeholder="add comments here">
                                                        </div>
                                                        <div class="inner2">
                                                            <button class="wf-btn wf-btn-secondary" type="button"
                                                                onclick="addComments('<?php echo $post_id; ?>');">Post</button>
                                                        </div>
                                                    </div>

                                                    <div>

                                                        <?php
                                for ($i = 0; $i < 15; $i++) {
                                ?>

                                                        <div class="single-commnet"
                                                            id="appendPost<?php echo $post_id; ?><?php echo $i; ?>"
                                                            style="display:none;">
                                                            <div class="user-img">
                                                                <img src="" class="img-circle"
                                                                    id="appendPostProfilePic<?php echo $post_id; ?><?php echo $i; ?>">
                                                            </div>
                                                            <div class="commnets-content">
                                                                <div class="commnet-content-header">
                                                                    <div class="user-name"
                                                                        id="appendPostUserName<?php echo $post_id; ?><?php echo $i; ?>">
                                                                    </div>
                                                                    <div class="comment-date"
                                                                        id="appendPostDate<?php echo $post_id; ?><?php echo $i; ?>">
                                                                    </div>
                                                                </div>

                                                                <div class="commnet-text"
                                                                    id="appendPostText<?php echo $post_id; ?><?php echo $i; ?>">

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                }

                                ?>




                                                        <?php


                                $result6 = comments_adds::where('post_id', $post_id)->orderBy('id', 'DESC')->get();
                                if (count($result6) > 0) {
                                  foreach ($result6 as $roww) {
                                    $commentsTxt = $roww["comments_txt"];
                                    $liker_Email = $roww["liker_email"];
                                    $comments_date_time = $roww["created_at"];
                                    $profile_image_liker = "";
                                    $fullNameShow = "";
                                    $result7 = Education::where('email_id', $liker_Email)->get();
                                    if (count($result7) > 0) {
                                      foreach ($result7 as $roww) {
                                        $profile_image_liker = $roww["profile_picture"];
                                        $fullNameShow = $roww["first_name"] . ' ' . $roww["second_name"];
                                      }
                                    } else {
                                      $result7 = Individual::where('email_id', $liker_Email)->get();
                                      if (count($result7) > 0) {
                                        foreach ($result7 as $roww) {
                                          $profile_image_liker = $roww["profile_picture"];
                                          $fullNameShow = $roww["first_name"] . ' ' . $roww["second_name"];
                                        }
                                      } else {

                                        $result7 = Organisation::where('email_id', $liker_Email)->get();
                                        if (count($result7) > 0) {
                                          foreach ($result7 as $roww) {
                                            $profile_image_liker = $roww["profile_picture"];

                                            $fullNameShow = $roww["entreprise_name"] ;
                                          }
                                        }
                                      }
                                    }
                                ?>

                                                        <div class="single-commnet">
                                                            <div class="user-img">
                                                                <img src="ProfileImages/Images/<?php echo $profile_image_liker; ?>"
                                                                    class="img-circle">
                                                            </div>
                                                            <div class="commnets-content">
                                                                <div class="commnet-content-header">
                                                                    <div class="user-name"><?php echo $fullNameShow; ?>
                                                                    </div>
                                                                    <div class="comment-date">
                                                                        <?php echo $comments_date_time; ?></div>
                                                                </div>

                                                                <div class="commnet-text">
                                                                    <?php echo $commentsTxt; ?>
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                    ?>
                    <div class="posts-container">

                        <div class="single-post mt-4">
                            <div class="profile-avatar-box">
                                <div class="img-box">
                                    <img class="user-img" src="<?php echo $profile_imageProfile; ?>" alt="img">
                                </div>
                                <div class="user-info-box">
                                    <h4 class="fw-bold mb-1">This account has not posted yet</h4>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    ?>
                          
                </div>
                <!-- Post Section Ended here.............................................-->


                <!-- Succession Section  Started  here.............................................-->
                <div class="col-md-3 right-col">
                    <h4 class="fw-bold mb-4">Suggestions</h4>
                    <div class="suggestions-box stylish-scroll">
                        <!-- Individual Section  3 random user selected  here.............................................-->
                        <?php
                            $email_id_login_user = Session::get('emailId');
                            $fullName = "";
                            $imgUrl = "";
                            $emailID = "";
                            $location = "";

                            $result = Individual::where('email_id', '!=', $profile_user_email_id)->get();

                            $counter = 0;
                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $savedId = $row["email_id"];
                                if ($email_id_login_user == $savedId) {
                                continue;
                                }
                                $fullName = $row["first_name"] . ' ' . $row["second_name"];
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];
                                $followersCountt = '0';

                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }

                                $location = $cityName . ',' . $countryName;

                        ?>

                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                    >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <form id="<?php echo $emailID ?>" method="POST" action="UserProfile">      
                                @csrf
                                 <input type="hidden" value="<?php echo $emailID ?>" name="email_ID_Visiter">
                                      <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;" onclick="document.getElementById('<?php echo $emailID ?>').submit();">
                                       <?php echo $fullName; ?>
                                     </a>
                            </form>
                                  
                                    <div class="text-mini">Ind (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-start">
                      <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue"  onclick="popupChat('<?php echo $emailID ?>','<?php echo $imgUrl?>','<?php echo $fullName?>');">Start Chat</a>
                      </p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>


                        <?php
                            }
                        }
                        ?>
                        <!-- Individual Section  3 random user End  here.............................................-->

                        <!-- Education Section  3 random user Started  here.............................................-->
                        <?php
                            $fullName = "";
                            $imgUrl = "";
                            $location = "";
                            $emailID = "";
                            $result = Education::where('email_id', '!=', $profile_user_email_id)->get();
                            $counter = 0;

                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $fullName = $row["first_name"] . ' ' . $row["second_name"];
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];
                                $savedId = $row["email_id"];
                                if ($email_id_login_user == $savedId) {
                                continue;
                                }
                                $followersCountt = '0';
                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }
                                $location = $cityName . ',' . $countryName;
                        ?>


                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                    >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <form id="<?php echo $emailID ?>" method="POST" action="UserProfile">      
                                @csrf
                                 <input type="hidden" value="<?php echo $emailID ?>" name="email_ID_Visiter">
                                      <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;" onclick="document.getElementById('<?php echo $emailID ?>').submit();">
                                       <?php echo $fullName; ?>
                                     </a>
                            </form>
                                    <div class="text-mini">Edu (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-start">
                                     <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue"  onclick="popupChat('<?php echo $emailID ?>','<?php echo $imgUrl?>','<?php echo $fullName?>');">Start Chat</a>
                                </p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>

                        <?php
                            }
                          }
                        ?>

                        <!-- Education Section  3 random user Ended  here.............................................-->


                        <!-- Organisation Section  3 random user Started  here.............................................-->
                        <?php
                            $fullName = "";
                            $imgUrl = "";
                            $location = "";
                            $emailID = "";
                            $result = Organisation::where('email_id', '!=', $profile_user_email_id)->get();
                            $counter = 0;
                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $fullName = $row["entreprise_name"] ;
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];

                                $followersCountt = '0';

                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }

                                $location = $cityName . ',' . $countryName;

                        ?>
                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                   >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <form id="<?php echo $emailID ?>" method="POST" action="UserProfile">      
                                @csrf
                                 <input type="hidden" value="<?php echo $emailID ?>" name="email_ID_Visiter">
                                      <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;" onclick="document.getElementById('<?php echo $emailID ?>').submit();">
                                       <?php echo $fullName; ?>
                                     </a>
                            </form>
                                    <div class="text-mini">Org/Rec (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-start">
                                 <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue"  onclick="popupChat('<?php echo $emailID ?>','<?php echo $imgUrl?>','<?php echo $fullName?>');">Start Chat</a>
                               </p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>


                        <?php
                            }
                            }
                        ?>

                        <!-- Organisation Section  3 random user Ended  here.............................................-->

                    </div>
         
                </div>
            </div>
        </div>

        <div class="modal fade" id="FollowersModel" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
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
            $emailArray = array();
            $imgUrlArray = array();
            $fullNameArray = array();
            $cityNameArray = array();
            $countryNameArray = array();
            $locationArray = array();
            $type = array();
            $followInfo = array();


            $followUpCount = 0;
            $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
            $recordCounter = 0;
            $startPage = 0;

            if (count($resultt) > 0) {
              foreach ($resultt as $row) {
                $whomeFollowingID = $row["follower_email_id"];



                $resultIndividual = Individual::where('email_id', '=', $whomeFollowingID)->get();

                if (count($resultIndividual) > 0) {
                  foreach ($resultIndividual as $rowInd) {
                    $recordCounter = $recordCounter + 1;
                    $imgUrl = $rowInd["profile_picture"];
                    $fullName = $rowInd["first_name"] . '  ' . $rowInd["second_name"];
                    $cityName = $rowInd["city_name"];
                    $countryName = $rowInd["country_name"];
                    $location = $cityName . ',' . $countryName;

                    array_push($emailArray, $whomeFollowingID);
                    array_push($imgUrlArray, $imgUrl);
                    array_push($fullNameArray, $fullName);
                    array_push($cityNameArray, $cityName);
                    array_push($countryNameArray, $countryName);
                    array_push($locationArray, $location);
                    array_push($type, 'Ind');
                    $resultFollower = Follower::where([['follower_email_id', '=', $profile_user_email_id], ['email_id', '=', $whomeFollowingID]])->count();
                    if ($resultFollower > 0) {
                      array_push($followInfo, "true");
                    } else {
                      array_push($followInfo, "false");
                    }

                    $followerCC = Follower::where('email_id', '=', $whomeFollowingID)->count();
                    if ($followerCC > 1000) {
                      $firstV = $followerCC / 1000;
                      $secondV = round($firstV, 2);
                      $followerCC = $secondV . 'k';
                    }


                    if ($recordCounter < 6) {
                        $startPage = 1;

            ?>

                        <br>
                        <div class="profile-avatar-box align-items-start mb-2 border"
                            id="rowId<?php echo $recordCounter ?>">
                            <div class="img-box">
                                <?php
                          if (strlen($imgUrl) > 0) {
                          ?>

                       <!-- Start Open User Prfile page................................-->
                       <form id="l1<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter" id="email_ID_VisterI<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_UserI<?php echo $recordCounter; ?>">
                                            
                         </form>
                         <a onclick="document.getElementById('l1<?php echo $recordCounter; ?>').submit();">
                                              <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl; ?>" alt=""
                                               style="border-radius: 50%;cursor:pointer;"  id="ProfileImagee<?php echo $recordCounter; ?>">
                          </a>
                       <!-- End Open User Prfile page................................-->


                                <?php
                          }
                          ?>
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <!-- Start Open User Prfile page................................-->
                            <form id="l2<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter"  id="email_ID_Visterl<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_Userl<?php echo $recordCounter; ?>">           
                             </form>
                            <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;"
                            onclick="document.getElementById('l2<?php echo $recordCounter; ?>').submit();"
                                    id="profileLink<?php echo $recordCounter; ?>">
                                    <b id="fullName<?php echo $recordCounter; ?>"><?php echo $fullName; ?> (Ind)</b>
                             </a>
                         <!-- End Open User Prfile page................................-->
                                    <div class="text-mini">Followers (<span
                                            id="follwerCounting<?php echo $whomeFollowingID; ?>"><?php echo $followerCC ?></span>)
                                    </div>

                                </h6>
                                <p class="mb-0 text-mini"><label
                                        id="location<?php echo $recordCounter ?>"><?php echo $location ?> </label></p>
                                <p class="mb-0 text-mini text-end">

                                    <!-- <?php
                                  if ($resultFollower > 0) {

                                  ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Unfollow</a>
                <?php
                                  } else {

                ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Follow</a>
                <?php
                                  }
                ?> -->
                                </p>
                            </div>
                        </div>


                        <?php
                    }
                  }
                }




                //.......................................................................................................................
                $resultIndividual = Education::where('email_id', '=', $whomeFollowingID)->get();

                if (count($resultIndividual) > 0) {
                  foreach ($resultIndividual as $rowInd) {
                    $recordCounter = $recordCounter + 1;
                    $imgUrl = $rowInd["profile_picture"];
                    $fullName = $rowInd["first_name"] . '  ' . $rowInd["second_name"];
                    $cityName = $rowInd["city_name"];
                    $countryName = $rowInd["country_name"];
                    $location = $cityName . ',' . $countryName;

                    array_push($emailArray, $whomeFollowingID);
                    array_push($imgUrlArray, $imgUrl);
                    array_push($fullNameArray, $fullName);
                    array_push($cityNameArray, $cityName);
                    array_push($countryNameArray, $countryName);
                    array_push($locationArray, $location);
                    array_push($type, 'Edu');
                    $resultFollower = Follower::where([['follower_email_id', '=', $email_id], ['email_id', '=', $whomeFollowingID]])->count();
                    if ($resultFollower > 0) {
                      array_push($followInfo, "true");
                    } else {
                      array_push($followInfo, "false");
                    }
                    $followerCC = Follower::where('email_id', '=', $whomeFollowingID)->count();
                    if ($followerCC > 1000) {
                      $firstV = $followerCC / 1000;
                      $secondV = round($firstV, 2);
                      $followerCC = $secondV . 'k';
                    }
                    if ($recordCounter < 6) {
                         $startPage = 1;
                    ?>


                        <div class="profile-avatar-box align-items-start mb-2 border"
                            id="rowId<?php echo $recordCounter ?>">
                            <div class="img-box">
                                <?php
                          if (strlen($imgUrl) > 0) {
                          ?>
                        <!-- Start Open User Prfile page................................-->
                         <form id="l1<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter" id="email_ID_VisterI<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_UserI<?php echo $recordCounter; ?>">
                                            
                         </form>
                         <a onclick="document.getElementById('l1<?php echo $recordCounter; ?>').submit();">
                                              <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl; ?>" alt=""
                                               style="border-radius: 50%;cursor:pointer;"  id="ProfileImagee<?php echo $recordCounter; ?>">
                          </a>
                       <!-- End Open User Prfile page................................-->
                                <?php
                          }
                          ?>
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <!-- Start Open User Prfile page................................-->
                            <form id="l2<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter"  id="email_ID_Visterl<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_Userl<?php echo $recordCounter; ?>">           
                             </form>
                            <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;"
                            onclick="document.getElementById('l2<?php echo $recordCounter; ?>').submit();"
                                    id="profileLink<?php echo $recordCounter; ?>">
                                    <b id="fullName<?php echo $recordCounter; ?>"><?php echo $fullName; ?> (Edu)</b>
                             </a>
                         <!-- End Open User Prfile page................................-->
                                    <div class="text-mini">Followers (<span
                                            id="follwerCounting<?php echo $whomeFollowingID; ?>"><?php echo $followerCC ?></span>)
                                    </div>

                                </h6>
                                <p class="mb-0 text-mini"><label
                                        id="location<?php echo $recordCounter ?>"><?php echo $location ?> </label></p>
                                <p class="mb-0 text-mini text-end">
                                    <!-- 
                <?php
                      if ($resultFollower > 0) {
                           $startPage = 1;

                ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Unfollow</a>
                <?php
                      } else {

                ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Follow</a>
                <?php
                      }
                ?> -->
                                </p>
                            </div>
                        </div>



                        <?php
                    }
                  }
                }

                //..........................................................................................................................................................

                $resultIndividual = Organisation::where('email_id', '=', $whomeFollowingID)->get();


                if (count($resultIndividual) > 0) {
                  foreach ($resultIndividual as $rowInd) {
                    $recordCounter = $recordCounter + 1;
                    $imgUrl = $rowInd["profile_picture"];
                    $fullName = $rowInd["first_name"] . '  ' . $rowInd["second_name"];
                    $cityName = $rowInd["city_name"];
                    $countryName = $rowInd["country_name"];
                    $location = $cityName . ',' . $countryName;

                    array_push($emailArray, $whomeFollowingID);
                    array_push($imgUrlArray, $imgUrl);
                    array_push($fullNameArray, $fullName);
                    array_push($cityNameArray, $cityName);
                    array_push($countryNameArray, $countryName);
                    array_push($locationArray, $location);
                    array_push($type, 'Org');

                    $resultFollower = Follower::where([['follower_email_id', '=', $email_id], ['email_id', '=', $whomeFollowingID]])->count();
                    if ($resultFollower > 0) {
                      array_push($followInfo, "true");
                    } else {
                      array_push($followInfo, "false");
                    }
                    $followerCC = Follower::where('email_id', '=', $whomeFollowingID)->count();
                    if ($followerCC > 1000) {
                      $firstV = $followerCC / 1000;
                      $secondV = round($firstV, 2);
                      $followerCC = $secondV . 'k';
                    }

                    if ($recordCounter < 6) {
                    ?>

                        <div class="profile-avatar-box align-items-start mb-2 border"
                            id="rowId<?php echo $recordCounter ?>">
                            <div class="img-box">
                                <?php
                          if (strlen($imgUrl) > 0) {
                          ?>
                        <!-- Start Open User Prfile page................................-->
                        <form id="l1<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter" id="email_ID_VisterI<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_UserI<?php echo $recordCounter; ?>">
                                            
                         </form>
                         <a onclick="document.getElementById('l1<?php echo $recordCounter; ?>').submit();">
                                              <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl; ?>" alt=""
                                               style="border-radius: 50%;cursor:pointer;"  id="ProfileImagee<?php echo $recordCounter; ?>">
                          </a>
                       <!-- End Open User Prfile page................................-->
                                <?php
                          }
                          ?>
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                            <!-- Start Open User Prfile page................................-->
                            <form id="l2<?php echo $recordCounter; ?>" method="POST" action="UserProfile">
                                            @csrf
                                            <input type="hidden" value="<?php echo $whomeFollowingID; ?>"
                                                name="email_ID_Visiter"  id="email_ID_Visterl<?php echo $recordCounter; ?>">
                                            <input type="hidden" value="<?php echo $email_id; ?>"
                                                name="email_ID_User" id="email_ID_Userl<?php echo $recordCounter; ?>">           
                             </form>
                            <a class="no-decoration text-primary d-block mb-2 text-primary" style="cursor: pointer;"
                            onclick="document.getElementById('l2<?php echo $recordCounter; ?>').submit();"
                                    id="profileLink<?php echo $recordCounter; ?>">
                                    <b id="fullName<?php echo $recordCounter; ?>"><?php echo $fullName; ?> (Org)</b>
                             </a>
                         <!-- End Open User Prfile page................................-->
                                    <div class="text-mini">Followers (<span
                                            id="follwerCounting<?php echo $whomeFollowingID; ?>"><?php echo $followerCC ?></span>)
                                    </div>

                                </h6>
                                <p class="mb-0 text-mini"><label
                                        id="location<?php echo $recordCounter ?>"><?php echo $location ?> </label></p>
                                <p class="mb-0 text-mini text-end">

                                    <!-- <?php
                                  if ($resultFollower > 0) {

                                  ?>
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Unfollow</a>
                <?php
                                  } else {

                ?>   
                <a href="javascript:void(0)" class="text-secondary no-decoration fw-bold"  onclick="addFollowsForFollowerss(this.id)" id="<?php echo $whomeFollowingID ?>" name="followBTN<?php echo $recordCounter; ?>">Follow</a>
                <?php
                                  }
                ?> -->
                                </p>
                            </div>
                        </div>


                        <?php
                    }
                  }
                }
              }
            }
            $recCount = count($emailArray);
            if ($recCount % 5 == 0) {
              $recCount = $recCount / 5;
              $recCount = (int)$recCount;
            } else {
              $recCount = $recCount / 5;
              $recCount = (int)$recCount + 1;
            }

            ?>
                        <script>
                        var page = 0;
                        var startRec = 5;
                        var endRec = 5;
                        var counterRec = 0;
                        var emailArray = <?php echo json_encode($emailArray); ?>;
                        var imgUrlArray = <?php echo json_encode($imgUrlArray); ?>;
                        var fullNameArray = <?php echo json_encode($fullNameArray); ?>;
                        var cityNameArray = <?php echo json_encode($cityNameArray); ?>;
                        var countryNameArray = <?php echo json_encode($countryNameArray); ?>;
                        var locationArray = <?php echo json_encode($locationArray); ?>;
                        var type = <?php echo json_encode($type); ?>;
                        var followInfo = <?php echo json_encode($followInfo); ?>;
                         var totalPages= <?php echo json_encode($recCount); ?>;


                        function nextEntry() {
                            page = page + 1;
                            if(totalPages==page)
                            {
                               page=page-1;
                               return;
                            }
                            startRec = startRec * page;
                            startRec = startRec;
                            endRec = endRec * page;
                            endRec = endRec + 5;
                            for (var kk = 1; kk < 6; kk++) {

                                document.getElementById("rowId" + kk).style.display = 'none';

                            }
                            for (var m = startRec; m < endRec; m++) {
                                if (emailArray.length > m) {
                                    counterRec = counterRec + 1;
                                    document.getElementById("rowId" + counterRec).style.display = 'flex';
                                    document.getElementById("ProfileImagee" + counterRec).src =
                                        'ProfileImages/Images/' + imgUrlArray[m];
                                    document.getElementById('fullName' + counterRec).innerHTML = fullNameArray[m] +
                                        "(" + type[m] + ")";
                                        document.getElementById('email_ID_VisterI'+counterRec).value=emailArray[m]+'';
                                    document.getElementById('email_ID_UserI'+counterRec).value=email_id+'';

                                    document.getElementById('email_ID_Visterl'+counterRec).value=emailArray[m]+'';
                                    document.getElementById('email_ID_Userl'+counterRec).value=email_id+'';

                                    var elements = document.getElementsByName('followBTN' + counterRec);



                                    if (elements.length) {
                                        elements[0].id = emailArray[m];;

                                    }
                                    // if (followInfo[m] == "true") {
                                    //     document.getElementById(emailArray[m]).innerHTML = "UnFollow";

                                    // } else {

                                    //     document.getElementById(emailArray[m]).innerHTML = "Follow";

                                    // }
                                    document.getElementById('pageCount').innerHTML = page + 1;


                                }

                            }
                            startRec = 5;
                            endRec = 5;
                            counterRec = 0;
                        }

                        function previousEntry() {
                            page = page - 1;
                             if(page<0){
                                  page=0;
                                    return;
                              }
                            startRec = startRec * page;
                            var localpage = 0;
                            if (page == 0) {
                                localpage = 1;
                            } else {
                                localpage = page;
                            }
                            startRec = startRec;
                            endRec = endRec * page;
                            endRec = endRec + 5;
                            for (var kk = 1; kk < 6; kk++) {

                                document.getElementById("rowId" + kk).style.display = 'none';

                            }
                            for (var m = startRec; m < endRec; m++) {
                                if (emailArray.length > m) {
                                    counterRec = counterRec + 1;
                                    document.getElementById("rowId" + counterRec).style.display = 'flex';
                                    document.getElementById("ProfileImagee" + counterRec).src =
                                        'ProfileImages/Images/' + imgUrlArray[m];
                                    document.getElementById('fullName' + counterRec).innerHTML = fullNameArray[m] +
                                        "(" + type[m] + ")";
                                        document.getElementById('email_ID_VisterI'+counterRec).value=emailArray[m]+'';
                                    document.getElementById('email_ID_UserI'+counterRec).value=email_id+'';

                                    document.getElementById('email_ID_Visterl'+counterRec).value=emailArray[m]+'';
                                    document.getElementById('email_ID_Userl'+counterRec).value=email_id+'';


                                    var elements = document.getElementsByName('followBTN' + counterRec);

                                    if (elements.length) {
                                        elements[0].id = emailArray[m];;
                                    }

                                    // if (followInfo[m] == "true") {

                                    //     document.getElementById(emailArray[m]).innerHTML = "UnFollow";
                                    // } else {
                                    //     document.getElementById(emailArray[m]).innerHTML = "Follow";
                                    // }
                                    document.getElementById('pageCount').innerHTML = localpage;
                                }

                            }
                            startRec = 5;
                            endRec = 5;
                            counterRec = 0;
                        }
                        </script>
                    </div>
                    <div class="modal-footer">
                        <div class="row w-100 g-0 align-items-center">
                            <div class="col-4">
                                <button type="button" class="wf-btn wf-btn-secondary"
                                    onclick="previousEntry();">Previous</button>
                            </div>
                            <div class="col-4 text-center text-mini">
                                <label>Page <label id="pageCount">{{$startPage}}</label> Of <?php echo $recCount; ?></label>
                            </div>
                            <div class="col-4 text-end">
                                <button type="button" class="wf-btn wf-btn-secondary"
                                    onclick="nextEntry();">Next</button>
                            </div>
                        </div>
                    </div>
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
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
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
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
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
        <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="width:500px;">
                    <div class="modal-header" style="text-align: center;">
                        <label><b>Create Post</b></label>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <div class="modal-body">
                            <form method="POST" action="{{route('UploadPost')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-2">
                                        <img src="<?php echo $profile_imageProfile; ?>" alt="Girl in a jacket"
                                            width="60" height="60" style="border-radius: 50%;">
                                    </div>
                                    <div class="col-md-4">
                                        <label id="post"><?php echo $myFullName; ?></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10" style="margin-left:10px;">

                                        <textarea class="form-control" id="postboxx" name="postboxx" rows="4"
                                            placeholder="write your post" style=" border: none;
                                    outline: none;resize: none;"></textarea>
                                        <input type="hidden" value="<?php echo $profile_user_email_id; ?>"
                                            name="postEmailid" id="postEmailid">
                                        <input type="hidden" value="<?php echo $myFullName; ?>" name="fullname"
                                            id="fullname">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10" style="margin-left:20px;" id="placehere">

                                        <img src="logos/aa.png" alt="Girl in a jacket" width="100" height="100"
                                            id="viewImgPost">
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-md-10" style="border-radius: 6px;
                                 border: 2px solid black;
                                 padding: 0px;margin-left:40px;height:45px;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label style="margin-top:10px;margin-left:4px;">Add to your post</label>
                                            </div>
                                            <div class="col-md-6" style="text-align: right;">
                                                <input type="file" style="display:none;" id="uploadImg" name="uploadImg"
                                                    onchange="PreviewImage();">
                                                <img src="logos/imgicon.png" alt="Girl in a jacket" width="20"
                                                    height="20" style="margin-top:10px;margin-left:4px;"
                                                    onclick="UploadClick();">
                                                <img src="logos/person.png" alt="Girl in a jacket" width="20"
                                                    height="20" style="margin-top:10px;margin-left:4px;">
                                                <img src="logos/smilly.png" alt="Girl in a jacket" width="20"
                                                    height="20"
                                                    style="margin-top:10px;margin-left:4px;margin-right:2px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-11">

                                    <button type="submit" class="btn btn-secondary"
                                        style="width:100%;margin-left:20px;">Post</button>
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
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <a href="" name="profilePage" id="profilePage"> <img src="logos//img.png"
                                        alt="Girl in a jacket" width="50" height="50" style="border-radius: 50%;"
                                        id="profilepic" name="profilepic"></a>
                            </div>
                            <div class="col-md-10">
                                <hr style="width:100%;text-align:left;margin-left:0">
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-5">
                                <label id="fullName"></label>
                            </div>
                            <div class="col-md-7">
                                <label id="location"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <label id="followerCount" name="followerCount">followers: 0k</label>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" id="email_id" value="notset">
                                <input type="hidden" id="accType" name="accType"
                                    value="<?php echo $acountTypeProfile; ?>">
                                <input type="hidden" id="myfullName" name="myfullName"
                                    value="<?php echo $myFullName; ?>">
                                <button type="button" class="btn btn-success" onclick="postFollow();"
                                    id="followButton">Follow</button>
                                <img src="logos//check.png" id="goodFlag"
                                    style="width:30px;height:30px;visibility:hidden;">
                            </div>
                            <div class="col-md-5">
                                <button type="button" class="btn btn-info">Contact</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  
        <!-- Modal -->




        <!-- Modal -->
        <div class="modal chat-modal" id="ChatModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="background-color:  #3b3c3b ;">
                        <h4 class="modal-title" id="myModalLabel">
                            @if($isUserAlive=='true')
                            <img src="logos/live.png" width="15" height="15" style="margin-bottom:26px;transform: translateX(15px);"
                                id="liveStatusChat">
                            @else
                            <img src="logos/notlive.png" width="15" height="15" style="margin-bottom:26px;transform: translateX(15px);"
                                id="liveStatusChat">
                            @endif
                            <img src="<?php echo $profile_imageProfile; ?>" width="50" height="50"
                                style="border-radius: 50%;">
                        </h4>
                        <h4 style="margin-left:5px;color:white;"><?php echo $myFullName; ?></h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="width:50%;height:300px;display:block;" id="chat1BodyProfile">
                    <div id="MessageHistory1" style="height: 280px;width:400px;  overflow-y: hidden;
                         overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: block;
                         scrollbar-width: none;scrollbar-width: none; ">


                        <div class="main-chat-box-body" style="margin-right:60px;">
                            <div class="users-conversation" id="userChatTabProfilePage" style="scrollbar-width: none;height: 300px;">
                                <div class="single-message-box" id="appendTextBoxProfilePage">
                                    <?php
                                    $messageDate = "";
                                    $foundNewDate = false;
                                    ?>
                                    @isset($chatHistoryWithUser)
                                    @foreach( $chatHistoryWithUser as $chat)

                                    <?php
                                    $datetime = $chat->created_at;

                                    $getOnlyDate = date('d-M-Y', strtotime($datetime));
                                    $onlytime = date('h:i A', strtotime($datetime));
                                    if ($messageDate != $getOnlyDate) {

                                        $messageDate = $getOnlyDate;
                                        $foundNewDate = true;
                                    }

                                    if ($foundNewDate == true) {
                                        $messageDate = $getOnlyDate;
                                        $foundNewDate = true;

                                    ?>
                                        <div class="chat-separator">
                                            <div> <span><?php echo  $getOnlyDate; ?></span></div><br>
                                        </div>
                                    <?php
                                        $foundNewDate = false;
                                    }

                                    if ($email_id_liker_user != $chat->sender_email) {
                                    ?>


                                        <!-- <img src="./assets/images/no-messages.svg" class="no-message" alt="no messages" /> -->


                                        <div class="single-message-box-inner left" style="margin-top:20px;">
                                            <div class="avatar" height="50px" width="50px"><img src="ProfileImages/Images/<?php echo $chat->profile_img; ?>" alt="" height="50px" width="50px" /></div>

                                            <div class="single-message">
                                                <div>{{ $chat->sended_text }}</div>
                                                <div style="font-size:12px;text-align:right;">{{ $onlytime}}</div>



                                            </div>
                                        </div>

                                    <?php
                                    } else {
                                    ?>

                                        <div class="single-message-box-inner right" style="margin-top:20px;">
                                            <div class="avatar" height="50px" width="50px"><img src="ProfileImages/Images/<?php echo $chat->profile_img; ?>" alt="" height="50px" width="50px" /></div>
                                            <div class="single-message">
                                                <div>{{ $chat->sended_text }}</div>
                                                <div style="font-size:12px;text-align:right;">{{ $onlytime}}</div>

                                            </div>
                                        </div>


                                    <?php
                                    }
                                    ?>

                                    @endforeach
                                    @endisset


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="modal-footer" id="chatFooterProfilePage" style="display:block;">


                        <div class="row align-items-start" style="width:100%">
                            <div class="col-10">
                                <input type="text" class="form-control" id="messageSend" name="sendSMS"
                                    placeholder="Type your message..." />
                            </div>
                            <div class="col-1">
                                <a href="javascript:void(0);" class="send-msg-btn" onclick="appendChat();">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                                        <g id="Group_6777" data-name="Group 6777"
                                            transform="translate(-1681.999 -1108)">
                                            <path id="Path_479" data-name="Path 479"
                                                d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                                                transform="translate(1681.999 1108)" fill="#14213d" />
                                            <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                                                d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                                                transform="translate(1685.495 1114.497)" fill="#fff" />
                                        </g>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>



        <div class="single-message-box-inner left" id="messageAppendBoxMainPage_Send" style="display:none;margin-top:10px;margin-right:0px;">
        <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamge" />
        </div>

        <div class="single-message">
            <div id="p_text"></div>
            <div id="t_time" style="font-size:12px;text-align:right;"></div>
        </div>

    </div>



    <div class="single-message-box-inner right" id="messageAppendBoxMainPage_Send_Home" style="display:none;margin-top:10px;margin-left:0px;">
        <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamg_send" /></div>
        <div class="single-message">
            <div id="p_text_send"></div>
            <div id="t_time_send" style="font-size:12px;text-align:right;"></div>

        </div>
    </div>



            <script type="text/javascript">
          var messageCountt='false';
          var enterOnce='false';
                message_aPP = document.getElementById("appendTextBoxProfilePage");
                var messageBox = document.getElementById('messageAppendBoxMainPage_Send_Home');
                messageBox.style.display = 'none';
                const cloneMessageBox = messageBox.cloneNode(true);
                message_aPP.appendChild(cloneMessageBox);
                messageBox.style.display = 'none';





            var userFullName = '<?php echo $myFullName; ?>';
            var vister_email = "<?php echo $profile_user_email_id; ?>";


       

            $('#myModal').on('show.bs.modal', function() {
                $(this).find('.modal-body').css({
                    'max-height': '100%'
                });
            });
            
            
            function appendChat() {          
            var text = document.getElementById("messageSend").value;
            if(text.length==0){
                return;
            }
            document.getElementById("messageSend").value = "";
            message_aPP = document.getElementById("appendTextBoxProfilePage");
            document.getElementById('p_iamg_send').src = '<?php echo $loginUserImageProfile; ?>';
            document.getElementById('p_text_send').innerText = text;
            document.getElementById('t_time_send').innerHTML = '<?php echo date('h:i A'); ?>';
            var messageBox = document.getElementById('messageAppendBoxMainPage_Send_Home');
            messageBox.style.display = 'flex';
            const cloneMessageBox = messageBox.cloneNode(true);
            message_aPP.appendChild(cloneMessageBox);
            messageBox.style.display = 'none';
            const element = document.getElementById('userChatTabProfilePage');
            element.scrollTop = element.scrollHeight;


                $.ajax({
                        type: 'POST',
                        url: "{{ route('submitChat.post') }}",
                  data: {
                        'chatText': text,
                      'visiter_email': vister_email
                    },
                 success: function(response) {


                     },
                 error: function(xhr, status, error) {
                    alert(xhr.responseText);
                    }
                    });

                    }
            </script>



            <!-- Followers Modal......................................................................................... -->

            <!-- Button trigger modal -->


            <!-- Modal -->





            <div class="modal" id="GSCCModal2" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modal title</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Modal body text goes here.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>


        <!-- HEADER SIDEBAR -->
        <div class="sidebar-profile-info-slide">
            <div class="slide-close-icon"><img src="logos/cross.png" alt="img" width="20" /></div>
            <div class="sidebar-profile-info-slide-scroller">
                <!-- Personal Account Information Started here...........................-->
                <?php
                    if ($acountTypeProfile == "personal") {
                ?>
                <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                    <div class="profile-avatar-box">
                        <div class="img-box">
                            @if($isUserAlive=='true')
                            <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @else
                            <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @endif
                            <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                        </div>
                        <div class="user-info-box">
                            <h4 class="fw-bold mb-1"><?php echo $myFullName; ?></h4>
                            <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                            <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">
                            <div class="col-md-6">
                                @if($isFollow=='true')
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                @else
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                @endif
                            </div>
                            <div class="col-md-6">
                        
            


                
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="row g-2">
                        <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $userInfo['fullName'];?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                        </div>
                                 <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                     <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
                    </div>


                    <div class="square-small-boxes mt-4 mx-auto">
                        <?php
                            $email_id = Session::get('emailId');
                            $followUpCount = 0;
                            $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                            $followUpCount = $resultt->count();
                            if ($followUpCount > 1000) {
                            $firstV = $followUpCount / 1000;
                            $secondV = round($firstV, 2);
                            $followUpCount = $secondV . 'k';
                            }


                            ?>

                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                        id="followreCountFromBtn"
                                        class="count"><?php echo $followUpCount; ?></span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">Groups<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">Exams<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">Interviews<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">Interests<span class="count">0</span></a>
                            </div>
                        </div>
                    </div>

                    @if(strlen($exp1)>15 || strlen($exp2)>15 || strlen($exp3)>15)

                    @endif
                    <div class="mt-3 border border-light p-3 rounded">
                        <?php
                            if (strlen($exp1) > 15) {
                            ?>
                                        <p class="mb-0"><?php echo $exp1; ?></p>
                                        <?php
                            }

                            if (strlen($exp2) > 15) {
                            ?>
                                        <p class="mb-0"><?php echo $exp2; ?></p>
                                        <?php
                            }
                            if (strlen($exp3) > 15) {
                            ?>
                                        <p class="mb-0"><?php echo $exp3; ?></p>
                                        <?php
                            }
                        ?>
                    </div>
                </div>
                <?php
                    }
                ?>
                <!-- Personal Account Information End Here...........................-->

                <!-- Organization  Account Information Started Here...........................-->
                <?php
                    if ($acountTypeProfile == "org") {
                ?>
                <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                    <div class="profile-avatar-box">
                        <div class="img-box">
                            @if($isUserAlive=='true')
                            <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @else
                            <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @endif
                            <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                        </div>
                        <div class="user-info-box">
                            <h4 class="fw-bold mb-1"><?php echo $myFullName; ?></h4>
                            <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                            <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">
                            <div class="col-md-6">
                                @if($isFollow=='true')
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                @else
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                @endif
                            </div>
                            <div class="col-md-6">
        
                        
            
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">

                        <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $userInfo['fullName'];?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                        </div>
                                 <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                    <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
                    </div>
                    <?php
                        $email_id = Session::get('emailId');
                        $followUpCount = 0;
                        $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                        $followUpCount = $resultt->count();
                        if ($followUpCount > 1000) {
                            $firstV = $followUpCount / 1000;
                            $secondV = round($firstV, 2);
                            $followUpCount = $secondV . 'k';
                        }
                    ?>

                    <div class="square-small-boxes mt-4 mx-auto">
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                        id="followreCountFromBtn"
                                        class="count"><?php echo $followUpCount; ?></span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">job offers<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">employees<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">recruiters<span class="count">0</span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
                <!-- Org Account Information End Here...........................-->

                <!-- edu Account Information Startd Here...........................-->
                <?php
                    if ($acountTypeProfile == "edu") {
                ?>
                <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                    <div class="profile-avatar-box">
                        <div class="img-box">
                            @if($isUserAlive=='true')
                            <img src="logos/live.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @else
                            <img src="logos/notlive.png" width="15" height="15" style="position: absolute;"
                                id="liveStatus" />
                            @endif
                            <img src="<?php echo $profile_imageProfile; ?>" class="user-img" />
                        </div>
                        <div class="user-info-box">
                            <h4 class="fw-bold mb-1"><?php echo $myFullName; ?></h4>
                            <p class="mb-0 text-mini"><?php echo $cityCountryNameProfile; ?></p>
                            <p class="mb-0 text-mini"><?php echo $statusDesProfile; ?></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">
                            <div class="col-md-6">
                                @if($isFollow=='true')
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">unfollow</button>
                                @else
                                <button type="button" class="wf-btn wf-btn-secondary w-100" id="followButton"
                                    onclick="addFollowsFromButtonLink('<?php echo $visiterEmailId; ?>');">follow</button>
                                @endif
                            </div>
                            <div class="col-md-6">
                                
        
                           
            
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">
                        <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $userInfo['fullName'];?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                                        </svg> Video Chat</button></a>
                        </div>
                                 <div class="row g-2" style="margin-top:5px;">
                                <a href="javascript:void(0);" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');"> <button type="button"
                                        class="btn btn-success" style="width:100%;">
                                     <svg style="color: white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16"> <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z" fill="white"></path> <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z" fill="white"></path> </svg> Audio Chat</button></a>
                            </div>
                    </div>
                    <?php
                        $email_id = Session::get('emailId');
                        $followUpCount = 0;
                        $resultt =  Follower::where('email_id', '=', $profile_user_email_id)->get();
                        $followUpCount = $resultt->count();
                        if ($followUpCount > 1000) {
                            $firstV = $followUpCount / 1000;
                            $secondV = round($firstV, 2);
                            $followUpCount = $secondV . 'k';
                        }
                    ?>
                    <div class="square-small-boxes mt-4 mx-auto">

                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#FollowersModel">Followers<span
                                        id="followreCountFromBtn"
                                        class="count"><?php echo $followUpCount; ?></span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">employees<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">programs<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">students<span class="count">0</span></a>
                            </div>
                        </div>
                        <div class="square-small-boxes-col">
                            <div class="small-square">
                                <div class="icon"><img src="logos/followers.png" alt="img"></div>
                                <a href="javascript:void(0)">internship groups <span class="count">0</span></a>
                            </div>
                        </div>


                    </div>
                </div>
                <?php
                    }
                ?>


                <div class="mt-3">
                    <h4 class="fw-bold mb-4">Suggestions</h4>
                    <div class="suggestions-box stylish-scroll">
                        <!-- Individual Section  3 random user selected  here.............................................-->
                        <?php
                            $email_id_login_user = Session::get('emailId');
                            $fullName = "";
                            $imgUrl = "";
                            $emailID = "";
                            $location = "";

                            $result = Individual::where('email_id', '!=', $profile_user_email_id)->get();

                            $counter = 0;
                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $savedId = $row["email_id"];
                                if ($email_id_login_user == $savedId) {
                                continue;
                                }
                                $fullName = $row["first_name"] . ' ' . $row["second_name"];
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];
                                $followersCountt = '0';

                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }

                                $location = $cityName . ',' . $countryName;

                        ?>

                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                   >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                                    <a class="no-decoration text-primary d-block mb-2 text-primary"
                                        href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID ?>"><?php echo   $fullName; ?></a>
                                    <div class="text-mini">Ind (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>


                        <?php
                            }
                        }
                        ?>
                        <!-- Individual Section  3 random user End  here.............................................-->

                        <!-- Education Section  3 random user Started  here.............................................-->
                        <?php
                            $fullName = "";
                            $imgUrl = "";
                            $location = "";
                            $emailID = "";
                            $result = Education::where('email_id', '!=', $profile_user_email_id)->get();
                            $counter = 0;

                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $fullName = $row["first_name"] . ' ' . $row["second_name"];
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];
                                $savedId = $row["email_id"];
                                if ($email_id_login_user == $savedId) {
                                continue;
                                }
                                $followersCountt = '0';
                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }
                                $location = $cityName . ',' . $countryName;
                        ?>


                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                   >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                                    <a class="no-decoration text-primary d-block mb-2 text-primary"
                                        href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID ?>"><?php echo   $fullName; ?></a>
                                    <div class="text-mini">Edu (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>

                        <?php
                            }
                          }
                        ?>

                        <!-- Education Section  3 random user Ended  here.............................................-->


                        <!-- Organisation Section  3 random user Started  here.............................................-->
                        <?php
                            $fullName = "";
                            $imgUrl = "";
                            $location = "";
                            $emailID = "";
                            $result = Organisation::where('email_id', '!=', $profile_user_email_id)->get();
                            $counter = 0;
                            if (count($result) > 0) {
                            foreach ($result as $row) {
                                $counter++;
                                if ($counter == 3) {
                                break;
                                }
                                $fullName = $row["first_name"] . ' ' . $row["second_name"];
                                $imgUrl = $row["profile_picture"];
                                $cityName = $row["city_name"];
                                $countryName = $row["country_name"];
                                $emailID = $row["email_id"];

                                $followersCountt = '0';

                                $resultt =  Follower::where('email_id', '=', $emailID)->get();
                                $followUpCount = $resultt->count();
                                if ($followUpCount > 1000) {
                                $firstV = $followUpCount / 1000;
                                $secondV = round($firstV, 2);
                                $followUpCount = $secondV . 'k';
                                }

                                $location = $cityName . ',' . $countryName;

                        ?>
                        <div class="profile-avatar-box align-items-start mb-2">
                            <div class="img-box">
                                <img class="user-img" src="<?php echo 'ProfileImages/Images/' . $imgUrl  ?>" alt="img"
                                    name="profile_img" id="profile_img" style="border-radius: 50%;"
                                    >
                            </div>
                            <div class="user-info-box">
                                <h6 class="fw-bold mb-0 text-capitalize">
                                    <a class="no-decoration text-primary d-block mb-2 text-primary"
                                        href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $emailID ?>"><?php echo   $fullName; ?></a>
                                    <div class="text-mini">Org/Rec (<span
                                            id="countFollow<?php echo $emailID ?>"><?php echo $followUpCount; ?> </span>
                                        followers)</div>
                                </h6>

                                <?php
                                    $session_emailId = Session::get('emailId');

                                    $isFollowe =  Follower::where([['email_id', '=', $emailID], ['follower_email_id', '=', $session_emailId]])->get();
                                    $isFolloww = "Follow";
                                    if (count($isFollowe) > 0) {
                                    $isFolloww = "UnFollow";
                                    } else {
                                    $isFolloww = "Follow";
                                    }


                                ?>
                                <p class="mb-0 text-mini"><?php echo $location ?></p>
                                <p class="mb-0 text-mini text-end">
                                    <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);"
                                        id="followLink<?php echo $emailID ?>"
                                        onclick="addFollows('<?php echo $emailID ?>');"><?php echo $isFolloww; ?></a>
                                </p>
                            </div>
                        </div>


                        <?php
                            }
                            }
                        ?>

                        <!-- Organisation Section  3 random user Ended  here.............................................-->

                    </div>
          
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
   var isMobile=<?php echo isMobile();?>;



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
            objXMLHttpRequest.onreadystatechange = function() {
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
            objXMLHttpRequest.open('GET', '/FollowsAddToDb?emailID=' + emailID + '&followerEmailId=' + followerEmailID);
            objXMLHttpRequest.send();
        } else {





            var objXMLHttpRequest = new XMLHttpRequest();
            objXMLHttpRequest.onreadystatechange = function() {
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
    $(document).ready(function() {

        $('#search_data').autocomplete({
            source: "{{ route('searchResult.get') }}",
            minLength: 1,
            select: function(event, ui) {
                $('#search_data').val(ui.item.value);
            }
        }).data('ui-autocomplete')._renderItem = function(ul, item) {
            return $("<li class='ui-autocomplete-row'></li>")
                .data("item.autocomplete", item)
                .append(item.label)

                .appendTo(ul);
        };

    });
    </script>
    <script>
     $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var count = 0;

    function UploadClick() {

        document.getElementById('uploadImg').click();
    }



    function PreviewImage() {
        count = count + 1;
        var oFReader = new FileReader();
        oFReader.readAsDataURL(document.getElementById("uploadImg").files[0]);

        oFReader.onload = function(oFREvent) {
            if (count == 1) {
                document.getElementById("viewImgPost").src = oFREvent.target.result;
            } else {


                var elem = document.createElement("img");
                elem.setAttribute("src", oFREvent.target.result);
                elem.setAttribute("height", "100");
                elem.setAttribute("width", "100");
                elem.setAttribute("alt", "Flower");
                document.getElementById("placehere").appendChild(elem);

            }
        };



        var file_data = $('#uploadImg').prop('files')[0];
        var form_data = new FormData();
        form_data.append('uploadImg', file_data);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '/UploadPostImg', // <-- point to server-side PHP script 
            dataType: 'text', // <-- what to expect back from the PHP script, if anything
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(php_script_response) {

            }
        });
    };

    function LikeFunction(postID) {
        var email_id = document.getElementById("postEmailid").value;
        var post_liker_email_id = document.getElementById("postEmailid").value;


        $.ajax({
            type: 'POST',
            url: "{{ route('LikePost.post') }}",
            data: {
                'email_id': email_id,
                'postID': postID
            },
            success: function(data) {


                if (data == 'done') {
                    document.getElementById("likeButton" + postID).src =
                    "ProfileImages/icons/likegreen.png";

                    var countt = document.getElementById("likeCounting" + postID).textContent;
                    if (countt.length == 0) {
                        countt = "1";
                    } else {
                        var b = parseInt(countt);
                        b = b + 1;
                        countt = b + "";
                    }
                    document.getElementById("likeCounting" + postID).textContent = countt;

                }
                if (data == 'unlike') {

                    document.getElementById("likeButton" + postID).src = "ProfileImages/icons/like.png";

                    var countt = document.getElementById("likeCounting" + postID).textContent;
                    if (countt.length == 0) {
                        countt = "1";
                    } else {
                        var b = parseInt(countt);
                        b = b - 1;
                        countt = b + "";
                    }
                    document.getElementById("likeCounting" + postID).textContent = countt;
                }

            },
            error: function(xhr, status, error) {
                alert(xhr.responseText);
            }
        });


    }

    function DisLike(postID) {
        var email_id = document.getElementById("postEmailid").value;
        var post_liker_email_id = document.getElementById("postEmailid").value;

        $.ajax({
            type: 'POST',
            url: "{{ route('DisLikePost.post') }}",
            data: {
                'email_id': email_id,
                'postID': postID
            },
            success: function(data) {


                if (data.success == 'done') {
                    document.getElementById("likeButton" + postID).src = "ProfileImages/icons/like.png";

                }

            },
            error: function(xhr, status, error) {
                alert(xhr.responseText);
            }
        });


    }

    function addComments(postID) {

        var email_id = document.getElementById("postEmailid").value;
        var commentsTxt = document.getElementById("commentsBox" + postID).value;
        document.getElementById("commentsBox" + postID).value = '';
        var dateTimee = '<?php echo date("Y-m-d H:i:s"); ?>';

        $.ajax({
            type: 'POST',
            url: "{{ route('AddingComments.post') }}",
            data: {
                'email_id': email_id,
                'commentsTxt': commentsTxt,
                'post_id': postID
            },
            success: function(data) {


                if (data == 'done') {


                    for (var s = 14; s > -1; s--) {
                        var postModel = document.getElementById("appendPost" + postID + s);
                        if (postModel.style.display == 'none') {


                            document.getElementById("appendPostProfilePic" + postID + s).src =
                                '<?php echo $loginUserImageProfile; ?>';
                            document.getElementById("appendPostUserName" + postID + s).innerHTML =
                                '<?php echo $loginUserFullName; ?>';
                            document.getElementById("appendPostDate" + postID + s).innerHTML = dateTimee;
                            document.getElementById("appendPostText" + postID + s).innerHTML = commentsTxt;
                            postModel.style.display = 'flex'
                            break;

                        }
                    }


                    // var postModel=  document.getElementById("appendPost");
                    // postModel.style.display='flex';
                    // var clone = postModel.cloneNode(true);

                    // document.getElementById('PostAreaAppend').appendChild=clone;

                    // postModel.style.display='none';

                }

            },
            error: function(xhr, status, error) {
                alert(xhr.responseText);
            }
        });
    }

    function addFollows(personEmail) {
        var valueShow = document.getElementById('followLink' + personEmail).innerHTML;
        if (valueShow == 'Follow') {
            $.ajax({
                type: 'POST',
                url: "{{ route('addFollows.post') }}",
                data: {
                    'email_id': personEmail
                },
                success: function(response) {
                    document.getElementById('followLink' + personEmail).innerHTML = 'UnFollow';
                    var countt = document.getElementById('countFollow' + personEmail).innerHTML;
                    if (countt.includes("k")) {

                    } else {
                        var d = parseInt(countt);
                        d = d + 1;
                        document.getElementById('countFollow' + personEmail).innerHTML = d + '';

                    }

                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        } else if (valueShow == 'UnFollow') {
            $.ajax({
                type: 'POST',
                url: "{{ route('addUnFollows.post') }}",
                data: {
                    'email_id': personEmail
                },
                success: function(response) {
                    document.getElementById('followLink' + personEmail).innerHTML = 'Follow';
                    var countt = document.getElementById('countFollow' + personEmail).innerHTML;
                    if (countt.includes("k")) {

                    } else {
                        var d = parseInt(countt);
                        d = d - 1;
                        document.getElementById('countFollow' + personEmail).innerHTML = d + '';

                    }

                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });


        }
    }

    function addFollowsFromButtonLink(personEmail) {

        var valueShow = document.getElementById('followButton').innerHTML;

        if (valueShow == 'follow') {
            $.ajax({
                type: 'POST',
                url: "{{ route('addFollows.post') }}",
                data: {
                    'email_id': personEmail
                },
                success: function(response) {
                    document.getElementById('followButton').innerHTML = 'unfollow';
                    var countt = document.getElementById('followreCountFromBtn').innerHTML;

                    if (countt.includes("k")) {

                    } else {
                        var d = parseInt(countt);
                        d = d + 1;
                        document.getElementById('followreCountFromBtn').innerHTML = d + '';

                    }

                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        } else if (valueShow == 'unfollow') {
            $.ajax({
                type: 'POST',
                url: "{{ route('addUnFollows.post') }}",
                data: {
                    'email_id': personEmail
                },
                success: function(response) {
                    document.getElementById('followButton').innerHTML = 'follow';
                    var countt = document.getElementById('followreCountFromBtn').innerHTML;
                    if (countt.includes("k")) {

                    } else {
                        var d = parseInt(countt);
                        d = d - 1;
                        document.getElementById('followreCountFromBtn').innerHTML = d + '';

                    }

                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });


        }
    }

    function scrollDown() {
        setTimeouta(function() {
            const element = document.getElementById('userChatTabProfilePage');
            element.scrollTop = element.scrollHeight;

        }, 2000);
    }




    var caller_name;
var caller_profile_pic;
var calling_name;
var calling_email;
var calling_profile_pic;
var call_type;

  function OpenVideoChatDialog(calling_to_profile_pic,calling_to_person_name,login_user_name,email_id_calling,enterprise_name,account_type,call_typee){
    if(account_type=='org'){
      calling_to_person_name=enterprise_name;
    }
    caller_name=login_user_name;
    caller_profile_pic='<?php echo $userInfo['profile_image'];?>' ;
    calling_name=calling_to_person_name;
    calling_profile_pic=calling_to_profile_pic;
    calling_email=email_id_calling;
    call_type=call_typee;
     
     MakeCallRequest();
     }


     function MakeCallRequest(){
   $.ajax({
           type:'POST',
           url:"{{ route('VideChatInfo.post')}}",
           data:{
            'email_id_Calling':calling_email,
            'profile_image_calling':calling_profile_pic,
            'caller_profile_image':caller_profile_pic,
            'caller_name':caller_name,
            'calling_name':calling_name,
            'call_type':call_type
          },
          success:function(data){
             var obj = JSON.parse(data); 
            
            
              if(call_type=='Video'){
                if(isMobile==1){
                    window.open("{{route('videocalldashboardmobile')}}?caller_profile_img="+caller_profile_pic+"&calling_profile_img="+calling_profile_pic+"&id="+obj.channelID+"&rec=false", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000"); 
                }else{
                    window.open("{{route('videocalldashboard')}}?caller_profile_img="+caller_profile_pic+"&calling_profile_img="+calling_profile_pic+"&id="+obj.channelID+"&rec=false", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000"); 
                }
                 
          
              }else {
                  
                    if(isMobile==1){
                         window.open("{{route('audiocalldashboardmobile')}}?caller_profile_img="+caller_profile_pic+"&calling_profile_img="+calling_profile_pic+"&id="+obj.channelID+"&rec=false", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");  
                    }else{
                     window.open("{{route('audiocalldashboard')}}?caller_profile_img="+caller_profile_pic+"&calling_profile_img="+calling_profile_pic+"&id="+obj.channelID+"&rec=false", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000"); 
                    }
              }


          // var obj = JSON.parse(data);
          //  if(obj.ConnectingVideoCall=='true'){
          //  document.getElementById("rightFrameControll").style.display='none';
          // // document.getElementById("leftPanel").style.width='100%';
          //  document.getElementById("connMessage").innerHTML="Connecting..........."
          //  document.getElementById("RightPanelVideoFrame").style.display="block";
          //  channelName=obj.channelID;
         //   init();
             
          
           // }
              
            
          
    },error:function(xhr, status, error){ 
      alert(xhr.responseText);
    }
        });
   }




















    </script>

    @include('SetActive')

    <script>
    chatDialogBox = "true";
    chatOnInbox = "false";
    </script>

  @include('CheckVideoCallStatus')
  @include('messageAjaxHomePage')


</html>