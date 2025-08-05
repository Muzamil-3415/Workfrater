<?php
use App\Facades\GetVideoCallInfo;
$callInformationSession = GetVideoCallInfo::getReceiverVideoCallInformationPeerToPeerVideoCall($channel_id, $type);
// dd($callInformationSession);
?>
<!DOCTYPE html>
<html>

<head>
    <!-- links and scripts -->
    <title>Workfrater</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
    <link rel="stylesheet" href="css/loby.css">
    <link rel="stylesheet" href="css/videocall.css">
    <script src='js//AgoraRTC_N-4.11.0.js'></script>
    <script src='js//agora-rtm-sdk-1.5.1.js'></script>
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
    <script src="https://www.webrtc-experiment.com/MultiStreamsMixer.js"></script>
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .centered-section {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Full viewport height */
            width: 100%;
        }

        .heading {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .row {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body style="background-color:rgb(9, 10, 10);">
    <!-- <section class="section">
        <div class="heading">
            <div class="row">
                <h2 class="title">Loby</h2>
            </div>
            <div class="row">
                <h2 class="subtitle">Peer To Peer Loby Room</h2>
            </div>
        </div>
    </section> -->


    <div class="row" style="height: 60vh;">
        <div class="d-flex justify-content-center align-items-center flex-column mt-5">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <img src="ProfileImages/Images/<?php echo $callInformationSession['caller_picture'];?>"
                    style="width:200px;height:200px;border-radius: 50%;" id="caller_profile_pic">
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                <p class="m-0 p-0" style="color:white; font-size: 30px;">
                    <?php echo $callInformationSession['caller_name']; ?>
                </p>
                <p class="m-0 p-0" style="color:white; font-size: 18px;">Calling.......</p>
            </div>

        </div>
    </div>

    <div class="row" style="height: 30vh;">
        <div class="col-8">
            <div class="row" style="position: relative; width:100%; margin: 0 auto;" id="callscontolls">
                <div id="controls" class="d-flex justify-content-center align-items-center"
                    style="width: 100%; height: 100%;margin-left:111%; margin-top:10%;">

                    <div class="control-container-loby" id="video-call-btn" data-toggle="tooltip" data-placement="top"
                        title="Toggle Video" onclick="setCamOnOff();">
                        <img src="videocallicons/camera.png" id="camera" />
                    </div>

                    <div class="control-container-loby" id="mic-btn" data-toggle="tooltip" data-placement="top"
                        title="Toggle Mic" onclick="setMicOnOff();">
                        <img src="videocallicons/mic.png" id="mic" />
                    </div>
                    <div class="control-container" id="leave-btn" onclick="closeWindows();" data-toggle="tooltip"
                        data-placement="top" title="End Call">
                        <img src="videocallicons/phone.png" id="sharedScreen" />
                    </div>

                </div>
            </div>
        </div>

        <div class="col-4 d-flex justify-content-end">
            <video id="video" width="260" height="200" autoplay
                style="background-color:black; border-radius: 10px;"></video>
        </div>

    </div>






    <!-- <section>
        <div class="video_call_box mt-3">
            <div class="row">
                <div class="col-5 offset-1">
                    <div class="row">
                        <div class="col-12" id="video-container"
                            style="display: flex; justify-content: center; align-items: center;">

                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-success" style="width:180px;height:50px;"
                                onclick="setMicOnOff();" id="micButton">mic-hd</button>
                        </div>
                        <div class="col-6" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-success" style="width:180px;height:50px;"
                                onclick="setCamOnOff();" id="cameraButton">lg
                                camera</button>
                        </div>
                    </div>
                </div>
                <div class="col-6" id="joiner_panel" style="display:none;">

                    <div class="row">
                        <div class="col-2 offset-2 border">
                            <img src="" style="width:80px;height:80px;border-radius: 50%;" id="join_person_pic">
                        </div>
                        <div class="col-3 ">
                            <p>Joiner Name:</p>
                            <p id="joiner_name">Joiner Name:</p>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-3" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-success" style="width:180px;height:50px;"
                                onclick="OpenVideoCallingWindow();">
                                Ask To Join
                            </button>
                        </div>
                        <div class="col-3" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-danger" style="width:180px;height:50px;"
                                onclick="RejectCall();">
                                Reject
                            </button>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </section> -->
</body>


<script>
    var videoElement = document.getElementById('video');
    var startCameraButton = document.getElementById('start-camera');
    var camStatus = true;
    var micStatus = true;
    var stream = null;

    // Function to start the camera and display video
    let audioPlay = new Audio('logos/ringing_tone.wav');
    audioPlay.muted = true;
    // Request access to the user's webcam
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            this.stream = stream;
            // Set the video element's source to the webcam stream
            videoElement.srcObject = stream;
        })
        .catch(error => {
            console.error('Error accessing webcam: ', error);
        });

    function closeWindows() {
        window.close();
    }
    window.onload = function () {
        checkLobyWaitingClients();
        audioPlay.play();
        audioPlay.muted = false;

    };
    var user_email = "";
    function checkLobyWaitingClients() {

        setInterval(function () {
            console.log('checking clients waiting in loby');
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('CheckLobyWaitingClients.post')}}",
                data: { 'channelId': '<?php echo $callInformationSession['channelID']; ?>' },
                success: function (data) {
                    var obj = JSON.parse(data);

                    if ('profile_pic' in obj) {

                        window.open("{{route('PeerToPeerVideoCallDesktopView')}}?camStatus=" + encodeURIComponent(camStatus) + "&micStatus=" + encodeURIComponent(micStatus) + "&channelId=" + encodeURIComponent('<?php echo $callInformationSession['channelID']; ?>'), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000,height=1000");
                      //  window.close();
                        // user_email = obj.user_eamil;
                        // document.getElementById("join_person_pic").src = "ProfileImages/Images/" + obj.profile_pic;
                        // document.getElementById("joiner_name").innerHTML = obj.user_name;
                        // document.getElementById("joiner_panel").style.display = "block";
                        // var button = document.querySelector('.btn-danger');
                        // // Add the vibrate class to trigger the shaking effect
                        // button.classList.add('vibrate');
                        // // Optional: Remove the vibrate class after the animation ends so it can be triggered again
                        // //
                         setInterval(function () {
                            window.close();
                         }, 500); // Duration of the shake animation (0.5s)
                    }
                }, error: function (xhr, status, error) {
                    //  alert(xhr.responseText);
                }
            });

        }, 4000);
    }//...................................................

    function RejectCall() {


        var formData = new FormData();
        formData.append('participant_email', user_email);
        formData.append('channelId', '<?php echo $callInformationSession['channelID']; ?>');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{ route('NotAllowingToJoinVideoCallingRoom.post') }}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (response) {
                window.close();
            },
            error: function (xhr, status, error) {

            }
        });
        // $('#newClientModal' + id).modal('hide');
    }
    function deleteLobyWaitingUserEntryFromDB(channelId) {
        setInterval(function () {
            console.log('checking video call..............');
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('DeleteLobyWaitingClientEntry')}}",
                data: { 'channelId': channelId },
                success: function (data) {

                }, error: function (xhr, status, error) {
                    //  alert(xhr.responseText);
                }
            });

        }, 4000);
    }//...................................................


    function setCamOnOff() {
        var button = document.getElementById("video-call-btn");

        if (camStatus == true) {
            videoElement.srcObject = null;
            camStatus = false;
            button.classList.remove("control-container-loby");
            button.classList.add("control-container-loby-unselected");

        } else {
            videoElement.srcObject = stream;
            camStatus = true;
            button.classList.remove("control-container-loby-unselected");
            button.classList.add("control-container-loby");
        }

    }
    function setMicOnOff() {
        var button = document.getElementById("mic-btn");
        if (micStatus == true) {
            button.classList.remove("control-container-loby");
            button.classList.add("control-container-loby-unselected");
            micStatus = false;
        } else {

            micStatus = true;
            button.classList.remove("control-container-loby-unselected");
            button.classList.add("control-container-loby");
        }
    }
    function OpenVideoCallingWindow() {
        //  deleteLobyWaitingUserEntryFromDB('<?php echo $callInformationSession['channelID']; ?>');
        window.open("{{route('PeerToPeerVideoCallDesktopView')}}?camStatus=" + encodeURIComponent(camStatus) + "&micStatus=" + encodeURIComponent(micStatus) + "&channelId=" + encodeURIComponent('<?php echo $callInformationSession['channelID']; ?>'), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000,height=1000");

        window.close();
    }


</script>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
<script type="text/javascript" src="js//url.js"></script>


</body>


</html>