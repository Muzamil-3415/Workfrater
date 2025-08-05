<?php
use App\Facades\GetVideoCallInfo;
$callInformationSession = GetVideoCallInfo::getReceiverVideoCallInformationPeerToPeerVideoCall($channel_id,$type);
$uploadVidoeDateTime = date('Y-m-d h-i-sa');
$dateForCanvas = date('Y-m-d h:i:sa');
$session_emailId = Session::get('emailId');
$uploadVidoeDateTime = str_replace(' ', 'k', $uploadVidoeDateTime);
$listOfMeetingPersons = GetVideoCallInfo::getChannelPersonalInfoPeerToPeerVideoCall($callInformationSession['channelID']);
$userId = 1;
foreach ($listOfMeetingPersons as $person) {
    $id = $person['id'];
    $calling_email = $person['calling_email'];
    // Access individual elements of each $person array
    if ($session_emailId != $calling_email) {
        $joiner_email = $calling_email;


    }

    $calling_name = $person['calling_name'];
    if ($session_emailId == $calling_email) {
        $userId = $id;

    }
}
$jsonDataMeetingPersonas = json_encode($listOfMeetingPersons);

?>
<!DOCTYPE html>
<html>

<head>
    <!-- links and scripts -->
    <title>Workfrater</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        var listOfMeetingPersons;
        listOfMeetingPersons = <?php echo $jsonDataMeetingPersonas; ?>;
        var camStatus = <?php echo isset($camStatus) ? $camStatus : true; ?>;
        var micStatus = <?php echo isset($micStatus) ? $micStatus : true; ?>;


    </script>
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

        .fullScreen {
            width: 100%;
        }

        .half {
            width: 50%;
        }

        .headerDiv {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            /* Prevents the flex items from wrapping */
            border: 1px solid #ccc;
            padding: 10px;
            height: 160px;
            width: 100%;
            background-color: white;
        }

        .item {
            flex: 0 0 auto;
            /* Prevents the items from growing or shrinking */
            width: 140px;
            /* Set a fixed width for each item */
            margin-right: 10px;
            /* Add some space between items */
            border: 1px solid black;

            text-align: center;
        }

        .item-main-video {
            width: 100%;
            height: 76vh;

            margin-top: 20px;
            margin-left: 10px;
            margin-right: 10px;
            border: 2px solid black;
        }

        .item-main-chat {
            width: 90%;
            height: 76vh;

            margin-top: 20px;
            margin-left: 10px;
            margin-right: 10px;
            border: 2px solid black;
        }

        .dots {
            margin-top: 10px;

        }


        .tooltip {
            visibility: hidden;
            width: 200px;
            /* Adjust width for your suggestions */
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 5px;
            padding: 8px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            /* Position the tooltip above the select */
            left: 50%;
            margin-left: -100px;
            /* Center the tooltip */
            opacity: 0;
            transition: opacity 0.3s;
        }

        .tooltip-container {
            position: relative;
            display: inline-block;
        }

        .tooltip-container:hover .tooltip {
            visibility: visible;
            opacity: 1;
        }

        @media (max-height: 300px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 53vh;
                /* Height for viewport heights between 400px and 800px */
            }
        }

        @media (min-height: 301px) and (max-height: 600px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 26vh;
                /* Height for viewport heights between 400px and 800px */
            }
        }

        /* Media query for height ranges */
        @media (min-height: 601px) and (max-height: 700px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 19vh;
                /* Height for viewport heights between 400px and 800px */
            }
        }

        @media (min-height: 701px) and (max-height: 800px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 14vh;
                /* Height for viewport heights between 801px and 1200px */
            }
        }

        @media (min-height:801px) and (max-height:900px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 13vh;
                /* Height for viewport heights between 801px and 1200px */
            }

        }

        @media (min-height:901px) {
            .small-panal {
                background-color: black;
                margin-left: 1px;
                margin-right: 1px;
                display: flex;
                height: 5vh;
                /* Height for viewport heights between 801px and 1200px */
            }

        }

        .user-count {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        #user_count {
            font-size: 1.8em;
            font-weight: bold;
            color: #4CAF50;
            /* Green color */
        }

        .label {
            font-size: 1.2em;
            color: #555;
            /* Grey color */
        }

        #exampleModal {
            transform: translate(50px, 50px);
        }

        .modal-body {
            overflow-y: scroll;
            text-align: justify;
        }
    </style>
    <script>

        let APP_ID = "73e8edbdef7f4a6d81d4eae91be83a5f";
        let tokenPeerToPeer = null;
        let client;
        let channel;
        let isRecCall = false;
        let channelNamePeerToPeer = '<?php echo $callInformationSession['channelID']; ?>';
        //let channelNamePeerToPeer = "TcpekRm232";
        let uidd = Math.floor(Math.random() * 10000);;
        let localStream;
        let remoteStream;
        let peerConnection;
        let videoCountWeb = 1;
        let videoCount = 1;
        let localTracks = [];
        let remoteUsers = {};
        let localScreenTracks;
        let sharingScreen = false;
        let audioMuted = false;
        let screenCaptureStream;
        let isScreenIsShared = false;
        let userScreenType;
        let isWebCamOn = true;
        let user_count = 1;
        let remoteUserStreamPeerToPeer;
        var combinedStreamForLocal = null;
        let init = async (type, screenType) => {
            let counter = 1;
            userScreenType = screenType;
            client = AgoraRTC.createClient({ mode: 'rtc', codec: 'vp8' });
            await client.join(APP_ID, channelNamePeerToPeer, tokenPeerToPeer, uidd);

            client.on('user-published', handleUserPublished);
            client.on('user-left', handelVideoUserLeft);
            client.on('user-unpublished', (user, mediaType) => {
                if (mediaType === 'video') {
                    document.getElementById("user-remote_small_presenter").srcObject = null;
                }
            });
            joinStream(screenType);
        }

        function updateUserCount() {
            console.log('updateUserCount called. Remote users:', Object.keys(remoteUsers));
            document.getElementById('user_count').innerText = Object.keys(remoteUsers).length + 1;
        }

        let handleUserPublished = async (user, mediaType) => {
            console.log('handleUserPublished called for user:', user.uid, 'mediaType:', mediaType);
            remoteUsers[user.uid] = user;
            await client.subscribe(user, mediaType);
            if (mediaType === 'video') {
                let remoteVideoId = `remote-video-${user.uid}`;
                let remoteVideo = document.getElementById(remoteVideoId);
                if (!remoteVideo) {
                    remoteVideo = document.createElement('video');
                    remoteVideo.id = remoteVideoId;
                    remoteVideo.autoplay = true;
                    remoteVideo.className = 'small-panal';
                    document.getElementById('remote-video-container').appendChild(remoteVideo);
                }
                const stream = new MediaStream();
                stream.addTrack(user.videoTrack.getMediaStreamTrack());
                remoteVideo.srcObject = stream;
            }
            if (mediaType === 'audio') {
                user.audioTrack.play();
            }
        };

        // let handelVideoUserLeft = async (user) => {
        //     var element = document.getElementById(`small_video_frame_presenter`);
        //     if (element) {
        //         var container = document.getElementById("TopVideoContainer");
        //         container.removeChild(element);

        //     } else {
        //         console.log("Element not found!");
        //     }
        //     client.leave(() => {
        //     }, (err) => {
        //     });
        // }

        let handelVideoUserLeft = async (user) => {
            delete remoteUsers[user.uid];
            let remoteVideo = document.getElementById(`remote-video-${user.uid}`);
            if (remoteVideo) {
                remoteVideo.parentNode.removeChild(remoteVideo);
            }
        };

        let joinStream = async (screenTyle) => {
            try {
                localTracks = await AgoraRTC.createMicrophoneAndCameraTracks({}, {
                    encoderConfig: {
                        width: { min: 640, ideal: 1920, max: 1920 },
                        height: { min: 480, ideal: 1080, max: 1080 }
                    }
                });
                combinedStreamForLocal = new MediaStream();
                combinedStreamForLocal.addTrack(localTracks[1].getMediaStreamTrack());
                //localTracks[1].play(document.getElementById("user-local"));
                document.getElementById('user-local_small').srcObject = combinedStreamForLocal;

            } catch (error) {
                alert('Your Machine Does not have Video Cam Connected');

            }

            await client.publish([localTracks[0], localTracks[1]]);

            setOwnVideoDisplay();
            if (camStatus == false) {
                shareVideoPeerToPeer();
            }
            if (micStatus == false) {
                toggleAudioPeerToPeer();
            }
        }

        function setOwnVideoDisplay() {
            isScreenIsShared = false;
            document.getElementById("mic-btn").style.background = "green";
            document.getElementById("camera-btn").style.background = "#d4b1ee";
            document.getElementById("video-call-btn").style.background = "green";
            if (document.getElementById('user-local')) {
                document.getElementById("user-local").remove();
            }
            createUserLocalFrame();
            localTracks[1].play(document.getElementById("user-local"));
        }

        function createUserLocalFrame() {
            if (document.getElementById('user-local')) {
                document.getElementById("user-local").remove();
            }
            let player = `<div class="video-player" id="user-local" style="width:100%;height:70vh;"></div>`;
            document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
        }

        function setCallingPersonDisplay() {
            if (document.getElementById('user-local')) {
                document.getElementById("user-local").remove();
            }
            try {
                if (remoteUserStreamPeerToPeer !== undefined && remoteUserStreamPeerToPeer !== null) {
                    createUserLocalFrame();
                    remoteUserStreamPeerToPeer.videoTrack.play(document.getElementById("user-local"));
                } else {
                    console.error('remoteUserStreamPeerToPeer is undefined or null');
                }
            } catch (error) {
                console.error('An error occurred while playing the video track:', error);
            }

        }

        function updateUserCount() {
            // +1 for local user
            document.getElementById('user_count').innerText = Object.keys(remoteUsers).length + 1;
        }
        // Call this after user joins/leaves
        client.on('user-published', function(user, mediaType) {
            handleUserPublished(user, mediaType);
            updateUserCount();
        });
        client.on('user-left', function(user) {
            handelVideoUserLeft(user);
            updateUserCount();
        });

        init();
    </script>
</head>


<body>
    <div class="container-flude headerDiv" id="TopVideoContainer">
        <div class="item" style="width:12%;">
            <div class="row"
                style="border-bottom:1px solid black;;padding:0px;margin:0px;display:flex;background-color:gray;">
                @if($type == 'caller')
                    <div class="col-md-6" style="color: white;">
                        <b><?php    echo $callInformationSession['caller_name']; ?></b></div>
                @else
                    <div class="col-md-6" style="color: white;">
                        <b><?php    echo $callInformationSession['calling_person_name']; ?></b></div>
                @endif
                <div class="col-md-6">
                    <div class="text-end">
                        <div>
                            <a class="btn dropdown-toggle" href="#" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                aria-expanded="false" style="height:20px;padding-top:0px;">
                                <i class="fas fa-ellipsis-h" style="cursor:pointer;color:white"></i>
                            </a>

                            <!-- Dropdown Menu -->
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#" onclick="setOwnVideoDisplay();">View
                                        Screen</a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row small-panal">
                <div id="remote-video-container" class="row small-panal"></div>
            </div>
        </div>






        <!-- Presenter Frame............................................................... -->
        <div class="item" style="width:12%;" id="small_video_frame_presenter">
            <div class="row" style="border-bottom:1px solid black;;padding:0px;margin:0px;display:flex;">
                <div class="col-md-6">

                    @if($type == 'caller')
                        <b><?php    echo $callInformationSession['calling_person_name']; ?></b>
                    @else
                        <?php    echo $callInformationSession['caller_name']; ?></b>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="text-end">
                        <div>
                            <a class="btn dropdown-toggle" href="#" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                aria-expanded="false" style="height:20px;padding-top:0px;">
                                <i class="fas fa-ellipsis-h" style="cursor:pointer;color:white"></i>
                            </a>


                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#" onclick="setCallingPersonDisplay();">View
                                        Screen</a></li>
                                <li>

                                    <a class="dropdown-item" target=”_blank” id="presenterProfileUrl"
                                        href="{{ route('UserProfile') }}?profileUserEmailID=<?php echo $joiner_email;?>">View
                                        Profile</a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row small-panal">
                <video id="user-remote_small_presenter" autoplay class="small-panal"> </video>
            </div>
        </div>

        <!--End Presenter Frame............................................................... -->

    </div>
    <div class="container-flude">
        <div class="row">
            <div class="col-8">
                <div class="item-main-video">
                    <div class="row" style="background-color:black;height:76vh">
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-dark dots" style="width:60px;height:35px;">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="video__container" id="user-container-local"
                                style="width:100%;height:70vh;margin-top:5px;">
                                <div class="video-player" id="user-local" style="width:100%;height:70vh;"></div>

                            </div>
                        </div>
                        <div class="row" style="position: absolute;
                                     left: 50%;
                                      top: 92%;
                                     -webkit-transform: translate(-15%, -50%);
                                      transform: translate(-15%, -50%);width:50%;" id="callscontolls">
                            <div id="controls">
                                <div class="control-container" id="camera-btn" data-toggle="tooltip"
                                    data-placement="top" title="Share Screen" onclick="shareScreenPeerToPeer();">
                                    <img src="videocallicons/screensharing.png" id="screensharing" />
                                </div>
                                <div class="control-container" id="video-call-btn" data-toggle="tooltip"
                                    data-placement="top" title="Toggle Video" onclick="shareVideoPeerToPeer();">
                                    <img src="videocallicons/camera.png" id="camera" />
                                </div>
                                <div class="control-container" id="mic-btn" data-toggle="tooltip" data-placement="top"
                                    title="Toggle Mic" onclick="toggleAudioPeerToPeer();">
                                    <img src="videocallicons/mic.png" id="mic" />
                                </div>

                                @if($userId == 1)
                                    <div class="control-container" id="videoRecButton" onclick="startRec();"
                                        data-toggle="tooltip" data-placement="top" title="Start/Stop Recording">
                                        <img src="videocallicons/recvideo.png" style="width:36px;height:30px" />
                                    </div>
                                @endif

                                <div class="control-container" id="leave-btn" onclick="closeWindows();"
                                    data-toggle="tooltip" data-placement="top" title="End Call">
                                    <img src="videocallicons/phone.png" id="sharedScreen" />
                                </div>

                            </div>

                        </div>
                    </div>



                </div>
            </div>
            <div class="col-4">
                <div class="item-main-chat" style="background-color:white;">
                    <div class="row" style="margin-top:2px;">
                        <div class="col-6 text-center pt-0 mt-0 pb-0 ">
                            <h2><b>
                                    <lable id="user_count">2</lable> Users
                                </b></h2>
                        </div>

                        <div class="col-5 text-center pt-0 mt-0 pb-0 tooltip-container mt-3"
                            style="border-left:1px solid green;">
                            <select class="form-select pt-0 mt-0 pb-0" disabled style="height: 20px;"
                                id="Selected_Participants">
                                <option selected value="All">All</option>
                                @foreach($listOfMeetingPersons as $person)
                                    @if($session_emailId != $person['calling_email'])
                                        <option value="<?php        echo $person['calling_email'];?>">
                                            {{$person['calling_name']}}
                                        </option>
                                    @endif
                                @endforeach

                            </select>
                            <span class="tooltip">Private Chat Select Participant</span>
                        </div>
                    </div>





                    <div class="row">
                        <div style="width:90%;height:55vh;display:block;background-color:white ;margin-left:20px;"
                            id="chat3Body">
                            <div id="MessageHistory3" style="overflow-y: scroll;
                                overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
                                scrollbar-width: none;">
                                <div class="main-chat-box-body"
                                    style="margin-right:45px;background-color:white ;width:100%;height:55vh;">
                                    <div class="users-conversation" id="userChatTab"
                                        style="scrollbar-width: none;height: 55vh; width:100%;border:2px solid green;">
                                        <div class="single-message-box" id="appendTextBox">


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
                            <div class="col-8">
                                <input type="text" autocomplete="off" class="form-control" id="messageSend" name="sendSMS"
                                    placeholder="Type your message..." />
                            </div>
                            <div class="col-1">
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
                            <div class="col-1">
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

                            <div class="col-1">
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
                    <div class="row" style="background-color:white;margin-left:8%;">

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
        </div>

    </div>


    <!-- Modal -->
    <div class="modal fade" id="recordingModal" tabindex="-1" aria-labelledby="recordingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- Camera Icon + Title -->
                    <h5 class="modal-title" id="recordingModalLabel">
                        <i class="fas fa-video" style="font-size: 1.5rem; margin-right: 10px;"></i><b>Recording
                            Started</b>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success" role="alert">
                        <strong>Success!</strong> Recording has been successfully started.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="recordingModalStop" tabindex="-1" aria-labelledby="recordingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- Camera Icon + Title -->
                    <h5 class="modal-title" id="recordingModalLabel">
                        <i class="fas fa-video" style="font-size: 1.5rem; margin-right: 10px;"></i><b>Recording
                            Started</b>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger" role="alert">
                        Recording has been <strong>Stop!</strong>.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>


    <div class="single-message-box-inner right" id="messageAppendBoxMainPage_Send_Home"
        style="display:none; margin-top: 16px;">
        <div style="margin-left:8px;"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;"
                id="p_iamg_send" /></div>
        <div class="single-message" style="width: calc(100% - 50px); padding-left: 16px;">
            <div id="p_text_send_name">Name</div>
            <div id="p_text_send"></div>
            <div id="t_time_send" style="font-size:12px;text-align:right;"></div>
        </div>
    </div>

    <input type="file" name="txtMessageFilesChatBox1" multiple="multiple" id="txtMessageFilesChatBox1"
        style="display:none;">

    <script>
        const selectElement = document.getElementById('Selected_Participants');
        var sessionEmail = '<?php echo $session_emailId;?>';
        var channelId = '<?php echo $callInformationSession['channelID']; ?>';
        var myProfilePic = "";

        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        // variable declaration......................................................
        var combinedStream = new MediaStream();
        var remoteUserStream;
        var timeoutRecording;
        // var timeoutRecordingRemote;
        var uploadVidoeDateTime = '<?php echo $uploadVidoeDateTime ?>';
        var dateCanvas = '<?php echo $dateForCanvas; ?>';
        var sessionEmail = '<?php echo $session_emailId; ?>';
        var callingPersonEmail =
            '<?php echo isset($userProfileData['email_id']) ? htmlspecialchars($userProfileData['email_id'], ENT_QUOTES) : 'null'; ?>';
        var VideoUploaded = 0;
        var TotalVideos = 0;
        var videoRecStarted = false;
        var recordingThread;
        var endCall = false;
        var onceAssign = false;

        var combinedStreamRemoteUser = new MediaStream();

        //...........................................................................

        var recordingDotThread;
        var callerType;
        const audio = new Audio('sounds/MessageSound.wav');

        // Optionally, you can set the preload attribute to 'auto' to preload the file
        audio.preload = 'auto';

        // Function to play the audio when needed
        function playAudio() {
            audio.play()
                .then(() => {
                    console.log('Audio is playing');
                })
                .catch((error) => {
                    console.error('Error playing audio:', error);
                });
        }
        async function closeWindows() {

            window.close();
            // if (videoRecStarted == true && VideoUploaded < TotalVideos) {
            //     endCall = true;
            //     $('#videoUploadingDialogBox').modal('show');
            //     await sleep(4000);
            //     closeConversation();

            // } else {
            //     $('#confirm').modal('show');
            // }

        }

        function hideVideoUploaingDialog() {
            if (VideoUploaded == TotalVideos) {

                leftConversation();
            } else {
                $('#videoUploadingDialogBox').modal('hide');
            }
        }

        function leftConversation() {
            //  document.getElementById("endCall").play();
            setTimeout(() => {
                window.close();
            }, 300);
        }

        function closeAlert() {
            $('#confirm').modal('hide');

        }

        var isAlreadRec = false;
        let socket;
        var combinedStream;
        async function startRec() {
            videoRecStarted = true;
            if (isAlreadRec == true) {
                clearInterval(recordingDotThread);
                document.getElementById("videoRecButton").style.backgroundColor = '#b360ff';
                isAlreadRec = false;
                var modal = new bootstrap.Modal(document.getElementById('recordingModalStop'));
                modal.show();
                await sleep(3000);
                clearInterval(recordingThread);


            } else {
                var modal = new bootstrap.Modal(document.getElementById('recordingModal'));
                modal.show();
                //screen recording started here.....................................
                record_and_send(localTracks, videoCount, 'caller');

                isAlreadRec = true;
                startRecordingDotBlink();
                saveVideoRecordingEntryToDB();
            }
            //......................................................................
        }

        async function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }

        async function record_and_send(stream, videoCount, recordingType) {


            var combinedStreamForCanva = new MediaStream();
            if (isWebCamOn == false) {
                combinedStreamForCanva.addTrack(localScreenTracks.getMediaStreamTrack());
            } else {

                combinedStreamForCanva.addTrack(localTracks[1].getMediaStreamTrack());
            }

            for (let uid in remoteUsers) {
                if (remoteUsers.hasOwnProperty(uid)) {
                    let remoteUserStream = remoteUsers[uid];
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
                }
            }
            var arrayOfStreams = [combinedStream, combinedStreamRemoteUser];
            const mediaConstraints = {
                video: {
                    width: {
                        max: 640
                    }, // Set the maximum width
                    height: {
                        max: 480
                    }, // Set the maximum height
                    frameRate: {
                        max: 15
                    }, // Set the maximum frame rate
                },
                audio: true, // If you want to include audio
            };
            mediaRecorder = new MultiStreamRecorder(arrayOfStreams, {
                mimeType: 'video/webm\;codecs=h264', // Adjust the codec and container format as needed
                bitsPerSecond: 50000, // Adjust the bitrate as needed
                sampleRate: 44100 // Adjust the sample rate as needed
            });

            var chunks = [];
            mediaRecorder.ondataavailable = function (e) {

                console.log("data write to socket");
                if (event.data.size > 0) {
                    console.log("data write to socket");
                    chunks.push(event.data);
                    sendToVPSServer(new Blob(chunks), videoCount, recordingType);
                    chunks = [];
                    videoCount = videoCount + 1;

                }
            };
            mediaRecorder.start(30000);
            console.log("start");

        }

        // Screen Recording video Upload to server................
        function sendToVPSServer(blob, videoCount, recordingType) {


            var data = new FormData();
            data.append('video', blob); //Correct: sending the Blob itself
            data.append('videoCount', videoCount);
            data.append('TimeStmp', uploadVidoeDateTime);
            data.append('SessionEmail', sessionEmail);
            data.append('calltype', recordingType);
            //var bar = document.getElementById("progress_bar_sub");



            if (recordingType == 'caller') {


                $.ajax({

                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();

                        xhr.upload.addEventListener("progress", function (evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;
                                percentComplete = parseInt(percentComplete * 100);
                                //   bar.style.width = percentComplete + "%";
                                //  bar.innerText = percentComplete + "%";
                                if (percentComplete > 99) {
                                    VideoUploaded = VideoUploaded + 1;
                                    //  document.getElementById("beingUpload").innerHTML = VideoUploaded;
                                }
                                if (VideoUploaded == TotalVideos) {
                                    // document.getElementById("videoUploadStatus").innerHTML="Completed";
                                    //  leftConversation();
                                }

                                console.log('percentage Video UPloading:::No' + "%" +
                                    percentComplete);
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
                    success: function (data) {
                        //   console.log(data);
                    },
                    error: function (e) {
                        console.log("ERROR : ", e);
                    }
                });
            } else {

                $.ajax({

                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function (evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;
                                percentComplete = parseInt(percentComplete * 100);
                                //  bar.style.width = percentComplete + "%";
                                //   bar.innerText = percentComplete + "%";
                                if (percentComplete > 99) {
                                    VideoUploaded = VideoUploaded + 1;
                                    //    document.getElementById("beingUpload").innerHTML = VideoUploaded;
                                }
                                if (VideoUploaded == TotalVideos) {
                                    // document.getElementById("beingUpload").innerHTML="Completed";
                                    // leftConversation();
                                }
                                console.log('percentage Video UPloading:::No' + "%" +
                                    percentComplete);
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
                    success: function (data) {
                        //   console.log(data);
                    },
                    error: function (e) {
                        console.log("ERROR : ", e);
                    }
                });

            }

        }

        function saveVideoRecordingEntryToDB() {
            var data = new FormData();
            data.append('timeStmp', uploadVidoeDateTime); //Correct: sending the Blob itself
            data.append('callerType', 'video');
            data.append('callingPersionEmail', callingPersonEmail);

            $.ajax({

                xhr: function () {
                    var xhr = new window.XMLHttpRequest();

                    xhr.upload.addEventListener("progress", function (evt) {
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
                success: function (data) {
                    //   console.log(data);
                },
                error: function (e) {
                    console.log("ERROR : ", e);
                }
            });


        }

        //clearInterval(recordingDotThread);
        function startRecordingDotBlink() {
            let changeColor = false;
            recordingDotThread = setInterval(() => {
                if (changeColor == false) {
                    document.getElementById("videoRecButton").style.backgroundColor = 'green';
                    changeColor = true;
                } else {
                    document.getElementById("videoRecButton").style.backgroundColor = '#b360ff';
                    changeColor = false;
                }

            }, 1000);
        }
        var isfullScreen = false;

        function toggleFullScreen() {
            if (isfullScreen == false) {
                isfullScreen = true;
                document.getElementById('rightPanel').style.display = 'none';
                var element = document.getElementById("leftPanel");
                element.classList.remove("half");
                element.classList.add("fullScreen");
            } else {
                isfullScreen = false;
                document.getElementById('rightPanel').style.display = 'block';
                var element = document.getElementById("leftPanel");
                element.classList.remove("fullScreen");
                element.classList.add("half");

            }
        }

        function appendChat() {
            playAudio();

            var sendMessageToParticipant = document.getElementById("Selected_Participants").value;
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
            avatarDiv.appendChild(avatarImg);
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
            //lab window cvi NI TEST STAND
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('submitVideoChatPeerToPeer.post') }}",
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


        window.onload = function () {
            checkMessageRecFromUser();
            //  $type='<?php echo $type;?>';
            //  if($type=='caller'){
            //     document.getElementById("presenter_name").textContent = '<?php echo $callInformationSession['calling_person_name']; ?>';
            //  }else{
            //     document.getElementById("presenter_name").textContent = '<?php echo $callInformationSession['caller_name']; ?>';
            //  }
        }

        function checkMessageRecFromUser() {


            setInterval(function () {
                var formData = new FormData();
                formData.append('channelId', channelNamePeerToPeer);

                console.log('checking users messages routine is running.............running')
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'POST',
                    url: "{{ route('checkMessageForVideoCallPeerToPeer.post')}}",
                    data: formData,
                    processData: false, // Prevent jQuery from processing the data
                    contentType: false, // Prevent jQuery from setting contentType

                    success: function (data) {

                        var isDialogOpen = 'false';
                        var array = JSON.parse(data);
                        if (array.IsMessageFound == true) {
                            var dataObj = array.latestMessage;
                            var photoList = array.photoList;
                            var folderPath = array.ImagePath;
                            // console.log('Images Array NAME::'+photoList.length);
                            dataObj.forEach(function (dataObj) {
                                createMessageBoxRight(dataObj.sended_text, dataObj.profile_pic_sender,
                                    photoList, folderPath);
                                playAudio();
                                deleteReadMessage(dataObj.id);
                            });
                        }


                    },
                    error: function (xhr, status, error) {

                    }
                });



            }, 4000);
        }


        function deleteReadMessage(messagId) {
            var formData = new FormData();

            formData.append('messageId', messagId);
            console.log('checking users messages routine is running.............running')
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('deleteReadedChatMessagePeerToPeer.post')}}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting contentType
                success: function (data) {
                },
                error: function (xhr, status, error) {
                }
            });
        }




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
            // Create the <img> element for the avatar
            var avatarImg = document.createElement('img');
            avatarImg.src = `ProfileImages/Images/` + profilePic;
            avatarImg.alt = '';
            avatarImg.id = 'p_iamg_send'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
            // Append the avatar image to the avatar <div>
            avatarDiv.appendChild(avatarImg);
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
            //lab window cvi NI TEST STAND
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('submitVideoChatPeerToPeer.post') }}",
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


        document.getElementById('emojiButtonChatBox1').addEventListener('click', function (event) {
            var emojiPicker = document.getElementById('emojiPickerChatBox1');
            emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
            event.stopPropagation();
        });

        document.querySelectorAll('#emojiPickerChatBox1 span').forEach(function (emoji) {
            emoji.addEventListener('click', function () {
                var input = document.getElementById('messageSend');
                input.value += emoji.textContent;
                document.getElementById('emojiPickerChatBox1').style.display = 'none';
            });
        });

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
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                appendChat();
            }
        });






        function saveVideoRecordingEntryToDB() {

            var data = new FormData();
            data.append('timeStmp', uploadVidoeDateTime); //Correct: sending the Blob itself
            data.append('callerType', 'video');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                type: "POST",
                enctype: 'multipart/form-data',
                url: "{{route('addingVideoRecordingEntryToDB.post')}}",
                data: data,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,

                timeout: 600000,
                success: function (data) {
                    //   console.log(data);
                },
                error: function (e) {
                    console.log("ERROR : ", e);
                }
            });


        }


        function getUserName(userEmail) {
            var data = new FormData();
            data.append('email_id', userEmail);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('GetUserName.post')}}",
                data: data,
                success: function (data) {
                    //  var obj = JSON.parse(data);
                    //  document.getElementById(userEmail).innerHTML = obj.userFullName;

                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });

        }


        function scrollToBottomTab1() {
            setTimeout(
                function () {
                    const element = document.getElementById('userChatTab');
                    element.scrollTop = element.scrollHeight;
                }, 1000);
        }


        setTimeout("showFrame()", 5000);

        function showFrame() {

            window.moveTo(0, 0);
            window.resizeTo(screen.availWidth, screen.availHeight);

        }


        let shareVideoPeerToPeer = async (e) => {


            if (isScreenIsShared == true) {

                document.getElementById("camera-btn").style.background = "#d4b1ee";
                document.getElementById("video-call-btn").style.background = "green";
                isScreenIsShared = false;
                await client.unpublish([localScreenTracks]);
                if (document.getElementById('user-local')) {
                    document.getElementById("user-local").remove();
                }

                let player = `<div class="video-player" id="user-local" style="width:100%;height:70vh;"></div>`;
                document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);


                var combinedStreamLocal = new MediaStream();
                combinedStreamLocal.addTrack(localTracks[1].getMediaStreamTrack());

                combinedStream.getVideoTracks().forEach(track => {
                    combinedStream.removeTrack(track);
                });
                combinedStream.addTrack(localTracks[1].getMediaStreamTrack());
                isWebCamOn = true;
                localTracks[1].play(document.getElementById("user-local"));
                await client.publish([localTracks[1]]);

            } else if (isScreenIsShared == false) {

                if (isWebCamOn == true) {
                    camStatus = false;
                    document.getElementById('user-local_small').srcObject = null;

                    if (document.getElementById('user-local')) {
                        document.getElementById("user-local").remove();
                    }
                    await client.unpublish([localTracks[1]]);
                    isWebCamOn = false;
                    document.getElementById("video-call-btn").style.background = "#d4b1ee";
                } else {

                    camStatus = true;
                    document.getElementById('user-local_small').srcObject = combinedStreamForLocal;
                    isWebCamOn = true;
                    if (document.getElementById('user-local')) {
                        document.getElementById("user-local").remove();
                    }
                    let player = `<div class="video-player" id="user-local" style="width:100%;height:100vh;"></div>`;
                    document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
                    document.getElementById("video-call-btn").style.background = "green";
                    localTracks[1].play(document.getElementById("user-local"));
                    await client.publish([localTracks[1]]);
                }
            }
        }

        let shareScreenPeerToPeer = async (e) => {

            if (isScreenIsShared == true) {
                camStatus = false;
                shareVideoPeerToPeer();
                // document.getElementById("video-call-btn").style.background = "#d4b1ee";
                return;
            }
            if (document.getElementById('user-local')) {
                document.getElementById("user-local").remove();
            }

            isScreenIsShared = true;
            document.getElementById("camera-btn").style.background = "green";
            document.getElementById("video-call-btn").style.background = "#d4b1ee";
            isWebCamOn = false;
            let player = `<div class="video-player" id="user-local" style="width:100%;height:70vh;"></div>`;
            document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
            localScreenTracks = await AgoraRTC.createScreenVideoTrack();
            localScreenTracks.play(document.getElementById("user-local"));

            await client.unpublish([localTracks[1]]);
            await client.publish([localScreenTracks]);

            //   combinedStreamRemoteUser.getAudioTracks().forEach(track => {
            //     combinedStreamRemoteUser.removeTrack(track);
            //   });
            combinedStream.getVideoTracks().forEach(track => {
                combinedStream.removeTrack(track);
            });

            // localScreenTracks.getTracks().forEach(track => {
            //     combinedStreamRemoteUser.addTrack(track);
            // });


            //const video2 = document.getElementById('video2');

            //   const trackAudio = remoteUserStream.audioTrack.getMediaStreamTrack();
            combinedStream.addTrack(localScreenTracks.getMediaStreamTrack());
            //  combinedStreamRemoteUser.addTrack(trackAudio);
            // combinedStreamRemoteScreeSharing.addTrack(localScreenTracks[1].getMediaStreamTrack());
            //  video2.srcObject = combinedStreamRemoteScreeSharing;


        }


        let toggleAudioPeerToPeer = async () => {
            // let audioTrack= localStream.getTracks().find(track => track.kind === 'audio');
            if (audioMuted == false) {
                audioMuted = true;
                await localTracks[0].setMuted(true);
                document.getElementById("mic-btn").style.background = "#d4b1ee";
            } else {
                audioMuted = false;
                await localTracks[0].setMuted(false);
                document.getElementById("mic-btn").style.background = "green";
            }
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