<?php


$callInformationSession = Session::get('VideoCallInfo');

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
        /* Container for the ticker */
        .ticker-container {
            overflow: hidden;
            position: fixed;
            width: 100%;
            bottom: 0;

            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 0;
            z-index: 9999;
            /* Make sure to take the full width of the container */
        }

        .ticker {
            display: flex;
            animation: ticker-animation 100s linear infinite;
            font-size: 20px;
            font-weight: bold;
            white-space: nowrap;

        }

        .ticker span {
            padding-right: 30px;
            /* Adjust space between ticker items */
        }

        @keyframes ticker-animation {
            0% {
                transform: translateX(100%);
                /* Start from right side off-screen */
            }

            100% {
                transform: translateX(-100%);
                /* Move to left side off-screen */
            }
        }
    </style>
</head>

<!-- <body style="background-color: #f0f8ff;"> -->

<body style="background-color:rgb(255, 255, 255);">
    @if(isset($callInformationSession['lobby_background_pic']) && !empty($callInformationSession['lobby_background_pic']) && strpos($callInformationSession['lobby_background_pic'], 'no_img') === false)

        <section class="section"
            style="background-image: url('{{ $callInformationSession['lobby_background_pic'] }}'); background-size: cover; background-position: center; background-repeat: no-repeat;height:400px;">
        </section>
    @endif
    <section class="section" style="background-color:rgb(255, 255, 255);">
        <div class="heading" style="background-color:rgb(255, 255, 255);">
            <div class="row" style="background-color:rgb(255, 255, 255);">
                <h2 class="title">Loby</h2>
            </div>
            <div class="row" style="background-color:rgb(255, 255, 255);">
                <h3 class="subtitle">Group Call Loby Room {{ $callInformationSession['lobby_meeting_name'] }}</h3>
            </div>
        </div>
    </section>
    <!-- <section style="background-color:rgb(9, 10, 10);">
        <div class="heading mt-5">
            <div class="row">
                <div class="col-1 offset-2">
                    @if($callInformationSession['lobby_profile_pic'] == 'no')
                        <img src="ProfileImages/Images/<?php    echo $callInformationSession['caller_picture'];?>"
                            style="width:80px;height:80px;border-radius: 50%;" id="caller_profile_pic">
                    @else
                        <img src="<?php    echo $callInformationSession['lobby_profile_pic'];?>"
                            style="width:80px;height:80px;border-radius: 50%;" id="caller_profile_pic">
                    @endif
                </div>
                <div class="col-2">
                    <p style="font-size: 30px; font-weight: bold; color:#090a01;">Created By:</p>
                    <p style="font-size: 25px; font-weight: bold; color:#090a01;">
                        <?php    echo $callInformationSession['caller_name']; ?></p>
                </div>
            </div>

        </div>
    </section> -->



    <div class="row" style="height: 35vh;">
        <div class="d-flex justify-content-center align-items-center flex-column mt-5">

            @if($callInformationSession['lobby_profile_pic'] == 'no')

                <div class="col-12 d-flex justify-content-center align-items-center">
                    <img src="ProfileImages/Images/<?php    echo $callInformationSession['caller_picture'];?>"
                        style="width:120px;height:120px;border-radius: 50%;" id="caller_profile_pic">
                </div>
            @else
                <img src="<?php    echo $callInformationSession['lobby_profile_pic'];?>"
                    style="width:120px;height:120px;border-radius: 50%;" id="caller_profile_pic">
            @endif



            <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                <p class="m-0 p-0" style="color:black; font-size: 30px;">
                    <?php echo $callInformationSession['caller_name']; ?>
                </p>
                <p class="m-0 p-0" style="color:black; font-size: 18px;">Calling.......</p>
            </div>

        </div>
    </div>



    <div class="row" style="height: 38vh;">

        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                        <video id="video" width="450" height="300" autoplay
                            style="background-color:black; border-radius: 10px;"></video>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                        <div class="row" style="position: relative; width:100%; margin: 0 auto;" id="callscontolls">
                            <div id="controls" class="d-flex justify-content-center align-items-center"
                                style="width: 100%; height: 100%; margin-top:1%; margin-left: 30%;">

                                <div class="control-container-loby" id="video-call-btn" data-toggle="tooltip"
                                    data-placement="top" title="Toggle Video" onclick="setCamOnOff();">
                                    <img src="videocallicons/camera.png" id="camera" />
                                </div>

                                <div class="control-container-loby" id="mic-btn" data-toggle="tooltip"
                                    data-placement="top" title="Toggle Mic" onclick="setMicOnOff();">
                                    <img src="videocallicons/mic.png" id="mic" />
                                </div>
                                <div class="control-container" id="leave-btn" onclick="closeWindows();"
                                    data-toggle="tooltip" data-placement="top" title="End Call">
                                    <img src="videocallicons/phone.png" id="sharedScreen" />
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>


    </div>
    <div class="row" style="margin-top:180px;">
        <div class="row">
            <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                <button type="button" class="btn  btn-primary" style="width:180px;height:50px;"
                    onclick="OpenVideoCallingWindow();">
                    Start Calling
                </button>
            </div>
        </div>
    </div>

    <div class="row" style="height: 50vh;margin-top:80px;">
        <div class="row">


            <div class="col-5 offset-1">
                <div class="item-main-chat" style="background-color:white;">

                    <div class="row" style="margin-top: 30px;;">
                        <div style="width:90%;height:55vh;display:block;background-color:white ;margin-left:20px;"
                            id="chat3Body">
                            <div id="MessageHistory3" style="overflow-y: scroll;
                                overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
                                scrollbar-width: none;">
                                <div class="main-chat-box-body"
                                    style="margin-right:45px;background-color:white ;width:100%;height:55vh;">
                                    <div class="users-conversation" id="userChatTab"
                                        style="scrollbar-width: none;height: 55vh; width:100%;border:2px solid green;">
                                        <div class="single-message-box" id="appendTextBox"
                                            style=" <?php echo ($callInformationSession['is_chat_pannel'] == 'no' ? 'pointer-events: none; opacity: 0.5;' : ''); ?>">


                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="parent" id="imageAppendIdChatBox1"
                                style="position:sticky;z-index:1001;display: flex;   transform: translate(300px, -60px);">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="row align-items-center" style="width:95%;margin-left:20px;margin-top:10px;">
                            <div class="col-7"
                                style=" <?php echo ($callInformationSession['is_chat_pannel'] == 'no' ? 'pointer-events: none; opacity: 0.5;' : ''); ?>">
                                <input type="text" autocomplete="off" class="form-control" id="messageSend"
                                    name="sendSMS" placeholder="Type your message..." />
                            </div>
                            <div class="col-1"
                                style="<?php echo ($callInformationSession['is_chat_pannel'] == 'no' ? 'pointer-events: none; opacity: 0.5;' : ''); ?>">
                                <a href="javascript:void(0);" class="emojies-btn"
                                    onclick="openFileDialogPopupChatBox1();">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="23.014" height="26.301"
                                        viewBox="0 0 23.014 26.301">
                                        <path id="Icon_metro-attachment" data-name="Icon metro-attachment"
                                            d="M19.815,10.328,18.146,8.661,9.8,17a3.539,3.539,0,0,0,5.005,5L24.82,12a5.9,5.9,0,1,0-8.342-8.341L5.967,14.166l-.023.022A8.226,8.226,0,0,0,17.58,25.82L17.6,25.8h0l7.175-7.174-1.669-1.667-7.175,7.173-.022.022a5.867,5.867,0,0,1-8.3-8.3l.023-.022v0L18.147,5.324a3.539,3.539,0,1,1,5.006,5L13.141,20.338a1.18,1.18,0,0,1-1.669-1.667l8.343-8.342Z"
                                            transform="translate(-3.535 -1.928)" fill="#363636" opacity="0.5" />
                                    </svg>
                                </a>
                            </div>

                            <!-- //emojie button ..................................................................... -->
                            <div class="col-1"
                                style="<?php echo ($callInformationSession['is_chat_pannel'] == 'no' ? 'pointer-events: none; opacity: 0.5;' : ''); ?>">
                                <a href="javascript:void(0);" class="attatchments-btn" id="emojiButtonChatBox1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24.751" height="24.751"
                                        viewBox="0 0 24.751 24.751">
                                        <g id="Icon_feather-smile" data-name="Icon feather-smile"
                                            transform="translate(1.225 1.225)" opacity="0.5">
                                            <path id="Path_480" data-name="Path 480"
                                                d="M25.3,14.151A11.151,11.151,0,1,1,14.151,3,11.151,11.151,0,0,1,25.3,14.151Z"
                                                transform="translate(-3 -3)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_481" data-name="Path 481"
                                                d="M12,21a6.021,6.021,0,0,0,4.46,2.23A6.021,6.021,0,0,0,20.921,21"
                                                transform="translate(-5.31 -7.619)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_482" data-name="Path 482" d="M13.5,13.5h.011"
                                                transform="translate(-5.694 -5.694)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_483" data-name="Path 483" d="M22.5,13.5h.011"
                                                transform="translate(-8.004 -5.694)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                        </g>
                                    </svg>
                                </a>
                            </div>
                            <!-- ............................................................................................... -->

                            <div class="col-1"
                                style=" <?php echo ($callInformationSession['is_chat_pannel'] == 'no' ? 'pointer-events: none; opacity: 0.5;' : ''); ?>">
                                <a href="javascript:void(0)" class="send-msg-btn" id="chat3autoclick"
                                    onclick="appendChat();">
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
                    <div class="row" style="background-color:white;margin-left:8%; ">

                        <div class="emoji-picker" id="emojiPickerChatBox1"
                            style="width:220px;height:90px;overflow-y: scroll;display:none;">
                            <br>
                            <span style="cursor:pointer;">😀</span>
                            <span style="cursor:pointer;">😂</span>
                            <span style="cursor:pointer;">😍</span>
                            <span style="cursor:pointer;">😎</span>
                            <span style="cursor:pointer;">😢</span>
                            <span style="cursor:pointer;">👍</span>
                            <span style="cursor:pointer;">🎉</span>
                            <span style="cursor:pointer;">👋</span>
                            <span style="cursor:pointer;">👌</span>
                            <span style="cursor:pointer;">️🥰</span>
                            <span style="cursor:pointer;">🧑‍</span>
                        </div>

                    </div>
                </div>
            </div>


            <div class="col-4">


                <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                        <label style="color:black;font-size:30px;"><b>Loby Waiting Area</b></label>
                    </div>
                </div>


                <div class="row">
                    <div class="col-12">
                        <!-- 3-dot dropdown aligned to the right -->
                        <div class="dropdown"
                            style="position: relative; display: inline-block;background-color: white;margin-left:88%;">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                ...
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton"
                                style="background-color: white;">
                                <li><a class="dropdown-item" href="#" onclick="AcceptAllToJoinVideoCall();">Join All</a>
                                </li>

                            </ul>
                        </div>

                        <div class="modal-body" id="chat1Body" style="background-color:white; border:2px solid black;">
                            <div id="joiner_lists"
                                style="width:100%; height:50vh; display: flex; flex-wrap: wrap; justify-content: center;">
                                <!-- Add more user entries similarly -->
                            </div>
                        </div>
                    </div>
                </div>






            </div>
        </div>
    </div>

    <!-- <section style="background-color:rgb(9, 10, 10);">
        <div class="video_call_box mt-3">
            <div class="row">
                <div class="col-5 offset-1">
                    <div class="row">
                        <div class="col-12" id="video-container">
                            <video id="video" width="530" height="360" autoplay
                                style="background-color:black; border-radius: 10px;"></video>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-4" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-success" style="width:180px;height:50px;"
                                onclick="setMicOnOff();" id="micButton">mic-hd</button>
                        </div>
                        <div class="col-4" style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-success" style="width:180px;height:50px;"
                                onclick="setCamOnOff();" id="cameraButton">lg
                                camera</button>
                        </div>
                    </div>
                </div>
                <div class="col-6" id="joiner_panel" style="display:none;">

                    <div class="row">
                        <div class="col-2 offset-2">
                            <img src="" style="width:80px;height:80px;border-radius: 50%;" id="join_person_pic">
                        </div>
                        <div class="col-6 ">
                            <p style="font-size: 30px; font-weight: bold; color:#090a01;">Joiner Name:</p>
                            <p id="joiner_name" style="font-size: 25px; font-weight: bold; color:#090a01;">Joiner Name:
                            </p>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-3 offset-2"
                            style="display: flex; justify-content: center; align-items: center;">
                            <button type="button" class="btn  btn-primary" style="width:180px;height:50px;"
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

    <?php  if ($callInformationSession['lobby_intro_video'] != 'no_file') {?>
    <section class="d-flex justify-content-center align-items-center w-100" style="height: 25vh;margin-top:30vh;">
        <div class="row">
            <div class="col-md-12 ">
                <h2 class="title">Introductory Video</h2>
            </div>
        </div>
    </section>
    <section class="d-flex justify-content-center align-items-center w-100">

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <video class="video-player" controls style="border-radius: 20px; border: 2px solid black;" muted
                    autoplay>
                    <source src="{{ $callInformationSession['lobby_intro_video'] }}" type="video/mp4">

                </video>
            </div>
        </div>
    </section>
    <br>
    <br>
    <br>
    <?php } ?>
    <section>
        <?php if ($callInformationSession['is_text_ticker'] == 'yes') { ?>
        <div class="row">
            <div class="ticker-container">
                <div class="ticker" id="ticker">
                    <!-- Ticker content is initially loaded here -->
                    <?php
    $content = $callInformationSession['text_ticker_content'];
    echo "<span>" . $content . "</span>"; // Initially load the content
                    ?>
                </div>
            </div>

        </div>

        <?php } ?>
    </section>

    <input type="file" name="txtMessageFilesChatBox1" multiple="multiple" id="txtMessageFilesChatBox1"
        style="display:none;">


    <div class="modal fade" id="notifyModal" tabindex="-1" aria-labelledby="notifyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notifyModalLabel">Video Call Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-success">
                  <b>  Notification send to User </b>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Okay</button>
                </div>
            </div>
        </div>
    </div>



</body>


<script>
    var videoElement = document.getElementById('video');
    var startCameraButton = document.getElementById('start-camera');
    var camStatus = true;
    var micStatus = true;
    var stream = null;
    var isCallingWindowAppear = false;
    let channelNamePeerToPeer = '<?php echo $callInformationSession['channelID']; ?>';

    // Select the ticker container and get the initial ticker text content
    const tickerElement = document.getElementById('ticker');
    const tickerText = '<?php echo addslashes($callInformationSession['text_ticker_content']); ?>'; // Ensure content is properly escaped for JS

    // Function to append ticker text with duplication for seamless looping
    function appendTickerText() {
        if (tickerElement) {
            const tickerItem = document.createElement('span');
            tickerItem.textContent = tickerText;
            tickerElement.appendChild(tickerItem); // Add one copy

            // Add the same text again to create a seamless loop
            const tickerItemDuplicate = document.createElement('span');
            tickerItemDuplicate.textContent = tickerText;
            tickerElement.appendChild(tickerItemDuplicate); // Add a second copy
        }
    }

    // Initial content setup
    appendTickerText();

    // Keep adding content every 500ms to keep the ticker moving
    setInterval(appendTickerText, 8000);
    // Append new ticker text periodically



    // Function to start the camera and display video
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
        window.scrollTo(0, document.body.scrollHeight);
        checkLobyWaitingClients();
    };


    function setOffVideoCam() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
            videoElement.srcObject = null;
        }
    }
    var participant_email = "";
    function checkLobyWaitingClients() {
        setInterval(function () {
            document.getElementById("joiner_lists").innerHTML = null;
            console.log('checking clients waiting in loby:<?php echo $callInformationSession['channelID']; ?>');
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('CheckLobyWaitingClientsScheduleMeeting.post')}}",
                data: { 'channelId': '<?php echo $callInformationSession['channelID']; ?>' },
                success: function (response) {


                    if (response.status === 'success') {
                        // Parse and work with the returned data
                        console.log(response.data); // Logs the data array from the response

                        // Example: Loop through the data and display some properties
                        response.data.forEach(function (item) {

                            // Create the parent div element with class "user"
                            var userDiv = document.createElement('div');
                            userDiv.classList.add('user');
                            userDiv.style.textAlign = 'center';
                            userDiv.style.margin = '10px';

                            // Create the image element
                            var img = document.createElement('img');
                            img.src = 'ProfileImages/Images/' + item.profile_picture; // Replace with the actual source dynamically
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.borderRadius = '50%';
                            img.id = 'caller_profile_pic';
                            img.style.cursor = 'pointer';
                            img.title = 'Click To Allow The Participant';
                            img.onclick = function () {
                                acceptToJoin(item); // Pass the current `item` to the function (if needed)
                            };
                            // Create the text div element for the name
                            var nameDiv = document.createElement('div');
                            nameDiv.style.color = 'black';
                            nameDiv.style.marginTop = '15px';
                            nameDiv.textContent = item.first_name; // Replace with the dynamic name if needed

                            // Append the image and name to the parent div
                            userDiv.appendChild(img);
                            userDiv.appendChild(nameDiv);
                            document.getElementById("joiner_lists").appendChild(userDiv);
                            // Append the userDiv to the body or any other container element
                            // document.body.appendChild(userDiv); // Or append to a specific container if necessary


                        });




                        response.MeetingLinkData.forEach(function (item) {
                            // Create the parent div element with class "user"
                            var userDiv = document.createElement('div');
                            userDiv.classList.add('user');
                            userDiv.style.textAlign = 'center';
                            userDiv.style.margin = '10px';

                            // Create the image element
                            var img = document.createElement('img');
                            img.src = 'ProfileImages/Images/' + item.participant_profile_pic; // Replace with the actual source dynamically
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.borderRadius = '50%';
                            img.id = 'caller_profile_pic';
                            img.style.cursor = 'pointer';
                            img.title = 'Click To Allow The Participant';
                            img.onclick = function () {
                                acceptToJoin(item); // Pass the current `item` to the function (if needed)
                            };
                            // Create the text div element for the name
                            var nameDiv = document.createElement('div');
                            nameDiv.style.color = 'black';
                            nameDiv.style.marginTop = '15px';
                            nameDiv.textContent = item.participant_name; // Replace with the dynamic name if needed

                            // Append the image and name to the parent div
                            userDiv.appendChild(img);
                            userDiv.appendChild(nameDiv);
                            document.getElementById("joiner_lists").appendChild(userDiv);
                            // Append the userDiv to the body or any other container element
                            // document.body.appendChild(userDiv); // Or append to a specific container if necessary

                        });

                    }

                    if (response.IsMessageFound == true) {
                        var dataObj = response.latestMessage;
                        var photoList = response.photoList;
                        var folderPath = response.ImagePath;
                        // console.log('Images Array NAME::'+photoList.length);
                        dataObj.forEach(function (dataObj) {
                            if (dataObj.sended_text.includes("exit:")) {
                                let parts = dataObj.sended_text.split(":");
                                if (uidd == parseInt(parts[1])) {
                                    client.leave();
                                    let parentElement = document.getElementById("TopVideoContainer");
                                    for (let uid in remoteUsers) {
                                        let childElement = document.getElementById(`videobox${uid}`);
                                        if (parentElement && childElement) {
                                            parentElement.removeChild(childElement);

                                        }
                                    }
                                    var modal = new bootstrap.Modal(document.getElementById('exitfromchat'));
                                    modal.show();
                                }
                            } else {
                                createMessageBoxRight(dataObj.sended_text, dataObj.profile_pic_sender,
                                    photoList, folderPath);
                            }

                            deleteReadMessage(dataObj.id);
                        });
                    }














                }, error: function (xhr, status, error) {
                    //  alert(xhr.responseText);
                }
            });

        }, 10000);
    }//...................................................


    function deleteReadMessage(messagId) {
        var formData = new FormData();

        formData.append('messageId', messagId);
        console.log('checking users messages routine is running.............running')
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{ route('deleteReadedChatMessageGroupLobyPage.post')}}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting contentType
            success: function (data) {
            },
            error: function (xhr, status, error) {
            }
        });
    }






    function AcceptAllToJoinVideoCall() {
        const myModal = new bootstrap.Modal(document.getElementById('notifyModal'));
        myModal.show();
        setOffVideoCam();
        $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('AcceptAllParticipantRequestForJoiningVideoCallRoom.post')}}",
            data: { 'channelId': '<?php echo $callInformationSession['channelID']; ?>' },
            success: function (response) {


                if (response.status === 'success') {

                }
            }
        });

    }
    function acceptToJoin(item) {
        setOffVideoCam();

        const myModal = new bootstrap.Modal(document.getElementById('notifyModal'));
        myModal.show();
        if (isCallingWindowAppear == false) {
            OpenVideoCallingWindow();

        }
        // Add your custom functionality here
        // For example, open a modal, navigate to another page, etc.
        var formData = new FormData();
        formData.append('user_email', item.user_email);
        formData.append('channelId', item.channel_id);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{ route('AcceptParticipantRequestForJoiningVideoCallRoom.post') }}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (response) {

            },
            error: function (xhr, status, error) {

            }
        });

    }


    function RejectCall() {


        var formData = new FormData();
        formData.append('participant_email', participant_email);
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
    // function deleteLobyWaitingUserEntryFromDB(channelId) {
    //     setInterval(function () {
    //         console.log('checking video call..............');
    //         $.ajax({
    //             type: 'POST',
    //             headers: {
    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //             },
    //             url: "{{ route('DeleteLobyWaitingClientEntry')}}",
    //             data: { 'channelId': channelId },
    //             success: function (data) {

    //             }, error: function (xhr, status, error) {
    //                 //  alert(xhr.responseText);
    //             }
    //         });

    //     }, 4000);
    // }//...................................................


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
        if(isCallingWindowAppear==true){
            return;
        }
        setOffVideoCam();
        isCallingWindowAppear = true;
        window.open("{{route('NormalMeetingVideoCallDesktopView')}}?camStatus=" + encodeURIComponent(camStatus) + "&micStatus=" + encodeURIComponent(micStatus) + "&channelId=" + encodeURIComponent('<?php echo $callInformationSession['channelID']; ?>') + "&user_email=" + encodeURIComponent(participant_email), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000,height=1000");

    }



    function appendChat() {


        var text = document.getElementById("messageSend").value;
        if (text.length == 0) {
            alert("Type Message...!")
            return;
        }
        var files = document.getElementById('txtMessageFilesChatBox1').files;
        document.getElementById("messageSend").value = "";
        message_aPP = document.getElementById("appendTextBox");
        var messageBox = document.createElement('div');
        messageBox.classList.add('single-message-box-inner', 'right');
        messageBox.id = 'messageAppendBoxMainPage_Send_Home';
        messageBox.style.display = 'flex';
        messageBox.style.marginTop = '16px';
        // Create the <div> for avatar
        var avatarDiv = document.createElement('div');
        avatarDiv.classList.add('avatar');
        // Create the <img> element for the avatar
        var avatarImg = document.createElement('img');
        avatarImg.src =
            "ProfileImages/Images/<?php echo isset($userProfileData['profile_picture']) ? htmlspecialchars($userProfileData['profile_picture'], ENT_QUOTES) : 'default.jpg'; ?>";
        if (avatarImg.src.includes('default')) {
            avatarImg.src = "ProfileImages/Images/" + '<?php echo $callInformationSession['caller_picture'];?>';
        }
        avatarImg.alt = '';
        avatarImg.id = 'p_iamg_send'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
        // Append the avatar image to the avatar <div>
        // avatarDiv.appendChild(avatarImg);
        // Create the <div> for message content
        var messageDiv = document.createElement('div');
        messageDiv.classList.add('single-message');
        messageDiv.style.width = 'calc(100% - 50px)';
        messageDiv.style.paddingLeft = '16px';
        // Create the <div> for message text
        var textDiv = document.createElement('div');
        textDiv.id = 'p_text_send';
        textDiv.innerText = text;
        // Create the <div> for message time
        var timeDiv = document.createElement('div');
        timeDiv.id = 't_time_send';
        timeDiv.innerHTML = '<?php echo date('h:i A'); ?>';
        timeDiv.style.fontSize = '10px';
        timeDiv.style.textAlign = 'left';
        // Appnd the message text and time <div>s to the message <div>
        messageDiv.appendChild(textDiv);
        messageDiv.appendChild(timeDiv);
        // Append the avatar <div> and message <div> to the main message box <div>
        messageBox.appendChild(avatarDiv);
        messageBox.appendChild(messageDiv);
        message_aPP.appendChild(messageBox);
        //messageBox.style.display = 'none';
        const element = document.getElementById('appendTextBox');
        element.scrollTop = element.scrollHeight;
        var formData = new FormData();
        // Add chatText and visitor_email to formData
        formData.append('chatText', text);
        formData.append('channelId', channelNamePeerToPeer);

        // Add files to formData
        for (var i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{ route('submitVideoChatLobyPage.post') }}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (response) {

            },
            error: function (xhr, status, error) {

            }
        });

        if (files.length > 0) {

            appendSingleImage(files, "null", "own", "null", "null", "chatBox1");
        }
        document.getElementById('txtMessageFilesChatBox1').value = '';
        scrollToBottomTab1();
        //messageBox.style.display = 'none';
        document.getElementById('imageAppendIdChatBox1').innerHTML = null;

    }

    function scrollToBottomTab1() {
        setTimeout(
            function () {
                const element = document.getElementById('userChatTab');
                element.scrollTop = element.scrollHeight;
            }, 1000);
    }

    function appendSingleImage(files, imagesList, messageType, folderPath, profilePic, messageBoxId) {

        var randomInt = Math.floor(Math.random() * (800000 - 10) + 10);
        // Create the outer div with class single-message-box
        var singleMessageBox = document.createElement('div');
        singleMessageBox.style.width = "100%";

        singleMessageBox.className = 'single-message-box';


        // Create the inner div with class single-message-box-inner and data attributes
        var singleMessageBoxInner = document.createElement('div');

        singleMessageBoxInner.className = 'single-message-box-inner';

        //  singleMessageBoxInner.style.border = '1px solid black';
        //  singleMessageBoxInner.style.alignContent = 'right';
        singleMessageBoxInner.setAttribute('data-bs-toggle', 'modal');
        singleMessageBoxInner.setAttribute('data-bs-target', '#chatGalleryOneItemModal' + randomInt);

        // Create the avatar div
        var avatarDiv = document.createElement('div');
        avatarDiv.className = 'avatar';
        avatarDiv.style.cssText = 'text-align: right;';

        // Create the img element for the avatar
        var avatarImg = document.createElement('img');

        if (messageType == "otherSide") {
            singleMessageBoxInner.classList.add('single-message-box-inner', 'left');
            avatarDiv.classList.add('single-message-box-inner', 'left');
            avatarImg.src = `ProfileImages/Images/` + profilePic;
        } else {

            singleMessageBoxInner.classList.add('single-message-box-inner', 'right');
            avatarDiv.classList.add('single-message-box-inner', 'right');
            avatarImg.src =
                'ProfileImages/Images/<?php echo isset($userProfileData["profile_picture"]) ? htmlspecialchars($userProfileData["profile_picture"], ENT_QUOTES) : "default.jpg"; ?>';


        }

        avatarImg.alt = 'avatar';

        // Append the avatar image to the avatar div
        avatarDiv.appendChild(avatarImg);



        // Create the single message div with class single-message
        var singleMessageDiv = document.createElement('div');
        singleMessageDiv.className = 'single-message p-0 bg-transparent';

        // Create the chat media gallery div with class chat-media-gallery and one-item
        var chatMediaGalleryDiv = document.createElement('div');

        if (messageType == "otherSide") {

            if (imagesList.length == 1) {
                chatMediaGalleryDiv.className = 'chat-media-gallery one-item';
            } else if (imagesList.length == 2) {
                chatMediaGalleryDiv.className = 'chat-media-gallery two-item';
            } else if (imagesList.length == 3) {
                chatMediaGalleryDiv.className = 'chat-media-gallery three-item';
            } else if (imagesList.length == 4) {
                chatMediaGalleryDiv.className = 'chat-media-gallery four-item';
            } else if (imagesList.length > 4) {
                chatMediaGalleryDiv.className = 'chat-media-gallery more-than-four-item';
            }

            for (var i = 0; i < imagesList.length; i++) {
                if (i > 3) {
                    break;
                }
                (function (file) {
                    // Create the item box div
                    var itemBoxDiv = document.createElement('div');
                    itemBoxDiv.className = 'item-box';

                    // Create the image element for the image
                    var imgElement = document.createElement('img');
                    imgElement.src = folderPath + "/" + file;

                    itemBoxDiv.appendChild(imgElement);

                    // Append the item box div to the chat media gallery div
                    chatMediaGalleryDiv.appendChild(itemBoxDiv);
                })(imagesList[i]);
            }


            if (imagesList.length > 4) {
                var remPic = imagesList.length - 4;
                // Create the div element
                var numberLayerDiv = document.createElement('div');
                // Set the class name
                numberLayerDiv.className = 'number-layer';
                // Set the inner text
                numberLayerDiv.textContent = '+' + remPic;
                chatMediaGalleryDiv.appendChild(numberLayerDiv);

            }



        } else {

            if (files.length == 1) {
                chatMediaGalleryDiv.className = 'chat-media-gallery one-item';
            } else if (files.length == 2) {
                chatMediaGalleryDiv.className = 'chat-media-gallery two-item';
            } else if (files.length == 3) {
                chatMediaGalleryDiv.className = 'chat-media-gallery three-item';
            } else if (files.length == 4) {
                chatMediaGalleryDiv.className = 'chat-media-gallery four-item';
            } else if (files.length > 4) {
                chatMediaGalleryDiv.className = 'chat-media-gallery more-than-four-item';
            }

            for (var i = 0; i < files.length; i++) {
                if (i > 3) {
                    break;
                }
                (function (file) {
                    // Create the item box div
                    var itemBoxDiv = document.createElement('div');
                    itemBoxDiv.className = 'item-box';

                    // Create the image element for the image
                    var imgElement = document.createElement('img');

                    // Create a new FileReader instance
                    var reader = new FileReader();

                    // Define what happens when the file is read
                    reader.onload = function (e) {
                        // Set the src attribute to the result of the FileReader
                        imgElement.src = e.target.result;
                    };

                    // Read the file as a Data URL (base64 string)
                    reader.readAsDataURL(file);

                    // Append the image to the item box div
                    itemBoxDiv.appendChild(imgElement);

                    // Append the item box div to the chat media gallery div
                    chatMediaGalleryDiv.appendChild(itemBoxDiv);
                })(files[i]);
            }


            if (files.length > 4) {
                var remPic = files.length - 4;
                // Create the div element
                var numberLayerDiv = document.createElement('div');
                // Set the class name
                numberLayerDiv.className = 'number-layer';
                // Set the inner text
                numberLayerDiv.textContent = '+' + remPic;
                chatMediaGalleryDiv.appendChild(numberLayerDiv);
            }
        }

        // Append the chat media gallery div to the single message div
        singleMessageDiv.appendChild(chatMediaGalleryDiv);

        // Append the avatar div and single message div to the inner div

        if (messageType == "otherSide") {
            singleMessageBoxInner.appendChild(avatarDiv);
            singleMessageBoxInner.appendChild(singleMessageDiv);
        } else {
            singleMessageBoxInner.appendChild(avatarDiv);
            singleMessageBoxInner.appendChild(singleMessageDiv);

        }

        // Append the inner div to the outer div
        singleMessageBox.appendChild(singleMessageBoxInner);
        singleMessageBox.style.marginTop = "10px";


        // Append the outer div to the document body or any other desired parent element
        if (messageBoxId == 'chatBox1') {
            document.getElementById('appendTextBox').appendChild(singleMessageBox);
        } else if (messageBoxId == 'chatBox2') {
            document.getElementById('appendTextBox2').appendChild(singleMessageBox);
        } else if (messageBoxId == 'chatBox3') {
            document.getElementById('appendTextBox3').appendChild(singleMessageBox);
        }


        // Create the modal dialog div with class modal fade
        var modalDialog = document.createElement('div');
        modalDialog.className = 'modal fade';
        modalDialog.id = 'chatGalleryOneItemModal' + randomInt;
        modalDialog.setAttribute('tabindex', '-1');
        modalDialog.setAttribute('aria-labelledby', 'chatGalleryOneItemModalLabel');
        modalDialog.setAttribute('aria-hidden', 'true');
        // Create the modal dialog center div with class modal-dialog modal-dialog-center
        var modalDialogCenter = document.createElement('div');
        modalDialogCenter.className = 'modal-dialog modal-dialog-center';
        var modalHeader = document.createElement('div');
        modalHeader.classList.add('modal-header');
        modalHeader.style.backgroundColor = 'white';
        modalHeader.style.height = '50px'; // Adjust the height as needed
        // Create the close button
        var closeButton = document.createElement('button');
        closeButton.setAttribute('type', 'button');
        closeButton.classList.add('close');
        closeButton.setAttribute('data-dismiss', 'modal');
        closeButton.setAttribute('aria-label', 'Close');
        closeButton.style.height = '40px';
        closeButton.style.marginLeft = 'auto';

        // Create the close icon (times symbol)
        var closeIcon = document.createElement('span');
        closeIcon.setAttribute('aria-hidden', 'true');
        closeIcon.innerHTML = '&times;';

        // Append the close icon to the close button
        closeButton.appendChild(closeIcon);

        // Append the close button to the modal header
        modalHeader.appendChild(closeButton);
        modalDialogCenter.appendChild(modalHeader);





        // Create the modal content div with class modal-content
        var modalContent = document.createElement('div');
        modalContent.className = 'modal-content';
        // Create the modal body div with class modal-body
        var modalBody = document.createElement('div');
        modalBody.className = 'modal-body';
        // Create the chat media gallery carousel div with class carousel slide
        var chatMediaGalleryCarousel = document.createElement('div');
        chatMediaGalleryCarousel.id = 'chatMediaGalleryCarousel' + randomInt;
        chatMediaGalleryCarousel.className = 'carousel slide';
        chatMediaGalleryCarousel.setAttribute('data-bs-ride', 'carousel');
        // Create the carousel inner div with class carousel-inner
        var carouselInner = document.createElement('div');
        // Set multiple class names
        carouselInner.className = 'carousel-inner carousel slide pointer-event';

        // Set the data attributes
        carouselInner.setAttribute('data-interval', 'false');
        carouselInner.setAttribute('data-bs-ride', 'carousel');

        if (messageType == "otherSide") {
            for (var i = 0; i < imagesList.length; i++) {
                (function (file) {

                    // Create the carousel item div with class carousel-item active
                    var carouselItem = document.createElement('div');

                    carouselItem.style.justifyContent = 'center'; // Center horizontally
                    carouselItem.style.alignItems = 'center';
                    // Create the item box div

                    if (i == 0) {
                        carouselItem.className = 'carousel-item active';
                    } else {
                        carouselItem.className = 'carousel-item';
                    }

                    // Create the image element for the image
                    var imgElementt = document.createElement('img');
                    imgElementt.className = 'd-block w-100';
                    imgElementt.src = folderPath + "/" + file;
                    // Append the image to the carousel item div
                    carouselItem.appendChild(imgElementt);
                    // Append the carousel item to the carousel inner div
                    carouselInner.appendChild(carouselItem);



                })(imagesList[i]);
            }


        } else {


            for (var i = 0; i < files.length; i++) {
                (function (file) {

                    // Create the carousel item div with class carousel-item active
                    var carouselItem = document.createElement('div');

                    carouselItem.style.justifyContent = 'center'; // Center horizontally
                    carouselItem.style.alignItems = 'center';
                    // Create the item box div

                    if (i == 0) {
                        carouselItem.className = 'carousel-item active';
                    } else {
                        carouselItem.className = 'carousel-item';
                    }


                    // Create the image element for the image
                    var imgElementt = document.createElement('img');
                    //   imgElementt.style.width="90%";
                    //   imgElementt.style.height="50vh";
                    imgElementt.className = 'd-block w-100';
                    const readerr = new FileReader();
                    // Define what happens when the file is read
                    readerr.onload = function (e) {

                        // Set the src attribute
                        imgElementt.src = e.target.result;
                        // Append the image to the desired container

                    };
                    // Read the file as a Data URL (base64 string)
                    readerr.readAsDataURL(file);


                    // Append the image to the carousel item div
                    carouselItem.appendChild(imgElementt);

                    // Append the carousel item to the carousel inner div
                    carouselInner.appendChild(carouselItem);



                })(files[i]);
            }


        }



        // Create the carousel control prev button
        var controlPrevButton = document.createElement('button');
        controlPrevButton.className = 'carousel-control-prev';
        controlPrevButton.type = 'button';
        controlPrevButton.setAttribute('data-bs-target', '#chatMediaGalleryCarousel' + randomInt);
        controlPrevButton.setAttribute('data-bs-slide', 'prev');
        controlPrevButton.setAttribute('style',
            'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');
        // Create the span for the carousel control prev icon
        var prevIconSpan = document.createElement('span');
        prevIconSpan.className = 'carousel-control-prev-icon';

        prevIconSpan.setAttribute('aria-hidden', 'true');

        // Create the visually hidden span for the carousel control prev
        var prevVisuallyHiddenSpan = document.createElement('span');
        prevVisuallyHiddenSpan.className = 'visually-hidden';

        prevVisuallyHiddenSpan.textContent = 'Previous';

        // Append the icon and visually hidden span to the control prev button
        controlPrevButton.appendChild(prevIconSpan);
        controlPrevButton.appendChild(prevVisuallyHiddenSpan);

        // Create the carousel control next button
        var controlNextButton = document.createElement('button');
        controlNextButton.className = 'carousel-control-next';
        controlNextButton.type = 'button';
        controlNextButton.setAttribute('data-bs-target', '#chatMediaGalleryCarousel' + randomInt);
        controlNextButton.setAttribute('data-bs-slide', 'next');
        controlNextButton.setAttribute('style',
            'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');


        // Create the span for the carousel control next icon
        var nextIconSpan = document.createElement('span');
        nextIconSpan.className = 'carousel-control-next-icon';

        nextIconSpan.setAttribute('aria-hidden', 'true');

        // Create the visually hidden span for the carousel control next
        var nextVisuallyHiddenSpan = document.createElement('span');
        nextVisuallyHiddenSpan.className = 'visually-hidden';
        nextVisuallyHiddenSpan.textContent = 'Next';

        // Append the icon and visually hidden span to the control next button
        controlNextButton.appendChild(nextIconSpan);
        controlNextButton.appendChild(nextVisuallyHiddenSpan);

        // Append the carousel inner div, control prev button, and control next button to the chat media gallery carousel div
        chatMediaGalleryCarousel.appendChild(carouselInner);
        chatMediaGalleryCarousel.appendChild(controlPrevButton);
        chatMediaGalleryCarousel.appendChild(controlNextButton);

        // Append the chat media gallery carousel div to the modal body div
        modalBody.appendChild(chatMediaGalleryCarousel);

        // Append the modal body div to the modal content div
        modalContent.appendChild(modalBody);

        // Append the modal content div to the modal dialog center div
        modalDialogCenter.appendChild(modalContent);

        // Append the modal dialog center div to the modal dialog div
        modalDialog.appendChild(modalDialogCenter);

        // Append the modal dialog div to the document body or any other desired parent element
        document.body.appendChild(modalDialog);

        setTimeout(
            function () {
                var contentDiv = document.getElementById('UserChatConversationArea');
                //  contentDiv.scrollTop = contentDiv.scrollHeight;
            }, 2000);



    }

    function openFileDialogPopupChatBox1() {
        document.getElementById("txtMessageFilesChatBox1").click();
    }
    document.getElementById('txtMessageFilesChatBox1').addEventListener('change', function (event) {
        document.getElementById('imageAppendIdChatBox1').innerHTML = null;
        xPosition = 0;
        yPostion = 0;
        count = 0;
        const files = event.target.files; // Get the selected files (FileList object)
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (file) {
                const reader = new FileReader();
                // Define what happens when the file is read
                reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.style.borderRadius = '50%';
                    img.style.width = '50px';
                    img.style.height = '50px';
                    img.style.border = '1px solid gray';
                    if (count == 0) {
                        img.style.position = 'relative';
                        count = count + 1;
                    } else {
                        img.style.position = 'absolute';
                    }
                    img.style.top = xPosition + "px";
                    img.style.left = yPostion + "px";
                    xPosition = xPosition + 5;
                    yPostion = yPostion + 5;

                    // Set the src attribute
                    img.src = e.target.result;
                    // Append the image to the desired container
                    document.getElementById('imageAppendIdChatBox1').appendChild(img);
                };
                // Read the file as a Data URL (base64 string)
                reader.readAsDataURL(file);
            }

        }
        const file = event.target.files[0]; // Get the selected file
        //  scrollToBottomTab1();
    });


    function createMessageBoxRight(message, profilePic, imagesList, folderPath) {
        // Create the outer container
        message_aPP = document.getElementById("appendTextBox");
        var messageBox = document.createElement('div');
        messageBox.classList.add('single-message-box-inner', 'left');
        messageBox.style.display = 'flex';
        messageBox.style.marginTop = '16px';
        // Create the <div> for avatar
        var avatarDiv = document.createElement('div');
        avatarDiv.classList.add('avatar');

        const img = document.createElement('img');
        img.src = `ProfileImages/Images/` + profilePic;
        img.style.width = "50px";
        img.style.height = "50px";
        img.id = 'p_iamg_send';
        img.style.borderRadius = "50%";  // This makes the image circular
        img.style.objectFit = "cover";
        img.classList.add('img-fluid');



        // Append the avatar image to the avatar <div>
        avatarDiv.appendChild(img);
        // Create the <div> for message content
        var messageDiv = document.createElement('div');
        messageDiv.classList.add('single-message');
        messageDiv.style.width = 'calc(100% - 50px)';
        messageDiv.style.paddingLeft = '16px';
        // Create the <div> for message text
        var textDiv = document.createElement('div');
        textDiv.id = 'p_text_send';
        textDiv.innerText = message;
        // Create the <div> for message time
        var timeDiv = document.createElement('div');
        timeDiv.id = 't_time_send';
        timeDiv.innerHTML = '<?php echo date('h:i A'); ?>';
        timeDiv.style.fontSize = '10px';
        timeDiv.style.textAlign = 'left';
        // Appnd the message text and time <div>s to the message <div>
        messageDiv.appendChild(textDiv);
        messageDiv.appendChild(timeDiv);
        // Append the avatar <div> and message <div> to the main message box <div>
        messageBox.appendChild(avatarDiv);
        messageBox.appendChild(messageDiv);
        message_aPP.appendChild(messageBox);
        var contentDiv = document.getElementById('userChatTab');
        contentDiv.scrollTop = contentDiv.scrollHeight;

        if (imagesList.length > 0) {


            appendSingleImage(null, imagesList, "otherSide", folderPath, profilePic, "chatBox1");

        }


    }
    function closeWindows() {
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