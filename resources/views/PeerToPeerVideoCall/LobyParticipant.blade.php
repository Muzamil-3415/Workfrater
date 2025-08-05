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
        .message {
            font-size: 30px;
            /* Larger text */
            color: #fff;
            /* White text */
            font-weight: bold;
            /* Bold text */
            text-transform: uppercase;
            /* Make it uppercase */
            letter-spacing: 2px;
            /* Space out the letters */
            background: linear-gradient(45deg, #ff007f, #ff7f00);
            /* Beautiful gradient */
            -webkit-background-clip: text;
            /* Clip gradient to text */
            background-clip: text;
            /* Clip gradient to text */
            padding: 20px 40px;
            /* Spacious padding around text */
            border-radius: 10px;
            /* Rounded corners */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            /* Shadow for depth */
            text-align: center;
            /* Centered text */
            animation: glamMessage 3s ease-in-out infinite;
            /* Add an animation */
        }

        /* Glamorous animation */
        @keyframes glamMessage {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }

            50% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 0.8;
            }
        }
    </style>

</head>

<body style="background-color: #f0f8ff;">
    <section class="section">
        <div class="heading">
            <div class="row">
                <h2 class="title">Loby</h2>
            </div>
            <div class="row">
                <h2 class="subtitle">Peer To Peer Loby Room</h2>
            </div>
        </div>
    </section>

    <section>
        <div class="heading mt-5">
            <div class="row">
                <div class="col-1 offset-2">
                    <img src="ProfileImages/Images/<?php echo $rec_profile_img;?>"
                        style="width:80px;height:80px;border-radius: 50%;" id="caller_profile_pic">
                </div>
                <div class="col-2">
                    <p>Participant:</p>
                    <p><?php echo $rec_name;?></p>
                </div>
            </div>

        </div>
    </section>
    <section>
        <div class="video_call_box mt-3">
            <div class="row">
                <div class="col-5 offset-1">
                    <div class="row">
                        <div class="col-12" id="video-container"
                            style="display: flex; justify-content: center; align-items: center;">
                            <video id="video" width="530" height="360" autoplay
                                style="background-color:black; border-radius: 10px;"></video>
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
                <div class="col-6" id="joiner_panel">

                    <div class="row">
                        <div class="col-2 offset-2">
                            <img style="width:80px;height:80px;border-radius: 50%;"
                                src="ProfileImages/Images/<?php echo $caller_profile_pic;?>"
                                id="join_person_pic">
                        </div>
                        <div class="col-3 ">
                            <p>Caller Name:</p>
                            <p id="joiner_name"><?php echo $caller_name;?></p>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-10" style="display: flex; justify-content: center; align-items: center;">
                            <div class="circle-wrapper">
                                <div class="moving-circle"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5" id="Joining_message" style="display:none;">
                        <div class="col-10" style="display: flex; justify-content: center; align-items: center;">
                            <!-- The glamorous message -->
                            <div class="message" style="color:red;">You cannot join for now</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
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


    window.onload = function () {
        checkLobyWaitingClients();
        audioPlay.play();
        audioPlay.muted = false;

    };
    function checkLobyWaitingClients() {

        setInterval(function () {
            console.log('checking clients waiting in loby');
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('CheckCallerAcceptCall.post')}}",
                data: { 'channelId': '<?php echo $channel_id ; ?>' },
                success: function (data) {
                    var obj = JSON.parse(data);

                    if('is_call_accepted' in obj){
                        if (obj.is_call_accepted == 'yes') {
                        window.open("{{route('PeerToPeerVideoCallReceiverDesktopView')}}?camStatus=" + encodeURIComponent(camStatus) + "&micStatus=" + encodeURIComponent(micStatus)+ "&channel_id=" + encodeURIComponent('<?php echo $channel_id ; ?>'), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
                        window.close();
                    }
                    }
                     if ('is_call_rejected' in obj) {

                        if (obj.is_call_rejected == 'yes') {

                            document.getElementById("Joining_message").style.display = "block";
                        }

                    }



                }, error: function (xhr, status, error) {
                    //  alert(xhr.responseText);
                }
            });

        }, 4000);
    }//...................................................





    function setCamOnOff() {
        var button = document.getElementById("cameraButton");
        if (camStatus == true) {
            videoElement.srcObject = null;
            camStatus = false;
            button.classList.remove("btn-success");
            button.classList.add("btn-danger");

        } else {
            videoElement.srcObject = stream;
            camStatus = true;
            button.classList.remove("btn-danger");
            button.classList.add("btn-success");
        }

    }
    function setMicOnOff() {
        var button = document.getElementById("micButton");
        if (micStatus == true) {
            button.classList.remove("btn-success");
            button.classList.add("btn-danger");
            micStatus = false;
        } else {

            micStatus = true;
            button.classList.remove("btn-danger");
            button.classList.add("btn-success");
        }
    }
    function OpenVideoCallingWindow() {
        window.open("{{route('PeerToPeerVideoCallDesktopView')}}?camStatus=" + encodeURIComponent(camStatus) + "&micStatus=" + encodeURIComponent(micStatus), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000,height=1000");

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