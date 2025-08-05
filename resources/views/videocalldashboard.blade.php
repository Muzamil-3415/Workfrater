<?php
$callInformationSession =  Session::get('VideoCallInfo');
$uploadVidoeDateTime = date('Y-m-d h-i-sa');
$dateForCanvas = date('Y-m-d h:i:sa');
$session_emailId = Session::get('emailId');
$uploadVidoeDateTime = str_replace(' ', 'k', $uploadVidoeDateTime);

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
    <script src="https://cdn.webrtc-experiment.com/MediaStreamRecorder.js"></script>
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

    <script src='js//AgoraRTC_N-4.11.0.js'></script>
  <script src='js//agora-rtm-sdk-1.5.1.js'></script>
  <script src='js//videocall.js'></script>
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js//url.js"></script>
    <script src="https://www.webrtc-experiment.com/MultiStreamsMixer.js"></script>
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

     <div style="margin-left:0px;padding:0px;border:3px solid white;width:100%;">

        <img src="ProfileImages\Images\{{$callInformationSession['calling_profile_pic']}}" id="calling_to_person_img_top" width="50" height="50"  style="border-radius: 50%; border:3px solid white;margin-left:20px;"> <label style="color:white;"><b>........</b></label>
        <img src="videocallicons\ring.png"  width="50" height="50"  style="padding:0px;  border-radius: 50%; border:3px solid white;"><label  style="color:white;"><b>........</b></label>
        <img src="ProfileImages\Images\{{$callInformationSession['caller_picture']}}"  width="50" height="50"  style="padding:0px;  border-radius: 50%; border:3px solid white;">

     </div>

  </div>

</div>
</div>

<div class="container-fluid" style="width:100%;">
      <div class="row" style="background-color:white;width:103%;height:100vh;" id="ChatFrame">
             <div class="col-6" style="border:3px solid white;" id="leftPanel">
               <div class="row h-100" style="text-align: center;" >
               <div class="col-12  my-auto">

               <div id="LeftPanelVideoFrame"  style="width:100%;height:100vh;display:none;">
               <div class="video__container" id="user-container-remote" style="width:100%;height:100vh;">
                      <div class="video-player" id="user-remote"  style="width:100%;height:100vh;"></div>
                   </div>

                 <div class="row" style="position: absolute;
                                     left: 50%;
                                      top: 85%;
                                     -webkit-transform: translate(110%, -37%);
                                      transform: translate(110%, -37%);width:50%;" id="callscontolls">
                  <div id="controls" >
                  <div  id="camera-btn-fullscreen" data-toggle="tooltip" data-placement="top" title="Toggle Full Screen" >
                   <img src="logos/fullscreen.png" style="width:50px; height:50px;cursor:pointer;" onclick="toggleFullScreen();"/>
                  </div>
                </div>
                </div>

               </div>
               <!-- <video class="video-player" id="user-2" autoplay playsinline style="display: none;background-color:black;  ;"></video> -->
               <div id="leftFrameControll">
                  <label style="color: #43fb03 ;font-size:25px;"><b id="connMessage">Calling To.................</b></label><br><br>
                  <img src="ProfileImages\Images\{{$callInformationSession['calling_profile_pic']}}"  id="calling_to_person_img" width="150" height="150"  style="padding:0px;  border-radius: 50%; border:5px solid white;"> <br>
                  <label style="color:  white  ;font-size:25px;margin-top:10px;"><b id="calling_to_person_name">{{$callInformationSession['calling_person_name']}}</b></label>
                </div>
               </div>
              </div>
          </div>

             <div class="col-6" id="rightPanel" style="border:3px solid white;" >
             <div class="row" style="text-align: center;">
               <div class="col-12  my-auto" style="padding:0;">
               <div id="RightPanelVideoFrame"  style="width:100%;height:100vh;display:none;">
               <div class="video__container" id="user-container-local" style="width:100%;height:100vh;">
                      <div class="video-player" id="user-local"  style="width:100%;height:100vh;"></div>
                   </div>
               </div>
               <!-- <video class="video-player" id="user-1" autoplay playsinline style="margin-top:0px;display:none;background-color:black;height:100vh;"></video> -->
               <div id="rightFrameControll" style="margin-top:265px;">
               <label style="color: #43fb03 ;font-size:25px;"><b id="login_user_name"></b></label><br><br>
                  <img src="ProfileImages\Images\{{$callInformationSession['caller_picture']}}"  width="150" height="150"  style="padding:0px;  border-radius: 50%; border:5px solid white;display:none;" id="caller_profile_pic"> <br><br>

                  </div>
               </div>
              </div>

              <div class="row" style="position: absolute;
                                     left: 50%;
                                      top: 85%;
                                     -webkit-transform: translate(-15%, -50%);
                                      transform: translate(-15%, -50%);width:50%;" id="callscontolls">
               <div id="controls">
               <div class="control-container" id="camera-btn" data-toggle="tooltip" data-placement="top" title="Share Screen" >
                    <img src="videocallicons/screensharing.png" id="screensharing" onclick="shareScreen();"/>
                 </div>
                 <div class="control-container" id="video-call-btn" data-toggle="tooltip" data-placement="top" title="Toggle Video" >
                    <img src="videocallicons/camera.png" id="camera" onclick="shareVideo();"/>
                 </div>
                 <div class="control-container" id="mic-btn" data-toggle="tooltip" data-placement="top" title="Toggle Mic">
                    <img src="videocallicons/mic.png" onclick="toggleAudio();" id="mic"/>
                 </div>

                <?php
                     if (  $callInformationSession['acountType'] == "org") {
                       ?>
           <div class="control-container" id="videoRecButton"  onclick="startRec();" data-toggle="tooltip" data-placement="top" title="Start/Stop Recording" >
                    <img src="videocallicons/recvideo.png"  style="width:50px;height:50px"/>
           </div>

                 <?php
                       }else{
                        ?>



                         <?php
                       }
                  ?>

                <div class="control-container" id="leave-btn" onclick="closeWindows();" data-toggle="tooltip" data-placement="top" title="End Call">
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

                <div class="modal-body" style="background-color: #394026 ;">



                         <div class="row">
                        <div class="col-2"><img src="videocallicons//recgreen.png"
                                style="width:70px; height:60px;border-radius:50%;"></div>
                        <div class="col-10" style="font-size:18px;font-style:bold;color:white;margin-top:15px;"><b id="alertMessage">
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


    <!-- MessageModel.................................................................................................. -->
    <div class="modal fade" id="videoUploadingDialogBox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="margin-top:50px;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-body" style="background-color: #394026 ;">

                         <div class="row">
                             <div class="col-md-12 text-center" style="color:white;"><b>Videos are being upload, please wait...</b></div>

                          </div>
                                  <br>
                         <div class="row">
                            <div class="progress" id="progress_bar_main" style="height:38px;" >
                                  <div class="progress-bar progress-bar-striped" style="min-width: 00px;height:38px;" id="progress_bar_sub"> </div>
                           </div>

                          </div>
                          <br>
                           <div class="row"  >
                             <div class="col-md-12 text-center" style="color:white;">Uploaded: <label id="beingUpload">0</label>/<label id="totalVideos">0</label></div>
                          </div>


                </div>
                <div class="modal-footer text-center" style="background-color: #E1E8CC ;">
                   <button type="button" onclick="hideVideoUploaingDialog();" class="btn btn-primary" style="width:10%;">OK</button>


                </div>
            </div>
        </div>
    </div>
<!-- Confirmation Dilaog Box to left the video call................................................................................................. -->




<script>
         $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
        });


           // variable declaration......................................................
              var combinedStream = new MediaStream();
              var remoteUserStream;
              var timeoutRecording;
             // var timeoutRecordingRemote;
              var uploadVidoeDateTime='<?php echo $uploadVidoeDateTime ?>';
                var dateCanvas='<?php echo   $dateForCanvas; ?>';
              var sessionEmail='<?php echo $session_emailId ;?>';
              var callingPersonEmail='<?php echo $userProfileData['email_id'];?>';

              var VideoUploaded=0;
              var TotalVideos=0;
              var videoRecStarted=false;
              var recordingThread;
              var endCall=false;
              var onceAssign=false;

                var combinedStreamRemoteUser = new MediaStream();

            //...........................................................................



               var   recordingDotThread;
               setTimeout("showFrame()", 3000);
               function showFrame() {
                var callerType='<?php echo  $callInformationSession['receiver'] ;?>';
                channelName='<?php echo $callInformationSession['channelID'] ;?>';
                if(callerType==true){
               ;
                 // DeleteVideoCallEntryFromDB(channelName);
                  document.getElementById("connMessage").innerHTML="Calling By..............";
                  init('rec','desktop');
                }else{
                   //
                  init('sender','desktop');
                }
                  window.moveTo(0, 0);
                  window.resizeTo(screen.availWidth, screen.availHeight);

               }

              setTimeout(function() {

                  },3 * 1000);


        async  function closeWindows(){
              if(videoRecStarted==true && VideoUploaded<TotalVideos){
                  endCall=true;
                   $('#videoUploadingDialogBox').modal('show');
                    await sleep(4000);
                  closeConversation();

              }else{
                     $('#confirm').modal('show');
              }

          }
          function hideVideoUploaingDialog(){
            if(VideoUploaded==TotalVideos){

                    leftConversation();
              }else{
                $('#videoUploadingDialogBox').modal('hide');
               }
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

    let socket;
        var  combinedStream;

 // socket = new WebSocket('wss://philcoding.ca:8989');
//  console.log('socket connected');

async function startRec(){
  videoRecStarted=true;
   if(isAlreadRec==true){
        clearInterval(recordingDotThread);
        document.getElementById("videoRecButton").style.backgroundColor='#b360ff';
        isAlreadRec=false;
          await sleep(3000);
           clearInterval(recordingThread);
      }else{
     saveVideoRecordingEntryToDB();
         //screen recording started here.....................................





       record_and_send(localTracks, videoCount,'caller');
       //videoCount = videoCount + 1;
    //   recordingThread = setInterval(() => {

     //  record_and_send(localTracks, videoCount,'caller');
    // //  console.log('printing');


    //   TotalVideos=videoCount*1;

    //  document.getElementById("totalVideos").innerHTML=TotalVideos;
    //   videoCount = videoCount + 1;
    //  }, 32000);
      isAlreadRec=true;
      startRecordingDotBlink();

     }
//......................................................................
 }






 async function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}
//     const canvas = document.getElementById('canvas');
//   const   ctx = canvas.getContext('2d');



//      // Load the image
//   var imgCalling = new Image();
//   imgCalling.src =document.getElementById("calling_to_person_img").src; // Replace 'your-image.jpg' with the path to your image
//   var imgCaller = new Image();
//   imgCaller.src =document.getElementById("caller_profile_pic").src; // Replace 'your-image.jpg' with the path to your image
//   // Function to draw rounded corners on canvas
//   function drawRoundedImage(image, x, y, width, height, radius) {
//     ctx.save(); // Save the current state of the canvas
//     ctx.beginPath();
//     ctx.moveTo(x + radius, y);
//     ctx.arcTo(x + width, y, x + width, y + height, radius);
//     ctx.arcTo(x + width, y + height, x, y + height, radius);
//     ctx.arcTo(x, y + height, x, y, radius);
//     ctx.arcTo(x, y, x + width, y, radius);
//     ctx.closePath();
//     ctx.clip(); // Apply the rounded corner shape to the canvas
//     ctx.drawImage(image, x, y, width, height); // Draw the image
//     ctx.restore(); // Restore the previous state of the canvas
//   }

  // Wait for the image to load, then draw it with rounded corners
 // img.onload = function() {
  //  drawRoundedImage(img, 5, 495, 100, 100, 50); // Adjust the parameters as needed
 // };

 //   img1.onload = function() {
//    drawRoundedImage(img1, 800, 495, 100, 100, 50); // Adjust the parameters as needed
 // };







//   var dateTimeX=5;
//   var callingPersonTextX=120;
//   var callerPersonTextX=915;

//   var callingImgX=5;
//   var callerImgX=800;
//   let  animationId=null;
//   function drawVideoFrame() {
//       if(animationId!=null){
// cancelAnimationFrame(animationId);
// }
//     ctx.clearRect(0, 0, canvas.width, canvas.height);
//     ctx.drawImage(video1, 0, 0, 700, 600);
//     ctx.drawImage(video2, 722, 0, 700, 600);
//     //drawing website logo at right side of canvas
//         //drawing website logo at right side of canvas
//     var img = document.getElementById("logoImage");
//     ctx.drawImage(img, 1260, 476,140,140);

//   // var imgrec = document.getElementById("calling_to_person_img") ;
//   // var imgsender = document.getElementById("caller_profile_pic") ;


//     ctx.font = "32px Arial";
//     ctx.fillStyle = "#fcf90a";
//     ctx.fillText(dateCanvas, dateTimeX, 40);
//     dateTimeX=dateTimeX+1.5;
//     if(dateTimeX>1400){
//         dateTimeX=5;
//     }
//     ctx.fillText(callingPersonName, callingPersonTextX, 553);
//     ctx.fillText(callerFullName, callerPersonTextX, 553);
//      drawRoundedImage(imgCalling, callingImgX, 495, 100, 100, 50); // Adjust the parameters as needed
//      drawRoundedImage(imgCaller, callerImgX, 495, 100, 100, 50); // Adjust the parameters as needed
//     callingPersonTextX=callingPersonTextX+1.5;
//     callerPersonTextX=callerPersonTextX+1.5;
//     callingImgX=callingImgX+1.5;
//     callerImgX=callerImgX+1.5;

//       if(callingPersonTextX>1400){
//         callingPersonTextX=0;
//     }
//           if(callerPersonTextX>1400){
//         callerPersonTextX=0;
//     }
//          if(callingImgX>1400){
//         callingImgX=0;
//     }
//           if(callerImgX>1400){
//         callerImgX=0;
//     }



//     // var img = document.getElementById("logoImage");
//     // ctx.drawImage(img, 1280, 500,100,100);

//     // var imgrec = document.getElementById("calling_to_person_img");
//     // var imgsender = document.getElementById("caller_profile_pic");
//     // ctx.drawImage(imgrec, 0, 600,80,80);
//     // ctx.drawImage(imgsender, 900, 600,80,80);

//     // ctx.font = "28px Arial";
//     // ctx.fillStyle = "blue";
//     // ctx.fillText(dateCanvas, 5, 30);
//   animationId=requestAnimationFrame(drawVideoFrame);
//   }


async function record_and_send(stream, videoCount,recordingType) {
//const video1 = document.getElementById('video1');
////const video2 = document.getElementById('video2');
//combinedStream.addTrack(localTracks[0].getMediaStreamTrack());
//combinedStream.addTrack(localTracks[1].getMediaStreamTrack());

var combinedStreamForCanva = new MediaStream();
if(isWebCamOn==false){
combinedStreamForCanva.addTrack(localScreenTracks.getMediaStreamTrack());
}else{

combinedStreamForCanva.addTrack(localTracks[1].getMediaStreamTrack());
}





try {
    // Assuming combinedStreamRemoteUser is a valid MediaStream
    const trackAudio = remoteUserStream.audioTrack.getMediaStreamTrack();
    if (trackAudio.enabled) {

      combinedStreamRemoteUser.addTrack(trackAudio);
    } else {
        console.error('No track available to add.');
    }
} catch (error) {
    console.error('Error adding track:', error);
}
try {
    // Assuming combinedStreamRemoteUser is a valid MediaStream
    const trackVideo = remoteUserStream.videoTrack.getMediaStreamTrack();
    if (trackVideo.enabled) {

      combinedStreamRemoteUser.addTrack(trackVideo);
    } else {
        console.error('No track available to add.');
    }
} catch (error) {
    console.error('Error adding track:', error);
}





combinedStream.addTrack(localTracks[0].getMediaStreamTrack());
combinedStream.addTrack(localTracks[1].getMediaStreamTrack());
   var arrayOfStreams = [ combinedStream,   combinedStreamRemoteUser];
   const mediaConstraints = {
     video: {
         width: { max: 640 },   // Set the maximum width
       height: { max: 480 },  // Set the maximum height
        frameRate: { max: 15 }, // Set the maximum frame rate
     },
     audio: true, // If you want to include audio
 };
             mediaRecorder  = new MultiStreamRecorder(arrayOfStreams, {
                mimeType: 'video/webm\;codecs=h264', // Adjust the codec and container format as needed
                 bitsPerSecond: 50000, // Adjust the bitrate as needed
                 sampleRate: 44100 // Adjust the sample rate as needed
                });

             var chunks = [];
             mediaRecorder.ondataavailable = function(e) {

                console.log("data write to socket");
                if (event.data.size > 0) {
                    console.log("data write to socket");
                     chunks.push(event.data);
                     sendToVPSServer(new Blob(chunks), videoCount,recordingType);
                     chunks = [];
                     videoCount=videoCount+1;

                }
           };
           mediaRecorder.start(30000);
           console.log("start");














// if(onceAssign==false){
//     video1.srcObject = combinedStreamRemoteUser;
//     video2.srcObject = combinedStreamForCanva;
//     onceAssign=false;
//     ctx.drawImage(video1, 0, 0, 700, 600);
//     ctx.drawImage(video2, 710, 0, 700, 600);
//     drawVideoFrame();

// }


//   // Create AudioContext
//     const audioContext = new AudioContext();

//     // Create MediaStreamAudioSourceNodes from the audio streams
//     const sourceNode1 = audioContext.createMediaStreamSource(combinedStream);
//     const sourceNode2 = audioContext.createMediaStreamSource(combinedStreamRemoteUser);

//     // Create MediaStreamDestination
//     const destinationNode = audioContext.createMediaStreamDestination();

//     // Connect source nodes to destination node
//     sourceNode1.connect(destinationNode);
//     sourceNode2.connect(destinationNode);

//     // Get the combined audio stream from the destination node
//      const combinedStreamAudo = destinationNode.stream;
//      const canvasStream = canvas.captureStream();
//      const  finalStream = new MediaStream([...canvasStream.getVideoTracks(), ...combinedStreamAudo.getAudioTracks()]);





// //stream = canvas.captureStream();

//   // Create MediaRecorder
//   const  recorder = new MediaRecorder(finalStream);

// //old code...........................................................................
// // const options = { mimeType: 'video/webm' };
// // const mediaConstraints = {
// //     video: {
// //         width: { max: 640 },   // Set the maximum width
// //      //   height: { max: 480 },  // Set the maximum height
// //         frameRate: { max: 15 }, // Set the maximum frame rate
// //     },
// //     audio: true, // If you want to include audio
// // };

// //   const  recorder = new MediaRecorder(combinedStream,mediaConstraints);
// //   const   recorderRemote = new MediaRecorder(combinedStreamRemoteUser,mediaConstraints);
//   const chunks = [];
//   //const chunksRemote = [];
//  // recorder.ondataavailable = e => chunks.push(e.data);


//   recorder.ondataavailable = function(e) {
//       if (e.data && e.data.size > 0) {

//          chunks.push(e.data);
//       }else{

//       }
//   };



//  // recorderRemote.ondataavailable = e => chunksRemote.push(e.data);

// //   recorderRemote.ondataavailable = function(e) {
// //       drawVideoFrame();
// //     // Your logic here
// //     chunksRemote.push(e.data);
// //   };



//   recorder.onstop = e => sendToVPSServer(new Blob(chunks), videoCount,recordingType);
//  // recorderRemote.onstop = e => sendToVPSServer(new Blob(chunksRemote), videoCount,'sender');
//   timeoutRecording = setTimeout(() => recorder.stop(), 30000); // we'll have a 5s media file
//  // var timeoutRecordingRemote = setTimeout(() => recorderRemote.stop(), 30000); // we'll have a 5s media file
//   recorder.start();
  //  recorderRemote.start();
}

// Screen Recording video Upload to server................
function sendToVPSServer(blob, videoCount,recordingType) {


  var data = new FormData();
  data.append('video', blob); //Correct: sending the Blob itself
  data.append('videoCount', videoCount);
  data.append('TimeStmp', uploadVidoeDateTime);
  data.append('SessionEmail', sessionEmail);
  data.append('calltype', recordingType);
  var bar=document.getElementById("progress_bar_sub");



if(recordingType=='caller'){


  $.ajax({

      xhr: function() {
          var xhr = new window.XMLHttpRequest();

          xhr.upload.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                  var percentComplete = evt.loaded / evt.total;
                  percentComplete = parseInt(percentComplete * 100);
                    bar.style.width = percentComplete + "%";
                    bar.innerText = percentComplete + "%";
                     if(percentComplete>99){
                      VideoUploaded=VideoUploaded+1;
                      document.getElementById("beingUpload").innerHTML=VideoUploaded;
                  }
                  if(VideoUploaded==TotalVideos){
                    // document.getElementById("videoUploadStatus").innerHTML="Completed";
                    //  leftConversation();
                  }

                    console.log('percentage Video UPloading:::No' +"%"+ percentComplete);
              }
          }, false);

          return xhr;
      },

      type: "POST",
      enctype: 'multipart/form-data',
    //  url: "{{route('uploadScreenCaptureVideoCallPageCaller.post')}}",
      url: "https://philcoding.ca/videocalluploader.php",
      data: data,
      processData: false,
      contentType: false,
      crossDomain: true,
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
            bar.style.width = percentComplete + "%";
            bar.innerText = percentComplete + "%";
            if(percentComplete>99){
                 VideoUploaded=VideoUploaded+1;
                 document.getElementById("beingUpload").innerHTML=VideoUploaded;
            }
              if(VideoUploaded==TotalVideos){
               // document.getElementById("beingUpload").innerHTML="Completed";
                     // leftConversation();
                }
              console.log('percentage Video UPloading:::No' +"%"+ percentComplete);
        }
    }, false);

    return xhr;
},

type: "POST",
enctype: 'multipart/form-data',
//url: "{{route('uploadScreenCaptureVideoCallPageCalling.post')}}",
 url: "https://philcoding.ca/videocalluploader.php",
data: data,
processData: false,
contentType: false,
cache: false,
crossDomain: true,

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

function saveVideoRecordingEntryToDB(){
  var data = new FormData();
  data.append('timeStmp', uploadVidoeDateTime); //Correct: sending the Blob itself
  data.append('callerType', 'video');
  data.append('callingPersionEmail', callingPersonEmail);

$.ajax({

xhr: function() {
    var xhr = new window.XMLHttpRequest();

    xhr.upload.addEventListener("progress", function(evt) {
        if (evt.lengthComputable) {

        }
    }, false);

    return xhr;
},

type: "POST",
enctype: 'multipart/form-data',
//url: "{{route('uploadScreenCaptureVideoCallPageCalling.post')}}",
 url: "{{route('addingVideoRecordingEntryToDB.post')}}",
data: data,
processData: false,
contentType: false,
cache: false,
crossDomain: true,

timeout: 600000,
success: function(data) {
    //   console.log(data);
},
error: function(e) {
    console.log("ERROR : ", e);
}
});


}

//clearInterval(recordingDotThread);
function startRecordingDotBlink(){
let changeColor=false;
    recordingDotThread = setInterval(() => {
        if(changeColor==false){
            document.getElementById("videoRecButton").style.backgroundColor='green';
            changeColor=true;
        }else{
            document.getElementById("videoRecButton").style.backgroundColor='#b360ff';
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


</body>


</html>