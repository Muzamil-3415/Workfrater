<?php


//$videoCallInfo = Session::get('VideoCallInfo');

//$userInfo = Session::get('userInfo');
?>

<!DOCTYPE html>
<html>
<head>
       <!-- links and scripts -->
       <title>Workfrater</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/videocall.css">
    <script src='js//videocall.js'></script>
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

</head>
<body>
<audio id="ringingTone" style="display:none;" preload loop>
  <source src="logos/ringing_tone.wav" type="audio/ogg">

</audio> 

<div class="container-fluid" style="width:100%;padding:0%">
<div class="row" style="background-color: black;">

<div class="col-12 text-center" >
<div>
        <img src="<?php echo $_GET['calling_profile_img'];?>" id="calling_to_person_img_top" width="50" height="50"  style="padding:0px;  border-radius: 50%; border:3px solid white;"> <label style="color:white;"><b>........</b></label>
        <img src="videocallicons\ring.png"  width="50" height="50"  style="padding:0px;  border-radius: 50%; border:3px solid white;"><label  style="color:white;"><b>........</b></label>
        <img src="<?php echo $_GET['caller_profile_img'];?>"  width="50" height="50"  style="padding:0px;  border-radius: 50%; border:3px solid white;">
</div>
</div>
</div>

    
      
</div>

<div class="container-fluid" style="width:100%;">
      
    
      <div class="row" style="background-color:black;width:103%;height:100vh;" id="ChatFrame">
             <div class="col-6 " style="border:3px solid white;" id="leftPanel">
               <div class="row h-100" style="text-align: center;" >
               <div class="col-12  my-auto">
  
               <div id="LeftPanelVideoFrame"  style="width:100%;height:100vh;display:none;">
               <div class="video__container" id="user-container-remote" style="width:100%;height:100vh;">
                      <div class="video-player" id="user-remote"  style="width:100%;height:100vh;"></div>
                   </div>
               </div>
               <!-- <video class="video-player" id="user-2" autoplay playsinline style="display: none;background-color:black;  ;"></video> -->
               <div id="leftFrameControll" style="transform: translateY(-10%);">
                  <label style="color: #43fb03 ;font-size:25px;display:none;" id="connMessage"><b  >Audio Calling To.................</b></label><br><br>
                  <img src="<?php echo $_GET['calling_profile_img'];?>"  id="calling_to_person_img" width="150" height="150"  style="padding:0px;  border-radius: 50%; border:5px solid white;"> <br>
                  <label style="color:  white  ;font-size:25px;"><b id="calling_to_person_name"></b></label>
               </div>   
               </div> 
               </div>
      
             </div>
  
  
             <div class="col-6" id="rightPanel" style="border:3px solid white;">
             <div class="row" style="text-align: center;">
               <div class="col-12  my-auto" style="padding:0;">
               <div id="RightPanelVideoFrame"  style="width:100%;height:100vh;display:none;">
               <div class="video__container" id="user-container-local" style="width:100%;height:100vh;">
                      <div class="video-player" id="user-local"  style="width:100%;height:100vh;"></div>
                   </div>
               </div>
               <div id="rightFrameControll" style="position: fixed;
                 top: 54%;
                 left: 70%;
                 transform: translateY(-50%);">
               <!-- <video class="video-player" id="user-1" autoplay playsinline style="margin-top:0px;display:none;background-color:black;height:100vh;"></video> -->
               <label style="color: #43fb03 ;font-size:25px;"><b id="login_user_name"></b></label><br><br>
                 <label style="color: #43fb03 ;font-size:25px;display:none;" id="connMessage1"><b>Audio Calling To.........</b></label><br><br>
                  <img src="<?php echo $_GET['caller_profile_img'];?>"  width="150" height="150"  style="padding:0px;  border-radius: 50%; border:5px solid white;"> <br><br>
                  <!-- <button type="button" onclick="MakeCallRequest();"
                                          class="btn btn-danger" style="width:40%;height:50px;">
                                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="20"
                                              fill="currentColor" class="bi bi-camera-video" viewBox="0 0 16 16">
                                              <path fill-rule="evenodd"
                                                  d="M0 5a2 2 0 0 1 2-2h7.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 4.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 13H2a2 2 0 0 1-2-2V5zm11.5 5.175 3.5 1.556V4.269l-3.5 1.556v4.35zM2 4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H2z" />
                   </svg> Make a Call</button> -->
                  </div>
               </div>   
              </div>
  
              <div class="row" style="position: absolute;
                                     left: 50%;
                                      top: 85%;
                                     -webkit-transform: translate(-15%, -50%);
                                      transform: translate(10%, -50%);width:50%;" id="callscontolls">
               <div id="controls">
               <!--<div class="control-container" id="camera-btn"  >-->
               <!--     <img src="videocallicons/screensharing.png" id="screensharing" onclick="shareScreen();"/>-->
               <!--  </div>-->
               <!--  <div class="control-container" id="video-call-btn"  >-->
               <!--     <img src="videocallicons/camera.png" id="camera" onclick="shareVideo();"/>-->
               <!--  </div>-->
                 <div class="control-container" id="mic-btn">
                    <img src="videocallicons/mic.png" onclick="toggleAudioForAudioCall();" id="mic"/>
                 </div>
        
                <div class="control-container" id="leave-btn" onclick="closeWindows();">
                    <img src="videocallicons/phone.png"  id="sharedScreen"/>
                </div>
              </div> 
  
  
           </div> 
            
          </div>
            </div>
         </div> 


  
  
  
    <!-- MessageModel.................................................................................................. -->
    <div class="modal fade" id="confirm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #E1E8CC ;">
                    <h5 class="modal-title" id="exampleModalLabel" style="font-size:26px;"><b>Alert</b></h5>


                    </button>
                </div>
                <div class="modal-body" style="background-color: #394026 ;">
             

                 
                         <div class="row">
                        <div class="col-3"><img src="logos//alert.png"
                                style="width:80px; height:70px;border-radius:50%;"></div>
                        <div class="col-9" style="font-size:20px;font-style:bold;color:white;"><b id="alertMessage">
                                 Are Your Sure to Close The Conversation.</b></div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #E1E8CC ;">
                   <button type="button" onclick="leftConversation();" class="btn btn-primary" id="delete">Yes</button>
                           <button type="button"  onclick="closeAlert();" class="btn btn-danger">Cancel</button>
 

                </div>
            </div>
        </div>
    </div>
<!-- Confirmation Dilaog Box to left the video call................................................................................................. -->




         <script>
               var   recordingDotThread;
               setTimeout("showFrame()", 3000);
               function showFrame(){
                var callerType='<?php echo $_GET['rec'];?>';
                window.moveTo(0, 0);
                  window.resizeTo(screen.availWidth, screen.availHeight);
                if(callerType=='true'){
                  channelName='<?php echo $_GET['id'];?>';
                 // DeleteVideoCallEntryFromDB(channelName);
                document.getElementById('connMessage1').style.display='block';
                  initAudio('rec','desktop');  
                }else{
                  channelName='<?php echo $_GET['id'];?>';
                  document.getElementById('connMessage').style.display='block';
                  initAudio('sender','desktop');  
                }
                  window.moveTo(0, 0);
                  window.resizeTo(screen.availWidth, screen.availHeight);
               }

                  
          function closeWindows(){
            $('#confirm').modal('show');
          }

          function leftConversation() {
             
           document.getElementById("endCall").play();
          setTimeout(()=> {
              closeConversationAudio();
                   window.close(); 
           }
           ,400);
          }         

            function closeAlert(){
              $('#confirm').modal('hide'); 
               
            }

            var isAlreadRec=false;

    async function startRec(){
      if(isAlreadRec==true){
        clearInterval(recordingDotThread);
        clearInterval(recordingThread);
        screenCaptureStream.getTracks().forEach(function(track) {
        track.stop();
    });
        
        isAlreadRec=false;
      }else{
    //recording screen.......................................................
    screenCaptureStream = await navigator.mediaDevices.getDisplayMedia({
        video: {
            width: {
                ideal: 640,
                max: 660
            },
            height: {
                ideal: 640,
                max: 660
            },
            frameRate: 30
        },
        audio: true, // Ask to capture audio; caveat follows.
    
    
    });
  
//screen recording started here.....................................
var recordingThread;
record_and_send(screenCaptureStream, videoCount,'caller');
videoCount = videoCount + 1;

recordingThread = setInterval(() => {
    
    record_and_send(screenCaptureStream, videoCount,'caller');
    //  console.log('printing');
    videoCount = videoCount + 1;
}, 30000);

startRecordingDotBlink();
isAlreadRec=true;
}
//......................................................................
 }
var timeoutRecording;
 function record_and_send(stream, videoCount,recordingType) {
    const recorder = new MediaRecorder(stream);
    const chunks = [];
    recorder.ondataavailable = e => chunks.push(e.data);
    recorder.onstop = e => sendToServer(new Blob(chunks), videoCount,recordingType);
    timeoutRecording = setTimeout(() => recorder.stop(), 30000); // we'll have a 5s media file


    recorder.start();
}


// Screen Recording video Upload to server................
function sendToServer(blob, videoCount,recordingType) {
  

  var data = new FormData();
  data.append('video', blob); //Correct: sending the Blob itself
  data.append('videoCount', videoCount);

if(recordingType=='caller'){


  $.ajax({

      xhr: function() {
          var xhr = new window.XMLHttpRequest();

          xhr.upload.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                  var percentComplete = evt.loaded / evt.total;
                  percentComplete = parseInt(percentComplete * 100);
           
                    console.log('percentage Video UPloading:::No' +"%"+ percentComplete);
              }
          }, false);

          return xhr;
      },
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      enctype: 'multipart/form-data',
      url: "{{route('uploadScreenCaptureVideoCallPageCaller.post')}}",
      data: data,
      processData: false,
      contentType: false,
      cache: false,
      timeout: 600000,
      success: function(data) {
          //   console.log(data);
      },
      error: function(e) {
          console.log("ERROR : ", e);
      }
  });
}else{

  $.ajax({

xhr: function() {
    var xhr = new window.XMLHttpRequest();

    xhr.upload.addEventListener("progress", function(evt) {
        if (evt.lengthComputable) {
            var percentComplete = evt.loaded / evt.total;
            percentComplete = parseInt(percentComplete * 100);
     
              console.log('percentage Video UPloading:::No' +"%"+ percentComplete);
        }
    }, false);

    return xhr;
},
headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
},
type: "POST",
enctype: 'multipart/form-data',
url: "{{route('uploadScreenCaptureVideoCallPageCalling.post')}}",
data: data,
processData: false,
contentType: false,
cache: false,
timeout: 600000,
success: function(data) {
    //   console.log(data);
},
error: function(e) {
    console.log("ERROR : ", e);
}
});

}

}

//clearInterval(recordingDotThread);
function startRecordingDotBlink(){
let changeColor=false;
    recordingDotThread = setInterval(() => {
        if(changeColor==false){
            document.getElementById("recordingDot").style.backgroundColor='#a6fc05';
            changeColor=true;
        }else{
            document.getElementById("recordingDot").style.backgroundColor='#fe2f0e';
            changeColor=false;
        }
        
    

    }, 1000);
  }
    
         </script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script type="text/javascript" src="js//url.js"></script>
     @include('messageAjaxHomePage')


     @include('CheckVideoCallStatus')
     
</body>


</html>