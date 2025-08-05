<?php
session_start();





use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostLike;
use App\Models\Follower;
use App\Models\PostJob;
use App\Models\Live_Chat;
use App\Models\Chat_History;
use App\Models\comments_adds;
use App\Models\social_media_link;
use App\Models\profile_images;
use App\Models\diploma_education;
use App\Models\WorkingExperience;
use App\Models\UserLiveStatus;
use App\Models\profile_image_change_record;


$collapserCounter = 0;

$viewJobPost = Session::get('viewjobpost');
if ($viewJobPost == 'yes') {
   Session::put('viewjobpost', '');
}

$messageIndex = 0;
$Session_Email_id = Session::get('emailId');
$userArrayList = array();
// Remove Query here and paste it on home controller
$showChat=false;
if(isset($chatHistory)){
   $showChat=true;
}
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
   <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
   <script src="js/countrypicker.js"></script>
   <script type="text/javascript" src="js/custom.js"></script>
   <script type="text/javascript" src="js//url.js"></script>
   <style type="text/css">
      /* hide scrollbar but allow scrolling */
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

      .postPanel {
         color: #2D3E50;
         font-family: 'Avenir';
         font-size: 26px;
         font-weight: bold;
      }

    
   </style>

</head>
<script type="text/javascript">
   var displayMessageDialgo = 'false';
   function scrollToBottomAuto() {
      var refreshIntervalId = setInterval(function() {
         const element = document.getElementById('scc');
         element.scrollTop = element.scrollHeight;
       var isShowChat='<?php echo  $showChat;?>';
         if (isShowChat==true) {
            $("html, body").animate({scrollTop: $(document).height()-$(window).height()}); 
            document.getElementById("user_pic").style.display='block';
         }
        
         clearInterval(refreshIntervalId);

      }, 1000);

   }

   window.onresize = resize;

   function resize() {
     
   }
</script>

<body  onkeypress="handleEnterKey(event)">
   <input type="hidden" value="<?php echo $email_id ?>" id="userEmail">
   <?php
   if ($acountType == "org") {

   ?>
      @include('homedesktopheaderorg')
   <?php
   } else {
   ?>
      @include('homedesktopheader')
   <?php
   }

   ?>

<div class="main-chat-area mt-4">
<div class="container">
<div class="chat-container bg-white border">
            <div class="chat-row" >
               <div class="chat-sidebar" >
                  <div class="chat-sidebar-header">
                     <div class="user-avatar1"><img src="{{$profile_image}}" height="50px" width="50px" style="border-radius: 50%;" /></div>

                     <svg xmlns="http://www.w3.org/2000/svg" width="29.264" height="25.606" viewBox="0 0 29.264 25.606">
                        <path id="comment-dots" d="M14.632,32C6.55,32,0,37.321,0,43.888a10.552,10.552,0,0,0,3.258,7.47A14.54,14.54,0,0,1,.126,56.834a.454.454,0,0,0-.086.5.448.448,0,0,0,.417.274,13.071,13.071,0,0,0,8.036-2.938,17.432,17.432,0,0,0,6.139,1.109c8.082,0,14.632-5.321,14.632-11.888S22.714,32,14.632,32ZM7.316,45.717a1.829,1.829,0,1,1,1.829-1.829A1.827,1.827,0,0,1,7.316,45.717Zm7.316,0a1.829,1.829,0,1,1,1.829-1.829A1.827,1.827,0,0,1,14.632,45.717Zm7.316,0a1.829,1.829,0,1,1,1.829-1.829A1.827,1.827,0,0,1,21.948,45.717Z" transform="translate(0 -32)" fill="#999" />
                     </svg>
                  </div>
                  <div class="px-3 py-2">

                     <input type="text" class="form-control" placeholder="Search..." />
                  </div>
                  <div class="chat-contacts">


                     @foreach ($inboxChatSend as $user)

                     <?php
                     $rec_mail = $user->receiver_email;
                     array_push($userArrayList, $rec_mail);
                     $lastRecDate = "";
                     $latestMessage = "";
                     $mailLaset = Chat_History::where([['sender_email', '=', $rec_mail], ['receiver_email', $Session_Email_id]])->orderBy('id', 'desc')->get();
                     $mailRecCount = $mailLaset->count();

                     if ($mailRecCount > 0) {
                        foreach ($mailLaset as $rowlast) {

                           $lastRecDate = $rowlast['created_at'];
                           $latestMessage = $rowlast['sended_text'];
                           break;
                        }
                     }


                     $lastRecDate = date('d-m-Y', strtotime($lastRecDate));
                     $mailCount = Live_Chat::where([['sender_email', '=', $rec_mail], ['receiver_email', $Session_Email_id]])->get();


                     $mailRecCount = $mailCount->count();

                     $isLive = 'false';
                     $resultLiveStatus =  UserLiveStatus::where('user_email',  $rec_mail)->get();
                     if ($resultLiveStatus) {
                        foreach ($resultLiveStatus as $row) {
                           $timeStmp = $row["updated_at"] . '';
                           $date = date('Y-m-d H:i:s') . '';
                           $timeFirst  = strtotime($timeStmp);
                           $timeSecond = strtotime($date);
                           $differenceInSeconds = $timeSecond - $timeFirst;
                           if ($differenceInSeconds < 15) {
                              $isLive = 'true';
                           }
                        }
                     }
                     $orgName="";
                     $resultForOrg = Organisation::where('email_id', $rec_mail)->get();
                     if (count($resultForOrg) > 0) {
                         foreach ($resultForOrg as $rowOrg) {
                         $orgName=$rowOrg["entreprise_name"];
                           break;
                        }
                        }
                     if(strlen($orgName)==0){
                        $orgName=$user->full_name_sender;
                     }
                     ?>
                     <a href="{{route('ShowUserMessages')}}?userEmailId=<?php echo $rec_mail ?>" class="single-contact">
                        <?php
                        if ($isLive == 'true') {
                        ?>
                           <img src="logos/live.png" width="10" height="10" style="margin-bottom:35px;" id="<?php echo $rec_mail ?>LiveStatus" />
                        <?php
                        } else {
                        ?>
                           <img src="logos/notlive.png" width="10" height="10" style="margin-bottom:35px;" id="<?php echo $rec_mail ?>LiveStatus" />
                        <?php
                        }
                        ?>
                        <div class="contact-avatar">
                           <img src="ProfileImages/Images/<?php echo $user->profile_img_sender; ?>" alt="" width="50" height="50" style="border-radius: 50%;">

                        </div>
                        <div class="contact-short-chat">
                           <div class="inner1">
                              <div class="text-mini"><?php echo $orgName;?></div>

                              <div class="text-mini line-clamp1"><?php echo $latestMessage; ?></div>
                           </div>

                           <div class="inner2 text-mini"><?php echo $lastRecDate; ?></div>
                        </div>
                     </a>


                     @endforeach

                     @foreach ($inboxChatRec as $user)
                     <?php
                     $sender_mail = $user->sender_email;

                     if (in_array($sender_mail, $userArrayList)) {
                        continue;
                     }

                     $lastRecDate = "";
                     $latestMessage = "";
                     $mailLaset = Chat_History::where([['sender_email', '=', $sender_mail], ['receiver_email', $Session_Email_id]])->orderBy('id', 'desc')->get();
                     $mailRecCount = $mailLaset->count();

                     if ($mailRecCount > 0) {
                        foreach ($mailLaset as $rowlast) {

                           $lastRecDate = $rowlast['created_at'];
                           $latestMessage = $rowlast['sended_text'];
                           break;
                        }
                     }
                     $lastRecDate = date('d-m-Y', strtotime($lastRecDate));
                     $mailCount = Live_Chat::where([['sender_email', '=', $sender_mail], ['receiver_email', $Session_Email_id]])->get();
                     $mailRecCount = $mailCount->count();


                     $isLive = 'false';
                     $resultLiveStatus =  UserLiveStatus::where('user_email',  $sender_mail)->get();
                     if ($resultLiveStatus) {
                        foreach ($resultLiveStatus as $row) {

                           $timeStmp = $row["updated_at"] . '';
                           $date = date('Y-m-d H:i:s') . '';
                           $timeFirst  = strtotime($timeStmp);
                           $timeSecond = strtotime($date);
                           $differenceInSeconds = $timeSecond - $timeFirst;
                           if ($differenceInSeconds < 15) {
                              $isLive = 'true';
                           }
                        }
                     }
                     ?>
                     <a href="{{route('ShowUserMessages')}}?userEmailId=<?php echo $sender_mail ?>" class="single-contact">
                        <?php
                        if ($isLive == 'true') {
                        ?>
                           <img src="logos/live.png" width="10" height="10" style="margin-bottom:35px;" id="<?php echo $sender_mail ?>LiveStatus" />
                        <?php
                        } else {
                        ?>
                           <img src="logos/notlive.png" width="10" height="10" style="margin-bottom:35px;" id="<?php echo $sender_mail ?>LiveStatus" />
                        <?php
                        }
                        ?>
                        <div class="contact-avatar">
                           <img src="ProfileImages/Images/<?php echo $user->profile_img; ?>" alt="avatar" />
                        </div>
                        <div class="contact-short-chat">
                           <div class="inner1">
                              <div class="text-mini">{{ $user->full_name }}</div>

                              <div class="text-mini line-clamp1"><?php echo  $latestMessage; ?></div>
                           </div>
                           <div class="inner2 text-mini"><?php echo   $lastRecDate; ?></div>
                        </div>
                     </a>

                     @endforeach
                  </div>
               </div>



               <div class="main-chat-box">
                  <div class="main-chat-box-header">
                     <div class="inner1">
                        <div class="contact-avatara">
                           <img src="{{$senderProfilePic}}" alt="" width="50px" height="50px" style="border-radius: 50%;display:none;" id="user_pic" />
                        </div>
                        <div class="contact-info">
                           <div class="user-name text-mini">{{$sender_full_name}}</div>
                           <div class="user-status" style="line-height: 16px;">{{$isUserAlive}}</div>
                        </div>
                     </div>
               
                  </div>


                  <div class="main-chat-box-body" >
                     <div class="users-conversation" id="scc">


                        <?php
                        $messageDate = "";
                        $foundNewDate = false;
                        ?>
                        <div id="ChatDialogBox">
                           @isset($chatHistory)
                           @foreach( $chatHistory as $chat)
                           <script type="text/javascript">
                              displayMessageDialgo = 'true';
                           </script>
                           <?php




                           $datetime = $chat->created_at;

                           $getOnlyDate = date('d-M-Y', strtotime($datetime));
                           $onlytime = date('h:i A', strtotime($datetime));

                           if ($messageDate != $getOnlyDate) {

                              $messageDate = $getOnlyDate;
                              $foundNewDate = true;
                           }

                           if ($foundNewDate == true) {

                           ?>
                              <div class="chat-separator">
                                 <div> <span><?php echo  $getOnlyDate; ?></span></div><br>
                              </div>
                           <?php
                              $foundNewDate = false;
                           }

                           if ($Session_Email_id != $chat->sender_email) {
                           ?>


                         
                              <div class="single-message-box">
                                 <br>
                                 <div class="single-message-box-inner left">
                                    <div class="avatarr" height="50px" width="50px"><img src="ProfileImages/Images/<?php echo $chat->profile_img; ?>" alt="" height="50px" width="50px" style="border-radius: 50%;"/></div>

                                    <div class="single-message">
                                       <div>{{ $chat->sended_text }}</div>
                                       <div style="font-size:12px;text-align:right;">{{ $onlytime}}</div>



                                    </div>
                                 </div>
                              </div>
                           <?php
                           } else {
                           ?>
                              <div class="single-message-box">
                                 <div class="single-message-box-inner right">
                                    <div class="avatarr" height="50px" width="50px"><img src="ProfileImages/Images/<?php echo $chat->profile_img; ?>" alt="" height="50px" width="50px" style="border-radius: 50%;"/></div>
                                    <div class="single-message">
                                       <div>{{ $chat->sended_text }}</div>
                                       <div style="font-size:12px;text-align:right;">{{ $onlytime}}</div>

                                    </div>
                                 </div>
                              </div>

                           <?php
                           }
                           ?>
                           @endforeach

                           @endisset
                        </div>
                
                     </div>
                     <div class="message-box py-4 px-3 p-md-4" style="display:none;" id="messageSendingFrame">
                        <form>
                 
                           <div class="w-100">
                              <input type="text" class="form-control" id="sendSMS" name="sendSMS" placeholder="Type your message..." />
                           </div>
                           <div class="message-actions">
                             
                              <a href="#" class="send-msg-btn" id="sendMessageOnEnterKey" onclick="appendChat();">

                                 <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" >
                                    <g data-name="Group 6777" transform="translate(-1681.999 -1108)" >
                                       <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z" transform="translate(1681.999 1108)" fill="#14213d" />
                                       <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send" d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z" transform="translate(1685.495 1114.497)" fill="#fff" />
                                    </g>
                                 </svg>
                              </a>
                           </div>
                        </form>
                     </div>
                  </div>






 </div>
 </div>
 </div>
 </div>
 </div>

 <div class="single-message-box" id="appendedTextBlock" style="display:none;">
      <div class="single-message-box-inner right">
         <div class="avatarr" height="50px" width="50px"><img src="" alt="" id="senderUserProfilePic" height="50px" width="50px" style="border-radius: 50%;" />  </div>
         
<div class="single-message">
            <div id="senderUserTextMessage"></div>
            <div id="senderUserTextMessageTime" style="font-size:12px;text-align:right;"></div>

            </div>
         </div>
      </div>
   

   <div class="single-message-box" id="appendedTextBlockSender" style="display:none;">
      <div class="single-message-box-inner left">
         <div class="avatarr" height="50px" width="50px"><img src="" alt="" id="senderUserProfilePicSender" height="50px" width="50px" style="border-radius: 50%;"/></div>
         <div class="single-message">
            <div id="senderUserTextMessageSender"></div>
            <div id="senderUserTextMessageSenderTime" style="font-size:12px;text-align:right;"></div>

         </div>
      </div>
   </div>
</body>
<script>
   function stillWorkingWorkingExp(id) {

      if (id == 'stillWorkingWorkingExp1') {
         document.getElementById("stillWorkingWorkingExp2").checked = false;
         document.getElementById("stillWorkingWorkingExp3").checked = false;
         if (document.getElementById("stillWorkingWorkingExp1").checked == false) {
            document.getElementById("yeartoWorkExp1").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp1").value = 0;
         } else {
            document.getElementById("yeartoWorkExp1").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp1").value = 1;
         }
         document.getElementById("yeartoWorkExp2").style.display = 'block';
         document.getElementById("yeartoWorkExp3").style.display = 'block';
      }
      if (id == 'stillWorkingWorkingExp2') {
         document.getElementById("stillWorkingWorkingExp1").checked = false;
         document.getElementById("stillWorkingWorkingExp3").checked = false;
         if (document.getElementById("stillWorkingWorkingExp2").checked == false) {
            document.getElementById("yeartoWorkExp2").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp2").value = 0;
         } else {
            document.getElementById("yeartoWorkExp2").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp2").value = 1;
         }

         document.getElementById("yeartoWorkExp1").style.display = 'block';
         document.getElementById("yeartoWorkExp3").style.display = 'block';

      }
      if (id == 'stillWorkingWorkingExp3') {
         document.getElementById("stillWorkingWorkingExp1").checked = false;
         document.getElementById("stillWorkingWorkingExp2").checked = false;

         if (document.getElementById("stillWorkingWorkingExp3").checked == false) {
            document.getElementById("yeartoWorkExp3").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp3").value = 0;
         } else {
            document.getElementById("yeartoWorkExp3").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp3").value = 1;
         }
         document.getElementById("yeartoWorkExp1").style.display = 'block';
         document.getElementById("yeartoWorkExp2").style.display = 'block';
      }

   }


   function stillWorking(id) {

      if (id == 'stillworking1') {
         document.getElementById("stillworking2").checked = false;
         document.getElementById("stillworking3").checked = false;
         if (document.getElementById("stillworking1").checked == false) {
            document.getElementById("yearto1").style.display = 'block';
            document.getElementById("stillworking1").value = 0;
         } else {
            document.getElementById("yearto1").style.display = 'none';
            document.getElementById("stillworking1").value = 1;
         }
         document.getElementById("yearto2").style.display = 'block';
         document.getElementById("yearto3").style.display = 'block';
      }
      if (id == 'stillworking2') {
         document.getElementById("stillworking1").checked = false;
         document.getElementById("stillworking3").checked = false;
         if (document.getElementById("stillworking2").checked == false) {
            document.getElementById("yearto2").style.display = 'block';
            document.getElementById("stillworking2").value = 0;
         } else {
            document.getElementById("yearto2").style.display = 'none';
            document.getElementById("stillworking2").value = 1;
         }

         document.getElementById("yearto1").style.display = 'block';
         document.getElementById("yearto3").style.display = 'block';

      }
      if (id == 'stillworking3') {
         document.getElementById("stillworking1").checked = false;
         document.getElementById("stillworking2").checked = false;

         if (document.getElementById("stillworking3").checked == false) {
            document.getElementById("yearto3").style.display = 'block';
            document.getElementById("stillworking3").value = 0;
         } else {
            document.getElementById("yearto3").style.display = 'none';
            document.getElementById("stillworking3").value = 1;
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


   function selectOldProfileImage(image_name) {

      document.getElementById("updateProfileImage").src = "ProfileImages/Images/" + image_name;
      document.getElementById('confirmUploadFromOld').style.display = "block";
      document.getElementById("closePreviousImages").click();
      document.getElementById('imageName').value = image_name;

   }


   function updateProfileImageFromPrevious() {
      var imageName = document.getElementById('imageName').value;
      document.getElementById("original_profile_image").src = "ProfileImages/Images/" + imageName;


      window.location = "{{ route('UpdateProfileImageFromOldImages.get') }}?imageName=" + imageName;








   }


   function PreviewImagetOnChange() {
      var fileName = document.getElementById('customFile').value;
      document.getElementById('confirmUploadFromOld').style.display = "none";

      if (fileName.includes(".png") || fileName.includes(".jpg") || fileName.includes(".jpeg")) {
         var oFReader = new FileReader();
         oFReader.readAsDataURL(document.getElementById("customFile").files[0]);

         oFReader.onload = function(oFREvent) {
            document.getElementById("updateProfileImage").src = oFREvent.target.result;

         };
      } else {
         document.getElementById('customFile').value = null;
      }

      document.getElementById('confirmUpload').style.display = "block";

   };



   function addComments(postID) {

      var email_id = document.getElementById("postEmailid").value;
      var commentsTxt = document.getElementById("commentsBox" + postID).value;

      document.getElementById("commentsBox" + postID).value = '';
      document.getElementById("addCommentuser" + postID).innerHTML = commentsTxt;


      var dateTimee = '<?php echo date("d-m-y h:i:s"); ?>';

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

               document.getElementById("addComment1" + postID).style.display = "block";
               document.getElementById("addComment2" + postID).style.display = "block";
               document.getElementById("commentsDateTime" + postID).innerHTML = dateTimee;

            }

         },
         error: function(xhr, status, error) {
            alert(xhr.responseText);
         }
      });
   }










   function deleteSocialMediaLink(rowid) {

      document.getElementById(rowid).style.display = "none";
      if (rowid == 'personalFacebook') {
         sendReqToDelete('facebook');
      }
      if (rowid == 'personalLinkdin') {
         sendReqToDelete('linkdin');
      }
      if (rowid == 'personalInstagram') {
         sendReqToDelete('instagram');
      }
      if (rowid == 'personalYoutube') {
         sendReqToDelete('youtube');
      }
      if (rowid == 'personalGithub') {
         sendReqToDelete('github');
      }
      if (rowid == 'personalArtstation') {
         sendReqToDelete('artstation');
      }
      if (rowid == 'personaltwiter') {
         sendReqToDelete('twitter');
      }

   }

   function sendReqToDelete(type) {

      $.ajax({
         type: 'POST',
         url: "{{ route('deleteLink.post') }}",
         data: {
            'linkType': type
         },
         success: function(response) {



         },
         error: function(xhr, status, error) {
            alert(xhr.responseText);
         }
      });
   }





   function addFollows(personEmail) {
      var valueShow = document.getElementById('followLink' + personEmail).innerHTML;


      if (valueShow == '<b>Follow</b>') {
         $.ajax({
            type: 'POST',
            url: "{{ route('addFollows.post') }}",
            data: {
               'email_id': personEmail
            },
            success: function(response) {
               document.getElementById('followLink' + personEmail).innerHTML = '<b>UnFollow</b>';
               var countt = document.getElementById('countFollow' + personEmail).innerHTML;
               if (countt.includes("k")) {

               } else {
                  var d = parseInt(countt);
                  d = d + 1;
                  document.getElementById('countFollow' + personEmail).innerHTML = d + '';

               }


               //



            },
            error: function(xhr, status, error) {
               alert(xhr.responseText);
            }
         });
      } else if (valueShow == '<b>UnFollow</b>') {
         $.ajax({
            type: 'POST',
            url: "{{ route('addUnFollows.post') }}",
            data: {
               'email_id': personEmail
            },
            success: function(response) {
               document.getElementById('followLink' + personEmail).innerHTML = '<b>Follow</b>';
               var countt = document.getElementById('countFollow' + personEmail).innerHTML;
               if (countt.includes("k")) {

               } else {
                  var d = parseInt(countt);
                  d = d - 1;
                  document.getElementById('countFollow' + personEmail).innerHTML = d + '';

               }


               //



            },
            error: function(xhr, status, error) {
               alert(xhr.responseText);
            }
         });


      }
   }








   function addFollowsForFollowerss(personEmail) {

      var valueShow = document.getElementById(personEmail).innerHTML;



      if (valueShow == 'Follow') {
         $.ajax({
            type: 'POST',
            url: "{{ route('addFollows.post') }}",
            data: {
               'email_id': personEmail
            },
            success: function(response) {
               document.getElementById(personEmail).innerHTML = 'UnFollow';

               var counted = document.getElementById('FollowerCountLoginUsers').innerHTML;
               let index = emailArray.indexOf(personEmail);

               followInfo[index] = "true";

               if (counted.indexOf("k") === -1) {
                  var b = parseInt(counted);
                  b = b + 1;
                  document.getElementById('FollowerCountLoginUsers').innerHTML = b;


               }
               var counted = document.getElementById('follwerCounting' + personEmail).innerHTML;
               if (counted.indexOf("k") === -1) {
                  var b = parseInt(counted);
                  b = b + 1;
                  document.getElementById('follwerCounting' + personEmail).innerHTML = b;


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
               document.getElementById(personEmail).innerHTML = 'Follow';
               var countt = document.getElementById(personEmail).innerHTML;

               var counted = document.getElementById('FollowerCountLoginUsers').innerHTML;

               let index = emailArray.indexOf(personEmail);

               followInfo[index] = "false";
               if (counted.indexOf("k") === -1) {
                  var b = parseInt(counted);
                  b = b - 1;
                  document.getElementById('FollowerCountLoginUsers').innerHTML = b;


               }
               var counted = document.getElementById('follwerCounting' + personEmail).innerHTML;
               if (counted.indexOf("k") === -1) {
                  var b = parseInt(counted);
                  b = b - 1;
                  document.getElementById('follwerCounting' + personEmail).innerHTML = b;


               }


            },
            error: function(xhr, status, error) {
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






      var objXMLHttpRequest = new XMLHttpRequest();
      objXMLHttpRequest.onreadystatechange = function() {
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
         objXMLHttpRequest.open('GET', '/FollowsAddToDb?emailID=' + emailID + '&followerEmailId=' +
            followerEmailID);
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
   var count = 0;

   function UploadClick() {

      var len = document.getElementById("uploadImg").files.length;
      if (len == 0) {

         document.getElementById('uploadImg').click();
      } else {

         len = document.getElementById("uploadImg1").files.length;
         if (len == 0) {
            document.getElementById('uploadImg1').click();
         } else {
            len = document.getElementById("uploadImg2").files.length;
            if (len == 0) {
               document.getElementById('uploadImg2').click();
            } else {
               len = document.getElementById("uploadImg3").files.length;
               if (len == 0) {
                  document.getElementById('uploadImg3').click();
               } else {
                  len = document.getElementById("uploadImg4").files.length;
                  if (len == 0) {
                     document.getElementById('uploadImg4').click();
                  } else {
                     len = document.getElementById("uploadImg5").files.length;
                     if (len == 0) {
                        document.getElementById('uploadImg5').click();
                     } else {
                        len = document.getElementById("uploadImg6").files.length;
                        if (len == 0) {
                           document.getElementById('uploadImg6').click();
                        } else {
                           len = document.getElementById("uploadImg7").files.length;
                           if (len == 0) {
                              document.getElementById('uploadImg7').click();
                           } else {
                              len = document.getElementById("uploadImg8").files.length;

                              if (len == 0) {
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


   function clearImages() {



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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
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
         document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
      }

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
               document.getElementById("likeButton" + postID).src = "ProfileImages/icons/likegreen.png";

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
</script>

<script type="text/javascript">
   var vister_email = "<?php echo $toWhomWithChatEmail; ?>";
   var profile_pic = "<?php echo $profile_image; ?>";

   function appendChat() {

      var text = document.getElementById("sendSMS").value;
      if(text.length==0){
          return;
      }
      document.getElementById("sendSMS").value = "";
      document.getElementById('senderUserProfilePic').src = profile_pic;
      document.getElementById('senderUserTextMessage').innerText = text;


      document.getElementById('senderUserTextMessageTime').innerText = '<?php echo  date('h:i A'); ?>';
      const elem = document.getElementById('appendedTextBlock');
      elem.style.display = 'block';
      const clonee = elem.cloneNode(true);
      document.getElementById('ChatDialogBox').appendChild(clonee);
      elem.style.display = 'none';
     // disableScroll();
         $("html, body").animate({scrollTop: $(document).height()-$(window).height()}); 

      const element = document.getElementById('scc');
       element.scrollTop = element.scrollHeight;

      $.ajax({
         type: 'POST',
         url: "{{route('submitChat.post')}}",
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
   function disableScroll() {
            // Get the current page scroll position
            scrollTop =
                window.pageYOffset ||
                document.documentElement.scrollTop;
            scrollLeft =
                window.pageXOffset ||
                document.documentElement.scrollLeft,
 
                // if any scroll is attempted,
                // set this to the previous value
                window.onscroll = function () {
                    window.scrollTo(scrollLeft, scrollTop);
                };
        }
   function handleEnterKey(e){

        if(e.keyCode === 13){
            e.preventDefault(); // Ensure it is only this code that runs

           var chat1=document.getElementById("sendSMS").value;
        
            if(chat1.length>0){
      
                document.getElementById("sendMessageOnEnterKey").click();
            }
            
        }
    }
   
   
   
</script>
@include('CheckVideoCallStatus')
@include('messageAjaxinboxPage')

<script>
   chatOnInbox = "true";
</script>

</html>