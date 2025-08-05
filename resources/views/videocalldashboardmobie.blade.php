<?php

$userInfo = Session::get('userInfo');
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



<style>
    
 .fullScreen {
  width: 100%;
}
    
    
.half {
  width: 50%;
}
</style>

</head>
<body>

<audio id="ringingTone" style="display:none;" preload loop>
  <source src="logos/ringing_tone.wav" type="audio/ogg">

</audio> 
<div class="container-fluid" style="width:100%;padding:0%">
<div class="row" style="background-color: black;">
<div class="col-12 text-center">

     <div style="margin-left:0px;padding:0px;border-bottom:1px solid white;">
         
        <img src="<?php echo $_GET['calling_profile_img'];?>" id="calling_to_person_img_top" width="40" height="40"  style="border-radius: 50%;margin-left:20px;"> <label style="color:white;"><b>........</b></label>
        <img src="videocallicons\ring.png"  width="40" height="40"  style="padding:0px;  border-radius: 50%;"><label  style="color:white;"><b>........</b></label>
        <img src="<?php echo $_GET['caller_profile_img'];?>"  width="40" height="40"  style="padding:0px;  border-radius: 50%;">
     </div>
   
  </div>

</div>
    
</div>

<div class="container-fluid" style="width:100%;height:100vh;">

      <div class="row" style="background-color:black;height:45vh;" id="ChatFrame">
             <div class="col-12 min-vh-50"  id="leftPanel">
               <div class="row h-50" style="text-align: center;" >
               <div class="col-12  my-auto">
  
               <div id="LeftPanelVideoFrame"  style="width:100%;height:50vh;display:none;">
               <div class="video__container" id="user-container-remote" style="width:100%;height:50vh;">
                      <div class="video-player" id="user-remote"  style="width:100%;height:50vh;"></div>
                   </div>
               </div>
               <!-- <video class="video-player" id="user-2" autoplay playsinline style="display: none;background-color:black;  ;"></video> -->
               <div id="leftFrameControll" style="margin-top:80px;">
                  <label style="color: #43fb03 ;font-size:15px;"><b id="connMessage">Calling To.................</b></label><br><br>
                  <img src="<?php echo  $_GET['calling_profile_img'];?>"  id="calling_to_person_img" width="80" height="80"  style="padding:0px;  border-radius: 50%;"> <br>
                  <label style="color:  white  ;font-size:25px;"><b id="calling_to_person_name"></b></label>
               </div>   
                <div class="row" style="position: absolute;-webkit-transform: translate(140%, 210%); transform: translate(140%, 210%);width:50%;" >
              
             </div>
              </div>
             </div>
         </div>
         </div>


         <div class="row" style="background-color:black;height:60vh;" id="ChatFrame">
             <div class="col-12 min-vh-60"  id="leftPanel">
               <div class="row h-50" style="text-align: center;" >
               <div class="col-12  my-auto">
  
               <div id="RightPanelVideoFrame" >
               <div class="video__container" id="user-container-local" >
                      <div class="video-player" id="user-local" style="width:100%;height:50vh;" ></div>
                </div>
             </div>

           
              </div>
             </div>


             <div id="controls" style="transform: translate(-30%, 50%);">
                 <div class="control-container" id="video-call-btn"  style="width:55px;height:55px;" onclick="shareVideoMobile();">
                    <img src="videocallicons/camera.png"  id="camera"  style="width:20px;height:20px;"/>
                 </div>
                 <div class="control-container" id="mic-btn" style="width:55px;height:55px;" onclick="toggleAudio();">
                    <img src="videocallicons/mic.png"  id="mic" style="width:20px;height:20px;"/>
                 </div>
        
                <div class="control-container" id="leave-btn" onclick=" leftConversation();" style="width:55px;height:55px;">
                    <img src="videocallicons/phone.png"  id="sharedScreen" style="width:20px;height:20px;"/>
                </div>
            
                <?php
                     if ($userInfo["acountType"] == "org") {
                       ?>
           <div class="control-container" id="leave-btn"  onclick="startRec();">
                    <img src="videocallicons/rec.png"  id="recordingDot" style="width:40px;height:40px"/>
           </div>
            
                 <?php
                       }else{
                        ?>

                        
                    
                         <?php
                       }
                  ?>
                
              </div> 
         </div>
         </div>

         </div> 

    <!-- MessageModel.................................................................................................. -->
    <div class="modal fade" id="confirm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document" style="width:95%;">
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
                var  recordingDotThread;
                    
                window.moveTo(0, 0);
                 setTimeout("showFrame()", 3000);
               function showFrame() {

                   var callerType='<?php echo $_GET['rec'];?>';
                 
                if(callerType==true){
                
                  channelName='<?php echo $_GET['id'];?>';
                 // DeleteVideoCallEntryFromDB(channelName);
                  document.getElementById("connMessage").innerHTML="Calling By..............";
                  init('rec','mobile');  
                }else{
                  channelName='<?php echo $_GET['id'];?>';
                  init('sender','mobile');  
                }
      
               }
       
              setTimeout(function() {
            //   document.getElementById("ringingTone").play();
                
                  },3 * 1000); 

                  
          function closeWindows(){
            $('#confirm').modal('show');
          }

          function leftConversation() {
          document.getElementById("endCall").play();
          setTimeout(()=> {
                   window.close(); 
           }
           ,300); 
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
    var isfullScreen=false;
    
    function toggleFullScreen(){
        if(isfullScreen==false){
        isfullScreen=true;
         document.getElementById('rightPanel').style.display='none';
         var element = document.getElementById("leftPanel");
                element.classList.remove("half");
         element.classList.add("fullScreen");
        }else{
         isfullScreen=false;
        document.getElementById('rightPanel').style.display='block';
         var element = document.getElementById("leftPanel");
               element.classList.remove("fullScreen");
         element.classList.add("half");
            
        }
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