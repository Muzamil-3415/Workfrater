<?php


use Illuminate\Support\Facades\Session;

$isMobile = preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);

//$user_data=Session::get('userInfo');
?>
<html lang="en">

<head>
  <link rel="stylesheet" href="css/videocall.css">
  <style>
    .minmaxCon {
      height: 35px;
      bottom: 1px;
      margin-right: 10px;
      right: 1px;
      position: fixed;
      right: 1px;

    }


    #minmaxCon2 {
      height: 35px;
      bottom: 1px;
      margin-right: 320px;
      right: 1px;
      position: fixed;
      right: 1px;

    }

    #minmaxCon3 {
      height: 35px;
      bottom: 1px;
      margin-right: 630px;
      right: 1px;
      position: fixed;
      right: 1px;

    }

    .modal-backdrop {

      display: none;

    }
  </style>
  <script src='js//AgoraRTC_N-4.11.0.js'></script>
  <script src='js//agora-rtm-sdk-1.5.1.js'></script>
  <link rel="stylesheet" href="css/chatdialogbox.css">


</head>

<body onkeypress="handleEnterKey(event)">


  <audio controls preload="auto" id="playMessageSound" style="display:none;">
    <source src="sounds/MessageSound.wav" type="audio/wav">

  </audio>

  <!-- Modal -->
  <div class="modal chat-modal" id="ChatModel1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    style="scrollbar-width: none;overflow-y: hidden; ">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background-color:  #3b3c3b ;height:60px;">
          <div class="row" style="width:100%;">

            <div class="col-9">
              <div class="row" style="width:100%;">
                <div class="col-10">
                  <a href="javascript:void(0);"
                    style="margin-left:0px;padding-top:0;padding-bottom:0;color: white  ;text-decoration: none;"
                    id="sender1ImageProfileUrl">
                    <div class="status-circle" id="sender1Status" name="sender1Status"
                      style="position: absolute; top: 0; right:110px; width: 15px; height: 15px; border-radius: 50%; background-color: red; border: 2px solid white;z-index:500;">
                    </div>

                    <div class="container" style="position: relative; width:100%;">
                      <img src="" id="chatBox1Image1"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:10px;">
                      <img src="" id="chatBox1Image2"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:20px;">
                      <img src="" id="chatBox1Image3"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:30px;">
                      <img src="" id="chatBox1Image4"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:40px;">
                    </div>


                    <!-- <img src="" id="sender1Imge" width="50" height="50"
                      style="display:none;border-radius: 50%;visibility:hidden;margin-top:3px; border: 4px solid white;"> -->




                    <label id="sender1Name"
                      style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:none;cursor: pointer;font-weight: bold;position: absolute;left:100px;top:13px;"></label>
                  </a>
                </div>
                <div class="col-1" style="font-size: 2rem;color:rgb(132, 74, 179)   ;cursor:pointer">
                  <a class="text-success no-decoration fw-bold" href="javascript:void(0);" id="videoCallChat1">
                    <i class="fa fa-video-camera" aria-hidden="true" title="Video Call" style="color:white;"></i>
                  </a>
                </div>
              </div>

            </div>


            <div class="col-1" style="cursor: pointer">
              <svg data-bs-toggle="modal" data-bs-target="#settingModal"
                style="color:white; width:22px;height:22px;cursor: pointer;" xmlns="http://www.w3.org/2000/svg"
                width="16" height="16" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
                <path
                  d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" onclick="setMinimize();" style="color:white;cursor: pointer;"
                width="19" height="19" fill="currentColor" class="bi bi-dash-square" viewBox="0 0 16 16">
                <path
                  d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z" />
                <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" data-bs-dismiss="modal" style="color:white;cursor: pointer;"
                width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16"
                onclick="closeChatBox1();">
                <path
                  d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
                <path
                  d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
              </svg>
            </div>
          </div>
        </div>

        <div class="modal-body" id="chat1Body" style="background-color:white;">
          <div id="MessageHistory1">
            <div class="main-chat-box-body" style="background-color:white;">
              <div class="users-conversation" id="userChatTab" style="scrollbar-width: none;height: 360px;">
                <div class="single-message-box" id="appendTextBox1"
                  style="font-size:13px; font-family:Times New Roman, Times, serif">
                </div>
              </div>
            </div>
          </div>
          <div class="parent" id="imageAppendIdChatBox1"
            style="position:sticky;z-index:1001;display: flex;    transform: translate(250px, 0px);">
          </div>
        </div>

        <div class="modal-footer" id="chat1Footer" style="display:none;background-color: #f7f7f9 ">
          <div class="row align-items-start d-flex align-items-center" style="width:100%">
            <div class="col-8">
              <input type="text" autocomplete="off" class="form-control" id="messageSend1" name="sendSMS" autocomplete="off"
                placeholder="Type your message..." autofocus onclick="setMinimizeOthers1();" />
            </div>
            <!-- //uploading images here............................................................ -->
            <div class="col-1">
              <a href="javascript:void(0);" class="emojies-btn" onclick="openFileDialogPopupChatBox1();">
                <svg xmlns="http://www.w3.org/2000/svg" width="23.014" height="26.301" viewBox="0 0 23.014 26.301">
                  <path id="Icon_metro-attachment" data-name="Icon metro-attachment"
                    d="M19.815,10.328,18.146,8.661,9.8,17a3.539,3.539,0,0,0,5.005,5L24.82,12a5.9,5.9,0,1,0-8.342-8.341L5.967,14.166l-.023.022A8.226,8.226,0,0,0,17.58,25.82L17.6,25.8h0l7.175-7.174-1.669-1.667-7.175,7.173-.022.022a5.867,5.867,0,0,1-8.3-8.3l.023-.022v0L18.147,5.324a3.539,3.539,0,1,1,5.006,5L13.141,20.338a1.18,1.18,0,0,1-1.669-1.667l8.343-8.342Z"
                    transform="translate(-3.535 -1.928)" fill="#363636" opacity="0.5" />
                </svg>
              </a>
            </div>
            <!-- ............................................................................... -->
            <!-- //emojie button ..................................................................... -->
            <div class="col-1">
              <a href="javascript:void(0);" class="attatchments-btn" id="emojiButtonChatBox1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24.751" height="24.751" viewBox="0 0 24.751 24.751">
                  <g id="Icon_feather-smile" data-name="Icon feather-smile" transform="translate(1.225 1.225)"
                    opacity="0.5">
                    <path id="Path_480" data-name="Path 480"
                      d="M25.3,14.151A11.151,11.151,0,1,1,14.151,3,11.151,11.151,0,0,1,25.3,14.151Z"
                      transform="translate(-3 -3)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_481" data-name="Path 481"
                      d="M12,21a6.021,6.021,0,0,0,4.46,2.23A6.021,6.021,0,0,0,20.921,21"
                      transform="translate(-5.31 -7.619)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_482" data-name="Path 482" d="M13.5,13.5h.011" transform="translate(-5.694 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_483" data-name="Path 483" d="M22.5,13.5h.011" transform="translate(-8.004 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                  </g>
                </svg>
              </a>
            </div>
            <!-- ............................................................................................... -->

            <div class="col-1">
              <a href="javascript:void(0);" class="send-msg-btn" id="chat1autoclick" onclick="appendChat1();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                      transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                      d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                      transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>

          </div>
          <!-- //emojie images................................................................ -->
          <div class="row">
            <div class="emoji-picker" id="emojiPickerChatBox1"
              style="width:220px;height:90px;overflow-y: scroll;display:none;">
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
          <!-- ........................................................................................... -->
        </div>

      </div>
    </div>

  </div>



  <!-- Modal -->
  <div class="modal chat-modal" id="ChatModel2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    style="scrollbar-width: none;overflow-y: hidden;   margin-left:-390px;">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background-color:  #3b3c3b ;height:60px;">
          <div class="row" style="width:100%;">

            <div class="col-9  me-auto">
              <div class="row" style="width:100%;">
                <div class="col-10">
                  <a href="javascript:void(0);"
                    style="margin-left:0px;padding-top:0;padding-bottom:0;color: white  ;text-decoration: none;"
                    id="sender2ImageProfileUrl">
                    <div class="status-circle" id="sender2Status" name="sender2Status"
                      style="position: absolute; top: 0; right:110px; width: 15px; height: 15px; border-radius: 50%; background-color: red; border: 2px solid white;z-index:500;">
                    </div>

                    <!-- <img src="" id="sender2Imge" width="50" height="50"
                      style="border-radius: 50%;visibility:hidden;margin-top:3px; border: 4px solid white;"> -->

                    <div class="container" style="position: relative; width:100%;">
                      <img src="" id="chatBox2Image1"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:10px;">
                      <img src="" id="chatBox2Image2"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:20px;">
                      <img src="" id="chatBox2Image3"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:30px;">
                      <img src="" id="chatBox2Image4"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:40px;">
                    </div>



                    <label id="sender2Name"
                      style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:none;cursor: pointer;font-weight: bold;position: absolute;left:100px;top:13px;"></label>
                  </a>
                </div>
                <div class="col-1" style="font-size: 2rem;color:   #2dfce0   ;cursor:pointer">
                  <a class="text-success no-decoration fw-bold" href="javascript:void(0);" id="videoCallChat2">
                    <i class="fa fa-video-camera" aria-hidden="true" title="Video Call" style="color:white;"></i>
                  </a>
                </div>
              </div>

            </div>


            <div class="col-1" style="cursor: pointer">
              <svg data-bs-toggle="modal" data-bs-target="#settingModa2"
                style="color:white; width:22px;height:22px;cursor: pointer;" xmlns="http://www.w3.org/2000/svg" width="16"
                height="16" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
                <path
                  d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" onclick="setMinimize2();" style="color:white;cursor: pointer;"
                width="19" height="19" fill="currentColor" class="bi bi-dash-square" viewBox="0 0 16 16">
                <path
                  d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z" />
                <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" data-bs-dismiss="modal" style="color:white;cursor: pointer;"
                width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16"
                onclick="closeChatBox2();">
                <path
                  d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
                <path
                  d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
              </svg>
            </div>

          </div>

        </div>


        <div class="modal-body" style="width:100%;height:383px;display:none;background-color:white;" id="chat2Body">
          <div id="MessageHistory2" style="overflow-y: scroll;height: 350px;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;height: 350px;
            scrollbar-width: none;">
            <div class="main-chat-box-body" style="background-color:white;">
              <div class="users-conversation" id="userChatTab2" style="scrollbar-width: none;height: 360px;">
                <div class="single-message-box" id="appendTextBox2"
                  style="font-size:13px; font-family:Times New Roman, Times, serif">

                </div>
              </div>
            </div>

          </div>
          <div class="parent" id="imageAppendIdChatBox2"
            style="position:sticky;z-index:1001;display: flex;   transform: translate(250px, -50px);">
          </div>
        </div>
        <div class="modal-footer" id="chat2Footer" style="display:none;background-color:#f7f7f9">
          <div class="row align-items-start d-flex align-items-center" style="width:100%">
            <div class="col-8">
              <input type="text" autocomplete="off" class="form-control" autocomplete="off" id="messageSend2" name="sendSMS"
                autocomplete="off" placeholder="Type your message..." onclick="setMinimizeOthers2();" />
            </div>
            <!-- //uploading images here............................................................ -->
            <div class="col-1">
              <a href="javascript:void(0);" class="emojies-btn" onclick="openFileDialogPopupChatBox2();">
                <svg xmlns="http://www.w3.org/2000/svg" width="23.014" height="26.301" viewBox="0 0 23.014 26.301">
                  <path id="Icon_metro-attachment" data-name="Icon metro-attachment"
                    d="M19.815,10.328,18.146,8.661,9.8,17a3.539,3.539,0,0,0,5.005,5L24.82,12a5.9,5.9,0,1,0-8.342-8.341L5.967,14.166l-.023.022A8.226,8.226,0,0,0,17.58,25.82L17.6,25.8h0l7.175-7.174-1.669-1.667-7.175,7.173-.022.022a5.867,5.867,0,0,1-8.3-8.3l.023-.022v0L18.147,5.324a3.539,3.539,0,1,1,5.006,5L13.141,20.338a1.18,1.18,0,0,1-1.669-1.667l8.343-8.342Z"
                    transform="translate(-3.535 -1.928)" fill="#363636" opacity="0.5" />
                </svg>
              </a>
            </div>
            <!-- ............................................................................... -->
            <!-- //emojie button ..................................................................... -->
            <div class="col-1">
              <a href="javascript:void(0);" class="attatchments-btn" id="emojiButtonChatBox2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24.751" height="24.751" viewBox="0 0 24.751 24.751">
                  <g id="Icon_feather-smile" data-name="Icon feather-smile" transform="translate(1.225 1.225)"
                    opacity="0.5">
                    <path id="Path_480" data-name="Path 480"
                      d="M25.3,14.151A11.151,11.151,0,1,1,14.151,3,11.151,11.151,0,0,1,25.3,14.151Z"
                      transform="translate(-3 -3)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_481" data-name="Path 481"
                      d="M12,21a6.021,6.021,0,0,0,4.46,2.23A6.021,6.021,0,0,0,20.921,21"
                      transform="translate(-5.31 -7.619)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_482" data-name="Path 482" d="M13.5,13.5h.011" transform="translate(-5.694 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_483" data-name="Path 483" d="M22.5,13.5h.011" transform="translate(-8.004 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                  </g>
                </svg>
              </a>
            </div>
            <!-- ............................................................................................... -->

            <div class="col-1">
              <a href="javascript:void(0);" class="send-msg-btn" id="chat2autoclick" onclick="appendChat2();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                      transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                      d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                      transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>
          </div>
          <!-- //emojie images................................................................ -->
          <div class="row">
            <div class="emoji-picker" id="emojiPickerChatBox2"
              style="width:220px;height:90px;overflow-y: scroll;display:none;">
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
          <!-- ........................................................................................... -->

        </div>
      </div>
    </div>

  </div>

  <!-- Modal -->
  <div class="modal chat-modal" id="ChatModel3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    style="scrollbar-width: none;overflow-y: hidden;margin-left:-780px;">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background-color:  #3b3c3b ;height:60px;">
          <div class="row" style="width:100%;">


            <div class="col-9  me-auto">
              <div class="row" style="width:100%;">
                <div class="col-10">
                  <a href="javascript:void(0);"
                    style="margin-left:0px;padding-top:0;padding-bottom:0;color: white  ;text-decoration: none;"
                    id="sender3ImageProfileUrl">
                    <div class="status-circle" id="sender3Status" name="sender3Status"
                      style="position: absolute; top: 0; right:110px; width: 15px; height: 15px; border-radius: 50%; background-color: red; border: 2px solid white;z-index:500;">
                    </div>
                    <!-- <img src="" id="sender3Imge" width="50" height="50"
                      style="border-radius: 50%;visibility:hidden;margin-top:3px; border: 4px solid white;">
                   -->
                    <div class="container" style="position: relative; width:100%;">
                      <img src="" id="chatBox3Image1"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:10px;">
                      <img src="" id="chatBox3Image2"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:20px;">
                      <img src="" id="chatBox3Image3"
                        style="display:none;width:50px;height:45px;border-radius: 50%;position: absolute; left:30px;">
                      <img src="" id="chatBox3Image4"
                        style="display:none;width:50px;height:50px;border-radius: 50%;position: absolute; left:40px;">
                    </div>
                    <label id="sender3Name"
                      style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:none;cursor: pointer;font-weight: bold;position: absolute;left:100px;top:13px;"></label>
                  </a>
                </div>
                <div class="col-1" style="font-size: 2rem;color:   #2dfce0   ;cursor:pointer">
                  <a class="text-success no-decoration fw-bold" href="javascript:void(0);" id="videoCallChat3">
                    <i class="fa fa-video-camera" aria-hidden="true" title="Video Call" style="color:white;"></i>
                  </a>
                </div>
              </div>

            </div>
            <div class="col-1" style="cursor: pointer">
              <svg data-bs-toggle="modal" data-bs-target="#settingModa3"
                style="color:white; width:22px;height:22px;cursor: pointer;" xmlns="http://www.w3.org/2000/svg" width="16"
                height="16" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
                <path
                  d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" onclick="setMinimize3();" style="color:white;cursor: pointer;"
                width="19" height="19" fill="currentColor" class="bi bi-dash-square" viewBox="0 0 16 16">
                <path
                  d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z" />
                <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z" />
              </svg>
            </div>
            <div class="col-1">
              <svg xmlns="http://www.w3.org/2000/svg" data-bs-dismiss="modal" style="color:white;cursor: pointer;"
                width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16"
                onclick="closeChatBox3();">
                <path
                  d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
                <path
                  d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
              </svg>
            </div>

          </div>

        </div>


        <div class="modal-body" style="width:100%;height:383px;display:none;background-color:white;" id="chat3Body">
          <div id="MessageHistory3" style="overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
            scrollbar-width: none;height: 350px;">
            <div class="main-chat-box-body" style="background-color:white;">
              <div class="users-conversation" id="userChatTab3" style="scrollbar-width: none;height: 360px;">
                <div class="single-message-box" id="appendTextBox3"
                  style="font-size:13px; font-family:Times New Roman, Times, serif">


                </div>
              </div>
            </div>
          </div>
          <div class="parent" id="imageAppendIdChatBox3"
            style="position:sticky;z-index:1001;display: flex;   transform: translate(250px, -50px);">
          </div>
        </div>
        <div class="modal-footer" id="chat3Footer" style="display:none;background-color:#f7f7f9">
          <div class="row align-items-start d-flex align-items-center" style="width:100%">
            <div class="col-8">
              <input type="text" autocomplete="off" class="form-control" id="messageSend3" name="sendSMS" autocomplete="off"
                placeholder="Type your message..." onclick="setMinimizeOthers3();" />
            </div>
            <!-- //uploading images here............................................................ -->
            <div class="col-1">
              <a href="javascript:void(0);" class="emojies-btn" onclick="openFileDialogPopupChatBox3();">
                <svg xmlns="http://www.w3.org/2000/svg" width="23.014" height="26.301" viewBox="0 0 23.014 26.301">
                  <path id="Icon_metro-attachment" data-name="Icon metro-attachment"
                    d="M19.815,10.328,18.146,8.661,9.8,17a3.539,3.539,0,0,0,5.005,5L24.82,12a5.9,5.9,0,1,0-8.342-8.341L5.967,14.166l-.023.022A8.226,8.226,0,0,0,17.58,25.82L17.6,25.8h0l7.175-7.174-1.669-1.667-7.175,7.173-.022.022a5.867,5.867,0,0,1-8.3-8.3l.023-.022v0L18.147,5.324a3.539,3.539,0,1,1,5.006,5L13.141,20.338a1.18,1.18,0,0,1-1.669-1.667l8.343-8.342Z"
                    transform="translate(-3.535 -1.928)" fill="#363636" opacity="0.5" />
                </svg>
              </a>
            </div>
            <!-- ............................................................................... -->
            <!-- //emojie button ..................................................................... -->
            <div class="col-1">
              <a href="javascript:void(0);" class="attatchments-btn" id="emojiButtonChatBox3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24.751" height="24.751" viewBox="0 0 24.751 24.751">
                  <g id="Icon_feather-smile" data-name="Icon feather-smile" transform="translate(1.225 1.225)"
                    opacity="0.5">
                    <path id="Path_480" data-name="Path 480"
                      d="M25.3,14.151A11.151,11.151,0,1,1,14.151,3,11.151,11.151,0,0,1,25.3,14.151Z"
                      transform="translate(-3 -3)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_481" data-name="Path 481"
                      d="M12,21a6.021,6.021,0,0,0,4.46,2.23A6.021,6.021,0,0,0,20.921,21"
                      transform="translate(-5.31 -7.619)" fill="none" stroke="#000" stroke-linecap="round"
                      stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_482" data-name="Path 482" d="M13.5,13.5h.011" transform="translate(-5.694 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                    <path id="Path_483" data-name="Path 483" d="M22.5,13.5h.011" transform="translate(-8.004 -5.694)"
                      fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                  </g>
                </svg>
              </a>
            </div>
            <!-- ............................................................................................... -->

            <div class="col-1">
              <a href="javascript:void(0);" class="send-msg-btn" id="chat3autoclick" onclick="appendChat3();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                      transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                      d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                      transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>
          </div>
          <!-- //emojie images................................................................ -->
          <div class="row">
            <div class="emoji-picker" id="emojiPickerChatBox3"
              style="width:220px;height:90px;overflow-y: scroll;display:none;">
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
          <!-- ........................................................................................... -->

        </div>
      </div>
    </div>

  </div>













  <div class="single-message-box-inner left" id="messageAppendBoxMainPage_Send"
    style="display:none;margin-top:10px;margin-right:20px;">
    <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamge" /></div>

    <div class="single-message">
      <div id="p_text"></div>
      <div id="t_time" style="font-size:12px;text-align:right;"></div>
    </div>


  </div>



  <div class="single-message-box-inner right" id="messageAppendBoxMainPage_Send_Home"
    style="display:none; margin-top: 16px;">
    <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamg_send" /></div>
    <div class="single-message" style="width: calc(100% - 50px); padding-left: 16px;">
      <div id="p_text_send"></div>
      <div id="t_time_send" style="font-size:12px;text-align:right;"></div>
    </div>
  </div>




  <div class="chat-separator1 justify-content-center" id="date_seperator"
    style="display:none;height:50px;width:100%;margin-top:10px;border-radius:20%;">

    <div style="margin-top:auto;margin-bottom:auto;"> <b><span id="date_seperated_date"
          style="text-align:center;"></span></b></div><br>

  </div>

  <!-- minimize dialog box..........................-->
  <div class="minmaxCon" style="display:none;" id="minmaxCon">
    <div class="row"
      style="width:300px;height:40px;background-color:#3b3c3b;border-top-right-radius: 25px;border-top-left-radius: 25px;">
      <div class="col-2 "><img src="" id="imgChat1" width="30px" height="30px"
          style=" border-radius: 25px;border: 3px solid white;"></div>



      <div class="col-5 " style="text-align:left;color:white;margin-top:5px;"><b id="nameChat1"></b></div>
      <div class="col-5 " style="text-align:right">

        <svg xmlns="http://www.w3.org/2000/svg" onclick="maximizeSize();"
          style="color:white;margin-top:0px;cursor: pointer;" width="16" height="16" fill="currentColor"
          class="bi bi-fullscreen" viewBox="0 0 16 16">
          <path
            d="M1.5 1a.5.5 0 0 0-.5.5v4a.5.5 0 0 1-1 0v-4A1.5 1.5 0 0 1 1.5 0h4a.5.5 0 0 1 0 1h-4zM10 .5a.5.5 0 0 1 .5-.5h4A1.5 1.5 0 0 1 16 1.5v4a.5.5 0 0 1-1 0v-4a.5.5 0 0 0-.5-.5h-4a.5.5 0 0 1-.5-.5zM.5 10a.5.5 0 0 1 .5.5v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 0 14.5v-4a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v4a1.5 1.5 0 0 1-1.5 1.5h-4a.5.5 0 0 1 0-1h4a.5.5 0 0 0 .5-.5v-4a.5.5 0 0 1 .5-.5z" />
        </svg>

        <svg xmlns="http://www.w3.org/2000/svg" onclick="closeChatBox1();" style="color:white;cursor: pointer;"
          width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16">
          <path
            d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
          <path
            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
        </svg>

      </div>
    </div>
  </div>
  <!-- minimize dialog box End here..........................-->

  <!-- minimize dialog box..........................-->
  <div class="minmaxCon" style="display:none;" id="minmaxCon2">
    <div class="row"
      style="width:300px;height:40px;background-color:#3b3c3b;border-top-right-radius: 25px;border-top-left-radius: 25px;">

      <div class="col-2 "><img src="" id="imgChat2" width="30px" height="30px"
          style=" border-radius: 25px;border: 3px solid white;"></div>
      <div class="col-5 " style="text-align:left;color:white;margin-top:5px;"><b id="nameChat2"></b></div>
      <div class="col-5 " style="text-align:right">

        <svg xmlns="http://www.w3.org/2000/svg" onclick="maximizeSize2();"
          style="color:white;margin-top:0px;cursor: pointer;" width="16" height="16" fill="currentColor"
          class="bi bi-fullscreen" viewBox="0 0 16 16">
          <path
            d="M1.5 1a.5.5 0 0 0-.5.5v4a.5.5 0 0 1-1 0v-4A1.5 1.5 0 0 1 1.5 0h4a.5.5 0 0 1 0 1h-4zM10 .5a.5.5 0 0 1 .5-.5h4A1.5 1.5 0 0 1 16 1.5v4a.5.5 0 0 1-1 0v-4a.5.5 0 0 0-.5-.5h-4a.5.5 0 0 1-.5-.5zM.5 10a.5.5 0 0 1 .5.5v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 0 14.5v-4a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v4a1.5 1.5 0 0 1-1.5 1.5h-4a.5.5 0 0 1 0-1h4a.5.5 0 0 0 .5-.5v-4a.5.5 0 0 1 .5-.5z" />
        </svg>

        <svg xmlns="http://www.w3.org/2000/svg" onclick="closeChatBox2();" style="color:white;cursor: pointer;"
          width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16">
          <path
            d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
          <path
            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
        </svg>

      </div>
    </div>
  </div>
  <!-- minimize dialog box End here..........................-->

  <!-- minimize dialog box..........................-->
  <div class="minmaxCon" style="display:none;" id="minmaxCon3">
    <div class="row"
      style="width:300px;height:40px;background-color:#3b3c3b;border-top-right-radius: 25px;border-top-left-radius: 25px;">
      <div class="col-2 "><img src="" id="imgChat3" width="30px" height="30px"
          style=" border-radius: 25px;border: 3px solid white;"></div>
      <div class="col-5 " style="text-align:left;color:white;margin-top:5px;"><b id="nameChat3"></b></div>
      <div class="col-5 " style="text-align:right">

        <svg xmlns="http://www.w3.org/2000/svg" onclick="maximizeSize3();"
          style="color:white;margin-top:0px;cursor: pointer;" width="16" height="16" fill="currentColor"
          class="bi bi-fullscreen" viewBox="0 0 16 16">
          <path
            d="M1.5 1a.5.5 0 0 0-.5.5v4a.5.5 0 0 1-1 0v-4A1.5 1.5 0 0 1 1.5 0h4a.5.5 0 0 1 0 1h-4zM10 .5a.5.5 0 0 1 .5-.5h4A1.5 1.5 0 0 1 16 1.5v4a.5.5 0 0 1-1 0v-4a.5.5 0 0 0-.5-.5h-4a.5.5 0 0 1-.5-.5zM.5 10a.5.5 0 0 1 .5.5v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 0 14.5v-4a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v4a1.5 1.5 0 0 1-1.5 1.5h-4a.5.5 0 0 1 0-1h4a.5.5 0 0 0 .5-.5v-4a.5.5 0 0 1 .5-.5z" />
        </svg>

        <svg xmlns="http://www.w3.org/2000/svg" onclick="closeChatBox3();" style="color:white;cursor: pointer;"
          width="20" height="20" fill="currentColor" class="bi bi-file-excel" viewBox="0 0 16 16">
          <path
            d="M5.18 4.616a.5.5 0 0 1 .704.064L8 7.219l2.116-2.54a.5.5 0 1 1 .768.641L8.651 8l2.233 2.68a.5.5 0 0 1-.768.64L8 8.781l-2.116 2.54a.5.5 0 0 1-.768-.641L7.349 8 5.116 5.32a.5.5 0 0 1 .064-.704z" />
          <path
            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z" />
        </svg>

      </div>
    </div>
  </div>



  <!-- setting Page Modal 1..........................-->

  <div class="modal fade" id="settingModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myModalLabel">Group Users</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal-body">

        </div>
      </div>
    </div>
  </div>

  <!-- setting Page Modal 2..........................-->

  <div class="modal fade" id="settingModa2" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myModalLabel">Group Users</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body2" id="modal-body2">

        </div>
      </div>
    </div>
  </div>
  <!-- setting Page Modal 2..........................-->

  <div class="modal fade" id="settingModa3" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myModalLabel">Group Users</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body3" id="modal-body3">

        </div>
      </div>
    </div>
  </div>
  <!-- minimize dialog box End here..........................-->

  <input type="file" name="txtMessageFilesChatBox1" multiple="multiple" id="txtMessageFilesChatBox1"
    style="display:none;">
  <input type="file" name="txtMessageFilesChatBox2" multiple="multiple" id="txtMessageFilesChatBox2"
    style="display:none;">
  <input type="file" name="txtMessageFilesChatBox3" multiple="multiple" id="txtMessageFilesChatBox3"
    style="display:none;">

</body>

<script>
  var chatDialogBox = "false";
  var chatOnInbox = "false";
  var chatModelCount = 1;
  var chat1 = "";
  var chat2 = "";
  var chat3 = "";
  var senderEmail1 = "";
  var senderEmail2 = "";
  var senderEmail3 = "";
  var chatGroupId1 = "";
  var chatGroupId2 = "";
  var chatGroupId3 = "";
  var chat1IsActive = false;
  var chat2IsActive = false;
  var chat3IsActive = false;
  //function set minimize and maximize and close option .................................
  function setMinimize() {
    $('#ChatModel1').modal('hide');
    document.getElementById('minmaxCon').style.display = 'block';

  }
  function closeMinimizeDialog() {

    document.getElementById('minmaxCon').style.display = 'none';
    chat1IsActive = false;
    //closeChatBox1();

  }
  function closeChatBox1() {



    // Retrieve the ChatBox1 data from sessionStorage
    let chatBox1Data = sessionStorage.getItem('ChatBox1');
    let chatBox1Array = JSON.parse(chatBox1Data);
    let emailAdd = chatBox1Array[0];
    const index = chatDialogArray.indexOf(emailAdd);
    if (index !== -1) {
      chatDialogArray.splice(index, 1);
    }

    sessionStorage.removeItem('ChatBox1');
    document.getElementById('minmaxCon').style.display = 'none';
    chat1IsActive = false;
  }
  function closeChatBox2() {
    let chatBox2Data = sessionStorage.getItem('ChatBox2');
    let chatBox2Array = JSON.parse(chatBox2Data);
    let emailAdd = chatBox2Array[0];
    const index = chatDialogArray.indexOf(emailAdd);
    if (index !== -1) {
      chatDialogArray.splice(index, 1);
    }
    sessionStorage.removeItem('ChatBox2');
    document.getElementById('minmaxCon2').style.display = 'none';
    chat2IsActive = false;
  }
  function closeChatBox3() {

    let chatBox3Data = sessionStorage.getItem('ChatBox3');
    let chatBox3Array = JSON.parse(chatBox3Data);
    let emailAdd = chatBox3Array[0];
    const index = chatDialogArray.indexOf(emailAdd);
    if (index !== -1) {
      chatDialogArray.splice(index, 1);
    }
    sessionStorage.removeItem('ChatBox3');
    document.getElementById('minmaxCon3').style.display = 'none';
    chat3IsActive = false;
  }
  function maximizeSize() {

    $('#ChatModel1').modal('show');
    document.getElementById('minmaxCon').style.display = 'none';
  }
  //........................................................................................
  function setMinimize2() {
    $('#ChatModel2').modal('hide');
    document.getElementById('minmaxCon2').style.display = 'block';

  }
  function closeMinimizeDialog2() {
    document.getElementById('minmaxCon2').style.display = 'none';
    chat2IsActive = false;
    //   closeChatBox2();
  }
  function maximizeSize2() {

    $('#ChatModel2').modal('show');
    document.getElementById('minmaxCon2').style.display = 'none';
  }
  //...................................................................
  function setMinimize3() {
    $('#ChatModel3').modal('hide');
    document.getElementById('minmaxCon3').style.display = 'block';

  }
  function closeMinimizeDialog3() {
    document.getElementById('minmaxCon3').style.display = 'none';
    chat3IsActive = false;
    //closeChatBox3();
  }
  function maximizeSize3() {

    $('#ChatModel3').modal('show');
    document.getElementById('minmaxCon3').style.display = 'none';
  }

  //.......................................................................................................


  //Minimize other chat tabs.................................................................................

  function setMinimizeOthers1() {

    if (chat2IsActive == true) {
      setMinimize2();
    }
    if (chat3IsActive == true) {
      setMinimize3();
    }

  }


  function setMinimizeOthers2() {
    if (chat1IsActive == true) {
      setMinimize();
    }
    if (chat3IsActive == true) {
      setMinimize3();
    }

  }

  function setMinimizeOthers3() {
    if (chat1IsActive == true) {
      setMinimize();
    }
    if (chat2IsActive == true) {
      setMinimize2();
    }

  }

  //...............................................................................................


  const chatDialogArray = [];
  var dialogBoxStart = 0;


  var chatBoxCounter = 0;

  function popupChat(emailAdd, profileImage, fullName) {


    if (chatDialogArray.includes(emailAdd) == true && chatDialogArray.length != 3) {
      let index = chatDialogArray.indexOf(emailAdd);
      if (index == 0) {
        chat1IsActive = false;
        closeMinimizeDialog();
       // popupChatDialogBox(emailAdd, profileImage, fullName);
        var myArray = [emailAdd, profileImage, fullName];
        var arrayAsString = JSON.stringify(myArray);
        sessionStorage.setItem('ChatBox1', arrayAsString);

        userChatTab



      } else if (index == 1) {
        chat2IsActive = false;
        closeMinimizeDialog2();
        popupChatDialogBox(emailAdd, profileImage, fullName);
        var myArray = [emailAdd, profileImage, fullName];
        var arrayAsString = JSON.stringify(myArray);
        sessionStorage.setItem('ChatBox2', arrayAsString);

      } else if (index == 2) {
        chat3IsActive = false;
        closeMinimizeDialog3();
        popupChatDialogBox(emailAdd, profileImage, fullName);
        var myArray = [emailAdd, profileImage, fullName];
        var arrayAsString = JSON.stringify(myArray);
        sessionStorage.setItem('ChatBox3', arrayAsString);
      }
      return;
    }

    if (chatDialogArray.length != 3) {
      chatDialogArray.push(emailAdd);
      popupChatDialogBox(emailAdd, profileImage, fullName);
    } else if (chatDialogArray.length == 3) {

      //when someone click at new chat dialog box.......................
      if (chatDialogArray.includes(emailAdd) == false) {
        if (dialogBoxStart == 0) {
          chatDialogArray[0] = emailAdd;
          dialogBoxStart = dialogBoxStart + 1;
          chat1IsActive = false;
          closeMinimizeDialog();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox1', arrayAsString);


        } else if (dialogBoxStart == 1) {
          chatDialogArray[1] = emailAdd;
          dialogBoxStart = dialogBoxStart + 1;
          chat2IsActive = false;
          closeMinimizeDialog2();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox2', arrayAsString);
        } else if (dialogBoxStart == 2) {
          chatDialogArray[2] = emailAdd;
          dialogBoxStart = 0;
          chat3IsActive = false;
          closeMinimizeDialog3();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox3', arrayAsString);
        }
      } else {
        let index = chatDialogArray.indexOf(emailAdd);
        if (index == 0) {
          chat1IsActive = false;
          closeMinimizeDialog();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox1', arrayAsString);

        } else if (index == 1) {
          chat2IsActive = false;
          closeMinimizeDialog2();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox2', arrayAsString);

        } else if (index == 2) {
          chat3IsActive = false;
          closeMinimizeDialog3();
          popupChatDialogBox(emailAdd, profileImage, fullName);
          var myArray = [emailAdd, profileImage, fullName];
          var arrayAsString = JSON.stringify(myArray);
          sessionStorage.setItem('ChatBox3', arrayAsString);
        }

      }
      //...................................................

    }


  }

  // Screen Recording video Upload to server................

  function popupChatDialogBox(emailAdd, profileImage, fullName) {

    if (chat1IsActive == false) {
      chat1IsActive = true;
      fetch1 = true;
      document.getElementById("imgChat1").src = "ProfileImages/Images/" + profileImage;
      //document.getElementById("sender1Imge").src = "ProfileImages/Images/" + profileImage;
      document.getElementById("nameChat1").innerHTML = fullName;
      //document.getElementById("sender1Imge").style.visibility = 'visible';
      // document.getElementById("sender1Name").innerHTML = capitalizeFirstLetter(fullName);
      document.getElementById("chat1Body").style.display = 'block';
      document.getElementById("chat1Footer").style.display = 'block';
      document.getElementsByName("sender1Status")[0].style.backgroundColor = 'red';
      document.getElementsByName("sender1Status")[0].id = "sender1Status";
      var element = document.getElementById("sender1Status");
      if (element) {
        // If the element exists, update its id
        element.id = "islive:" + emailAdd;
      }


      var link = document.getElementById('sender1ImageProfileUrl');
      link.href = "{{ route('UserProfile') }}?profileUserEmailID=" + emailAdd; // Replace with the actual link you want to use
      link.setAttribute('target', '_blank'); // Open in new tab
      // $('#ChatModel1').modal('show');
      $('#ChatModel1').modal({ backdrop: 'static', keyboard: false }).modal('show');
      setVideoCallOptionForChat1Dialg(emailAdd, profileImage, fullName);
      try {
        var e = document.getElementById("appendTextBox1");
        var child = e.lastElementChild;
        while (child) {
          e.removeChild(child);
          child = e.lastElementChild;
        }
      }
      catch (err) {

      }

      FetchChat1Dialog(emailAdd, 'appendTextBox1', "peer", 'chatbox1');

      //chat1 = profileImage;
      senderEmail1 = emailAdd;

      var myArray = [emailAdd, profileImage, fullName];
      var arrayAsString = JSON.stringify(myArray);
      sessionStorage.setItem('ChatBox1', arrayAsString);

    } else if (chat2IsActive == false) {
      //  $('#ChatModel2').modal('show');
      $('#ChatModel2').modal({ backdrop: 'static', keyboard: false }).modal('show');
      setVideoCallOptionForChat2Dialg(emailAdd, profileImage, fullName);
      chat2IsActive = true;
      fetch2 = true;

      document.getElementById("imgChat2").src = "ProfileImages/Images/" + profileImage;
      //document.getElementById("sender2Imge").src = "ProfileImages/Images/" + profileImage;
      document.getElementById("nameChat2").innerHTML = fullName;
      // document.getElementById("sender2Imge").style.visibility = 'visible';
      document.getElementById("sender2Name").innerHTML = capitalizeFirstLetter(fullName);
      document.getElementById("chat2Body").style.display = 'block';
      document.getElementById("chat2Footer").style.display = 'block';
      document.getElementsByName("sender2Status")[0].style.backgroundColor = 'red';
      document.getElementsByName("sender2Status")[0].id = "sender2Status";
      var element = document.getElementById("sender2Status");
      if (element) {
        // If the element exists, update its id
        element.id = "islive:" + emailAdd;
      }
      var link = document.getElementById('sender2ImageProfileUrl');
      link.href = "{{ route('UserProfile') }}?profileUserEmailID=" + emailAdd; // Replace with the actual link you want to use
      link.setAttribute('target', '_blank'); // Open in new tab
      try {
        var e = document.getElementById("appendTextBox2");
        var child = e.lastElementChild;
        while (child) {
          e.removeChild(child);
          child = e.lastElementChild;
        }
      }
      catch (err) {

      }
      FetchChat1Dialog(emailAdd, 'appendTextBox2', "peer", 'chatbox2');
      //chat2 = profileImage;
      senderEmail2 = emailAdd;
      var myArray = [emailAdd, profileImage, fullName];
      var arrayAsString = JSON.stringify(myArray);
      sessionStorage.setItem('ChatBox2', arrayAsString);
    } else if (chat3IsActive == false) {
      //  $('#ChatModel3').modal('show');
      $('#ChatModel3').modal({ backdrop: 'static', keyboard: false }).modal('show');
      setVideoCallOptionForChat3Dialg(emailAdd, profileImage, fullName);
      chat3IsActive = true;
      fetch3 = true;
      document.getElementById("imgChat3").src = "ProfileImages/Images/" + profileImage;
      // document.getElementById("sender3Imge").src = "ProfileImages/Images/" + profileImage;
      document.getElementById("nameChat3").innerHTML = fullName;
      //document.getElementById("sender3Imge").style.visibility = 'visible';
      document.getElementById("sender3Name").innerHTML = capitalizeFirstLetter(fullName);
      document.getElementById("chat3Body").style.display = 'block';
      document.getElementById("chat3Footer").style.display = 'block';
      document.getElementsByName("sender3Status")[0].style.backgroundColor = 'red';
      document.getElementsByName("sender3Status")[0].id = "sender3Status";
      var element = document.getElementById("sender3Status");
      if (element) {
        // If the element exists, update its id
        element.id = "islive:" + emailAdd;
      }
      var link = document.getElementById('sender3ImageProfileUrl');
      link.href = "{{ route('UserProfile') }}?profileUserEmailID=" + emailAdd; // Replace with the actual link you want to use
      link.setAttribute('target', '_blank'); // Open in new tab
      try {
        var e = document.getElementById("appendTextBox3");
        var child = e.lastElementChild;
        while (child) {
          e.removeChild(child);
          child = e.lastElementChild;
        }
      }
      catch (err) {

      }
      FetchChat1Dialog(emailAdd, 'appendTextBox3', "peer", 'chatbox3');
      // chat3 = profileImage;
      senderEmail3 = emailAdd;
      var myArray = [emailAdd, profileImage, fullName];
      var arrayAsString = JSON.stringify(myArray);
      sessionStorage.setItem('ChatBox3', arrayAsString);
    }
  }


  function setVideoCallOptionForChat1Dialg(emailAdd, profileImage, fullName) {
    document.getElementById('videoCallChat1').addEventListener('click', function () {
      OpenPeerToPeerVideoChatRoom('<?php    echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name'];?>', '<?php    echo $userProfileData['profile_picture'];?>', fullName, profileImage, emailAdd);
    });
  }

  function setVideoCallOptionForChat2Dialg(emailAdd, profileImage, fullName) {
    document.getElementById('videoCallChat2').addEventListener('click', function () {
      OpenPeerToPeerVideoChatRoom('<?php    echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name'];?>', '<?php    echo $userProfileData['profile_picture'];?>', fullName, profileImage, emailAdd);
    });
  }

  function setVideoCallOptionForChat3Dialg(emailAdd, profileImage, fullName) {
    document.getElementById('videoCallChat3').addEventListener('click', function () {
      OpenPeerToPeerVideoChatRoom('<?php    echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name'];?>', '<?php    echo $userProfileData['profile_picture'];?>', fullName, profileImage, emailAdd);
    });
  }
  const month = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sep", "Oct", "Nov", "Dec"];

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  function myFunction() {
    var popup = document.getElementById("myPopup");
    popup.classList.toggle("show");
  }

  function startTimer() {
    setInterval(function () {

      $.ajax({
        type: 'POST',
        url: "{{ route('set_status_live.post')}}",
        data: { 'urlLink': 'not set' },
        success: function (data) {



        }, error: function (xhr, status, error) {

        }
      });



    }, 10000);
  }
  var chat1OldChat = false;
  var chat2OldChat = false;
  var chat3OldChat = false;
  var fetch1 = false;
  var fetch2 = false;
  var fetch3 = false;

  function checkMessageCount() {
    setInterval(function () {
      $.ajax({
        type: 'POST',
        url: "{{ route('checkRecMessageCount.post')}}",
        data: { 'urlLink': '' },
        success: function (data) {
          var isDialogOpen = 'false';
          var obj = JSON.parse(data);

          if (obj.newMessage == 'true') {

            if (chatDialogBox == "false" && chatOnInbox == "false") {
              if (chat1 == "") {
                $('#ChatModel1').modal({ backdrop: 'none', keyboard: false }, 'show');
                chat1IsActive = true;
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox1', arrayAsString);
                var messageDate = "";
                var foundNewDate = false;
                document.getElementById("imgChat1").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                document.getElementById("nameChat1").innerHTML = obj.senderName;
                // document.getElementById("sender1Imge").style.visibility = 'visible';
                //document.getElementById("sender1Imge").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                //  document.getElementById("sender1Name").innerHTML = capitalizeFirstLetter(obj.senderName);
                document.getElementById("chat1Body").style.display = 'block';
                document.getElementById("chat1Footer").style.display = 'block';
                //showing old chat for user 1.....................................................
                if (chat1OldChat == false) {
                  FetchChat1Dialog(obj.sender_email_id, 'appendTextBox1', obj.chatGroupId, 'chatbox1');
                  chat1OldChat = true;
                }//end showing old chat........................................................................
                chat1 = obj.chatGroupId;
                senderEmail1 = obj.sender_email_id;

              } else if (chat1 != obj.chatGroupId && chat2 == "") {

                $('#ChatModel2').modal({ backdrop: 'none', keyboard: false }, 'show');
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox2', arrayAsString);
                chat2IsActive = true;
                console.log('populated chat 2 messageeeeeeee................................................');
                document.getElementById("imgChat2").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                document.getElementById("nameChat2").innerHTML = obj.senderName;
                //document.getElementById("sender2Imge").style.visibility = 'visible';
                //  document.getElementById("sender2Imge").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                document.getElementById("sender2Name").innerHTML = capitalizeFirstLetter(obj.senderName);
                document.getElementById("chat2Body").style.display = 'block';
                document.getElementById("chat2Footer").style.display = 'block';
                //showing old chat for user 2.....................................................
                if (chat2OldChat == false) {
                  FetchChat1Dialog(obj.sender_email_id, 'appendTextBox2', obj.chatGroupId, 'chatbox2');
                  chat2OldChat = true;
                }//end showing old chat........................................................................
                chat2 = obj.chatGroupId;
                senderEmail2 = obj.sender_email_id;
              } else if (chat1 != obj.chatGroupId && chat2 != obj.chatGroupId) {
                $('#ChatModel3').modal({ backdrop: 'none', keyboard: false }, 'show');
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox3', arrayAsString);
                chat3IsActive = true;
                document.getElementById("imgChat3").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                document.getElementById("nameChat3").innerHTML = obj.senderName;
                //document.getElementById("sender3Imge").style.visibility = 'visible';
                //document.getElementById("sender3Imge").src = "ProfileImages/Images/" + obj.sendEmailProfile;
                document.getElementById("sender3Name").innerHTML = capitalizeFirstLetter(obj.senderName);
                document.getElementById("chat3Body").style.display = 'block';
                document.getElementById("chat3Footer").style.display = 'block';
                //showing old chat for user 2.....................................................
                if (chat3OldChat == false) {
                  FetchChat1Dialog(obj.sender_email_id, 'appendTextBox3', obj.chatGroupId, 'chatbox3');
                  chat3OldChat = true;
                }//end showing old chat........................................................................
                chat3 = obj.chatGroupId;
                senderEmail3 = obj.sender_email_id;
              } else if (chat1 != obj.chatGroupId && chat2 != obj.chatGroupId && chat3 != obj.chatGroupId) {
                if (chatBoxCounter == 0) {
                  closeMinimizeDialog();

                  chat1IsActive = false;
                  chatBoxCounter = chatBoxCounter + 1
                  popupChat(obj.sender_email_id, obj.sendEmailProfile, obj.senderName);
                } else if (chatBoxCounter == 1) {
                  closeMinimizeDialog2();
                  chat2IsActive = false;
                  chatBoxCounter = chatBoxCounter + 1
                  popupChat(obj.sender_email_id, obj.sendEmailProfile, obj.senderName);

                } else if (chatBoxCounter == 2) {
                  closeMinimizeDialog3();
                  chat3IsActive = false;
                  chatBoxCounter = 0;
                  popupChat(obj.sender_email_id, obj.sendEmailProfile, obj.senderName);
                }

              }//else part finish here
              var today = new Date();
              var h = today.getHours();
              var m = today.getMinutes();
              var timeStmp = document.createElement('div');
              timeStmp.setAttribute("style", "margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
              var newNode = document.createElement('div');
              newNode.setAttribute("style", "background-color:#a7a2a1; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:0px;");
              var imgsrc = document.createElement('img');
              imgsrc.src = "ProfileImages/Images/" + obj.sendEmailProfile;
              imgsrc.setAttribute("style", "width:25px;height:25px;border-radius: 50%;margin-left:4px;margin-top:3px;margin-bottom:0px;float:left;");
              timeStmp.innerHTML = "Time: " + h + ":" + m;
              newNode.innerHTML = "<b style='color:white;margin-left:2px;'>" + obj.senderName + '</b>' + '<br>' + '<label>' + obj.textMesage + '</label>';
              newNode.style.width = '70%';
              var theDiv = "";
              message_aPP = "";
              document.getElementById('p_iamge').src = "ProfileImages/Images/" + obj.sendEmailProfile;
              document.getElementById('p_text').innerText = obj.textMesage;
              document.getElementById('t_time').innerHTML = '<?php echo date('h:i A');?>';
              var messageBox = document.getElementById('messageAppendBoxMainPage_Send');
              messageBox.style.display = 'flex';
              const cloneMessageBox = messageBox.cloneNode(true);
              messageBox.style.display = 'none';
              if (chat1 == obj.chatGroupId) {
                $('#ChatModel1').modal('show');
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox1', arrayAsString);
                closeMinimizeDialog();
                chat1IsActive = true;
                theDiv = document.getElementById("MessageHistory1");
                message_aPP = document.getElementById("appendTextBox1");
                document.getElementById("chat1Body").style.display = 'block';
                document.getElementById("chat1Footer").style.display = 'block';

                scrollToBottomTab1();
                if (fetch1 == true) {
                  message_aPP.appendChild(cloneMessageBox);
                }
                var photoList = obj.photoList;
                var folderPath = obj.ImagePath;
                if (photoList.length > 0) {

                  appendSingleImage(null, photoList, "otherSide", folderPath, obj.sendEmailProfile, "chatBox1");
                }

                fetch1 = true;
                scrollToBottomTab1();

              } else if (chat2 == obj.chatGroupId) {
                $('#ChatModel2').modal('show');
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox2', arrayAsString);
                closeMinimizeDialog2();
                chat2IsActive = true;
                theDiv = document.getElementById("MessageHistory2");
                message_aPP = document.getElementById("appendTextBox2");

                document.getElementById("chat2Body").style.display = 'block';
                document.getElementById("chat2Footer").style.display = 'block';
                scrollToBottomTab2();
                if (fetch2 == true) {
                  message_aPP.appendChild(cloneMessageBox);
                }
                var photoList = obj.photoList;
                var folderPath = obj.ImagePath;
                if (photoList.length > 0) {
                  appendSingleImage(null, photoList, "otherSide", folderPath, obj.sendEmailProfile, "chatBox2");
                }
                fetch2 = true;
                scrollToBottomTab2();
              } else if (chat3 == obj.chatGroupId) {
                $('#ChatModel3').modal('show');
                var myArray = [obj.sender_email_id, obj.sendEmailProfile, obj.senderName];
                var arrayAsString = JSON.stringify(myArray);
                sessionStorage.setItem('ChatBox3', arrayAsString);
                closeMinimizeDialog3();
                chat3IsActive = true;
                theDiv = document.getElementById("MessageHistory3");
                message_aPP = document.getElementById("appendTextBox3");

                document.getElementById("chat3Body").style.display = 'block';
                document.getElementById("chat3Footer").style.display = 'block';


                scrollToBottomTab3();
                if (fetch3 == true) {
                  message_aPP.appendChild(cloneMessageBox);
                }
                var photoList = obj.photoList;
                var folderPath = obj.ImagePath;
                if (photoList.length > 0) {
                  appendSingleImage(null, photoList, "otherSide", folderPath, obj.sendEmailProfile, "chatBox3");
                }
                fetch3 = true;
                scrollToBottomTab3();
              }

              //  scrollToBottomAuto();

            } else if (chatDialogBox == "true" && chatOnInbox == "false") {
              //   showLiveChatDialogBox();
            }
            if (chatOnInbox == "true") {
              var counttMessage = document.getElementById(obj.sender_email_id + "MessageCount").innerHTML;
              var intV = parseInt(counttMessage);
              intV = intV + 1;
              document.getElementById(obj.sender_email_id + "MessageCount").innerHTML = intV;
              document.getElementById(obj.sender_email_id + "LiveStatus").src = "logos/live.png";
            }
            document.getElementById('playMessageSound').play();

          }
          //  if (document.getElementById("showMessageCount")) {
          //    document.getElementById("showMessageCount").innerHTML = obj.msgCount;
          //   }

        }, error: function (xhr, status, error) {

        }
      });

    }, 4000);
  }



  function FetchChat1Dialog(senderEmailAddress, chatTab, chatGroupId, chatBox) {


    if (!emailArray.includes(senderEmailAddress)) {
      emailArray.push(senderEmailAddress);
    }
    if (chatBox == 'chatbox1') {

      chatGroupId1 = chatGroupId;

      document.getElementById("chatBox1Image1").style.display = "none";
      document.getElementById("chatBox1Image2").style.display = "none";
      document.getElementById("chatBox1Image3").style.display = "none";
      document.getElementById("chatBox1Image4").style.display = "none";
    } else if (chatBox == 'chatbox2') {
      chatGroupId2 = chatGroupId;

      document.getElementById("chatBox2Image1").style.display = "none";
      document.getElementById("chatBox2Image2").style.display = "none";
      document.getElementById("chatBox2Image3").style.display = "none";
      document.getElementById("chatBox2Image4").style.display = "none";
    } else if (chatBox == 'chatbox3') {
      chatGroupId3 = chatGroupId;

      document.getElementById("chatBox3Image1").style.display = "none";
      document.getElementById("chatBox3Image2").style.display = "none";
      document.getElementById("chatBox3Image3").style.display = "none";
      document.getElementById("chatBox3Image4").style.display = "none";
    }
    var message_aPP = document.getElementById(chatTab);

    var messageDate = "";
    var foundNewDate = false;
    $.ajax({
      type: 'POST',
      url: "{{ route('getOldChatForDialogOne.post')}}",
      data: { 'sender_email': senderEmailAddress, 'chatGroupId': chatGroupId },
      success: function (data) {
        var obj = JSON.parse(data);

        if (chatBox == 'chatbox1') {
          const modalBody = document.getElementById('modal-body');
          modalBody.innerHTML = '';
          var memberGroup = obj.chat_members;
          var imgcount = 0;
          var groupPersonsName = "";
          if (memberGroup.length > 1) {


            document.getElementsByName("sender1Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender1Status")[0].id = "sender1Status";
            document.getElementById("sender1Status").style.backgroundColor = '#0acd22';

            memberGroup.forEach(function (memberObj) {

              groupPersonsName = groupPersonsName + " , " + memberObj.sender_name;
              if (imgcount == 0) {
                document.getElementById("chatBox1Image1").style.display = "block";
                document.getElementById("chatBox1Image1").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 1) {
                document.getElementById("chatBox1Image2").style.display = "block";
                document.getElementById("chatBox1Image2").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 2) {
                document.getElementById("chatBox1Image3").style.display = "block";
                document.getElementById("chatBox1Image3").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 3) {
                document.getElementById("chatBox1Image4").style.display = "block";
                document.getElementById("chatBox1Image4").src = "ProfileImages/Images/" + memberObj.profile_img;

              }
              document.getElementById("sender1Name").innerHTML = "Group";

              imgcount++;
              // Clear any existing content
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody.appendChild(row);
              }

            });
            groupPersonsName = groupPersonsName.replace(",", "");
            document.getElementById("sender1Name").title = groupPersonsName;

          } else {

            memberGroup.forEach(function (memberObj) {
              document.getElementById("chatBox1Image1").style.display = "block";
              document.getElementById("chatBox1Image1").src = "ProfileImages/Images/" + memberObj.profile_img;
              document.getElementById("sender1Name").innerHTML = memberObj.sender_name;
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody.appendChild(row);
              }
            });

            document.getElementsByName("sender1Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender1Status")[0].id = "sender1Status";
            var element = document.getElementById("sender1Status");
            if (element) {
              // If the element exists, update its id
              element.id = "islive:" + senderEmailAddress;
            }
          }
        } else if (chatBox == 'chatbox2') {
          const modalBody2 = document.getElementById('modal-body2');
          modalBody2.innerHTML = '';

          var memberGroup = obj.chat_members;
          var imgcount = 0;
          if (memberGroup.length > 1) {
            document.getElementsByName("sender2Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender2Status")[0].id = "sender2Status";
            document.getElementById("sender2Status").style.backgroundColor = '#0acd22';
            if (element) {
              // If the element exists, update its id
              element.id = "islive:" + chatGroupId;
            }
            var groupPersonsName = "";
            memberGroup.forEach(function (memberObj) {
              groupPersonsName = groupPersonsName + " , " + memberObj.sender_name;
              if (imgcount == 0) {
                document.getElementById("chatBox2Image1").style.display = "block";
                document.getElementById("chatBox2Image1").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 1) {
                document.getElementById("chatBox2Image2").style.display = "block";
                document.getElementById("chatBox2Image2").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 2) {
                document.getElementById("chatBox2Image3").style.display = "block";
                document.getElementById("chatBox2Image3").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 3) {
                document.getElementById("chatBox2Image4").style.display = "block";
                document.getElementById("chatBox2Image4").src = "ProfileImages/Images/" + memberObj.profile_img;

              }
              document.getElementById("sender2Name").innerHTML = "Group";
              imgcount++;
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody2.appendChild(row);
              }
            });
            groupPersonsName = groupPersonsName.replace(",", "");
            document.getElementById("sender2Name").title = groupPersonsName;
          } else {

            memberGroup.forEach(function (memberObj) {
              document.getElementById("chatBox2Image1").style.display = "block";
              document.getElementById("chatBox2Image1").src = "ProfileImages/Images/" + memberObj.profile_img;
              document.getElementById("sender2Name").innerHTML = memberObj.sender_name;
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody2.appendChild(row);
              }



            });
            document.getElementsByName("sender2Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender2Status")[0].id = "sender2Status";
            var element = document.getElementById("sender2Status");
            if (element) {
              // If the element exists, update its id
              element.id = "islive:" + senderEmailAddress;
            }

          }
        } else if (chatBox == 'chatbox3') {
          const modalBody3 = document.getElementById('modal-body3');
          modalBody3.innerHTML = '';
          var memberGroup = obj.chat_members;
          var imgcount = 0;
          if (memberGroup.length > 1) {
            document.getElementsByName("sender3Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender3Status")[0].id = "sender1Status";
            document.getElementById("sender3Status").style.backgroundColor = '#0acd22';
            if (element) {
              // If the element exists, update its id
              element.id = "islive:" + chatGroupId;
            }
            var groupPersonsName = "";
            memberGroup.forEach(function (memberObj) {
              groupPersonsName = groupPersonsName + " , " + memberObj.sender_name;
              if (imgcount == 0) {
                document.getElementById("chatBox3Image1").style.display = "block";
                document.getElementById("chatBox3Image1").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 1) {
                document.getElementById("chatBox3Image2").style.display = "block";
                document.getElementById("chatBox3Image2").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 2) {
                document.getElementById("chatBox3Image3").style.display = "block";
                document.getElementById("chatBox3Image3").src = "ProfileImages/Images/" + memberObj.profile_img;

              } else if (imgcount == 3) {
                document.getElementById("chatBox3Image4").style.display = "block";
                document.getElementById("chatBox3Image4").src = "ProfileImages/Images/" + memberObj.profile_img;

              }
              document.getElementById("sender3Name").innerHTML = "Group";
              imgcount++;
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody3.appendChild(row);
              }
            });
            groupPersonsName = groupPersonsName.replace(",", "");
            document.getElementById("sender3Name").title = groupPersonsName;
          } else {

            memberGroup.forEach(function (memberObj) {
              document.getElementById("chatBox3Image1").style.display = "block";
              document.getElementById("chatBox3Image1").src = "ProfileImages/Images/" + memberObj.profile_img;
              document.getElementById("sender3Name").innerHTML = memberObj.sender_name;
              if (memberObj.participant_email_add != '<?php echo Session::get('emailId')?>') {

                // Loop through records and create rows
                const row = document.createElement('div');
                row.classList.add('row', 'mb-3');

                // Create first column (Image)
                const col1 = document.createElement('div');
                col1.classList.add('col-md-2');
                const img = document.createElement('img');
                img.src = "ProfileImages/Images/" + memberObj.profile_img;
                img.style.width = "50px";
                img.style.height = "50px";
                img.style.borderRadius = "50%";  // This makes the image circular
                img.style.objectFit = "cover";
                img.classList.add('img-fluid');
                col1.appendChild(img);

                // Create second column (Name)
                const col2 = document.createElement('div');
                col2.classList.add('col-md-4');
                const name = document.createElement('h5');
                name.textContent = memberObj.sender_name;
                col2.appendChild(name);

                // Create third column (Button)
                const col3 = document.createElement('div');
                col3.classList.add('col-md-4');
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-success');
                button.textContent = "View Profile";
                let anchor = document.createElement('a');
                anchor.href = `{{ route('UserProfile') }}?profileUserEmailID=${memberObj.participant_email_add}`; // Set your desired URL here
                anchor.target = '_blank';
                // Wrap the button with the anchor
                anchor.appendChild(button);
                col3.appendChild(anchor);
                // Append columns to row
                row.appendChild(col1);
                row.appendChild(col2);
                row.appendChild(col3);

                // Append row to modal body
                modalBody3.appendChild(row);
              }
            });
            document.getElementsByName("sender3Status")[0].style.backgroundColor = 'red';
            document.getElementsByName("sender3Status")[0].id = "sender3Status";
            var element = document.getElementById("sender3Status");
            if (element) {
              // If the element exists, update its id
              element.id = "islive:" + senderEmailAddress;
            }
          }
        }


        var dataObj = obj.old_chat;
        dataObj.forEach(function (dataObj) {
          var onlyT = new Date(dataObj.created_at);
          const hoursAndMinutes = onlyT.getHours() + ':' + onlyT.getMinutes();
          var created_at = new Date(dataObj.created_at);
          var monthInt = created_at.getMonth();
          var day = created_at.getDate();
          var year = created_at.getFullYear();
          let mont = month[monthInt];
          let datee = day + "-" + mont + "-" + year;
          var onlyDate = datee;
          if (onlyDate != messageDate) {
            messageDate = onlyDate;
            foundNewDate = true;
          }
          if (foundNewDate == true) {
            messageDate = onlyDate;
            foundNewDate = true;
            document.getElementById('date_seperated_date').innerHTML = "   " + onlyDate + "  ";
            var date_seperated = document.getElementById('date_seperator');
            date_seperated.style.display = 'flex';
            const cloneDateSep = date_seperated.cloneNode(true);
            message_aPP.appendChild(cloneDateSep);
            date_seperated.style.display = 'none';
            foundNewDate = false;
          }


          var sender_email = dataObj.sender_email;
          if (sender_email == senderEmailAddress) {

            var messageBox = document.createElement('div');
            messageBox.classList.add('single-message-box-inner', 'left');
            messageBox.id = 'messageAppendBoxMainPage_Send_Home';
            messageBox.style.display = 'flex';
            messageBox.style.marginTop = '16px';
            // Create the <div> for avatar
            var avatarDiv = document.createElement('div');
            avatarDiv.classList.add('avatar');

            // Set embedded CSS for the avatar div and image
            var style = document.createElement('style');
            style.innerHTML = `
          .avatar {
                width: 50px; /* Adjust width to your preference */
                height: 50px; /* Adjust height to your preference */
                overflow: hidden;
                border-radius: 50%;
               display: inline-block;
               border: 2px solid #ccc; /* Optional: Border around the avatar */
            }
             .avatar img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover; /* Ensures the image covers the container without distortion */
                }
           `;
            document.head.appendChild(style);

            // Create the <img> element for the avatar
            var avatarImg = document.createElement('img');
            avatarImg.src = "ProfileImages/Images/" + dataObj.profile_img; // You can set the src attribute here
            avatarImg.alt = 'Profile Image';
            avatarImg.id = 'p_img_send'; // Corrected the typo

            // Create the link element to wrap around the avatar image
            var link = document.createElement('a');
            link.href = "{{ route('UserProfile') }}?profileUserEmailID=" + senderEmailAddress; // Replace with the actual link
            link.setAttribute('target', '_blank'); // Open in new tab
            link.appendChild(avatarImg);

            // Append the link to the avatar div
            avatarDiv.appendChild(link);

            // Optionally, append avatarDiv to a parent element
            document.body.appendChild(avatarDiv);

            // Create the <div> for message content
            var messageDiv = document.createElement('div');
            messageDiv.classList.add('single-message');
            messageDiv.style.width = 'calc(100% - 50px)';
            messageDiv.style.paddingLeft = '16px';

            // Create the <div> for message text
            var textDiv = document.createElement('div');
            textDiv.id = 'p_text_send';
            textDiv.innerText = dataObj.sended_text;

            // Create the <div> for message time
            var timeDiv = document.createElement('div');
            timeDiv.id = 't_time_send';
            timeDiv.innerHTML = hoursAndMinutes;
            timeDiv.style.fontSize = '10px';
            timeDiv.style.textAlign = 'right';
            messageDiv.appendChild(textDiv);
            messageDiv.appendChild(timeDiv);
            messageBox.appendChild(avatarDiv);
            messageBox.appendChild(messageDiv);
            message_aPP.appendChild(messageBox);
            var filesList = dataObj.photoList;
            var folderPath = dataObj.folderPath;


            if (filesList.length > 0) {
              if (chatTab == 'appendTextBox1') {

                appendOldChatImages(null, filesList, "otherSide", folderPath, dataObj.profile_img, "chatBox1", "Yes");
              } else if (chatTab == 'appendTextBox2') {
                appendOldChatImages(null, filesList, "otherSide", folderPath, dataObj.profile_img, "chatBox2", "Yes");

              } else if (chatTab == 'appendTextBox3') {
                appendOldChatImages(null, filesList, "otherSide", folderPath, dataObj.profile_img, "chatBox3", "Yes");
              }
            }

          } else {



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
            avatarImg.src = "ProfileImages/Images/" + dataObj.profile_img;// You can set the src attribute here
            avatarImg.alt = '';
            avatarImg.id = 'p_iamg_sends'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
            // Append the avatar image to the avatar <div>
            //  avatarDiv.appendChild(avatarImg);
            messageBox.style.marginLeft = '80px';
            // Create the <div> for message content
            var messageDiv = document.createElement('div');
            messageDiv.classList.add('single-message');
            messageDiv.style.width = 'calc(100% - 50px)';
            messageDiv.style.paddingLeft = '16px';

            // Create the <div> for message text
            var textDiv = document.createElement('div');
            textDiv.id = 'p_text_send';
            textDiv.innerText = dataObj.sended_text;

            // Create the <div> for message time
            var timeDiv = document.createElement('div');
            timeDiv.id = 't_time_send';
            timeDiv.innerHTML = hoursAndMinutes;
            timeDiv.style.fontSize = '10px';
            timeDiv.style.textAlign = 'right';

            // Append the message text and time <div>s to the message <div>
            messageDiv.appendChild(textDiv);
            messageDiv.appendChild(timeDiv);

            // Append the avatar <div> and message <div> to the main message box <div>
            messageBox.appendChild(avatarDiv);
            messageBox.appendChild(messageDiv);
            message_aPP.appendChild(messageBox);
            //  messageBox.style.display = 'none';

            var filesList = dataObj.photoList;
            var folderPath = dataObj.folderPath;

            if (filesList.length > 0) {
              if (chatTab == 'appendTextBox1') {
                appendOldChatImages(null, filesList, "own", folderPath, dataObj.profile_img, "chatBox1");
              } else if (chatTab == 'appendTextBox2') {
                appendOldChatImages(null, filesList, "own", folderPath, dataObj.profile_img, "chatBox2");

              } else if (chatTab == 'appendTextBox3') {
                appendOldChatImages(null, filesList, "own", folderPath, dataObj.profile_img, "chatBox3");

              }
            }

          }

        });
      }, error: function (xhr, status, error) {

      }
    });


    setTimeout(function () {
      scrollToBottomTab1();
      scrollToBottomTab2();
      scrollToBottomTab3();
      document.getElementById("messageSend1").focus();
    }, 2000);
  }












  function deleteReadChatMail(senderEmail, textMessag) {
    var sendDeleteCommand = setInterval(function () {
      $.ajax({
        type: 'POST',
        url: "{{route('deleteReadedChat.post')}}",
        data: { 'sender_email': senderEmail, 'textMessage': textMessag },
        success: function (data) {

          clearInterval(sendDeleteCommand);

        }, error: function (xhr, status, error) {

        }
      });

    }, 4000);
  }

  window.onload = function () {
    if (sessionStorage.getItem('ChatBox1') !== null) {

      var storedArrayAsString = sessionStorage.getItem('ChatBox1');
      var storedArray = JSON.parse(storedArrayAsString);
      popupChat(storedArray[0], storedArray[1], storedArray[2]);
      setMinimize();
    }
    if (sessionStorage.getItem('ChatBox2') !== null) {
      var storedArrayAsString = sessionStorage.getItem('ChatBox2');
      var storedArray = JSON.parse(storedArrayAsString);
      popupChat(storedArray[0], storedArray[1], storedArray[2]);
      setMinimize2();
    }
    if (sessionStorage.getItem('ChatBox3') !== null) {
      var storedArrayAsString = sessionStorage.getItem('ChatBox3');
      var storedArray = JSON.parse(storedArrayAsString);
      popupChat(storedArray[0], storedArray[1], storedArray[2]);
      setMinimize3();
    }
    var isMobile ={{$isMobile}};
    if (isMobile == 0) {
      startTimer();
    //  checkMessageCount();
      checkVideoCallLink();

    } else {
      checkVideoCallLink();
    }

    $('#exampleModal').modal('show');

  };


  function appendChat1() {

    var text = document.getElementById("messageSend1").value;
    if (text.length == 0) {
      return;
    }

    var files = document.getElementById('txtMessageFilesChatBox1').files;
    document.getElementById("messageSend1").value = "";
    message_aPP = document.getElementById("appendTextBox1");
    var messageBox = document.createElement('div');
    messageBox.classList.add('single-message-box-inner', 'right');
    messageBox.id = 'messageAppendBoxMainPage_Send_Home';
    messageBox.style.display = 'flex';
    messageBox.style.marginTop = '16px';
    messageBox.style.marginLeft = '80px';
    // Create the <div> for avatar
    var avatarDiv = document.createElement('div');
    avatarDiv.classList.add('avatar');
    // Create the <img> element for the avatar
    var avatarImg = document.createElement('img');
    avatarImg.src = "ProfileImages\\Images\\<?php echo $userProfileData['profile_picture'];?>";// You can set the src attribute here
    avatarImg.alt = '';
    avatarImg.style.visibility = 'hidden';
    // avatarImg.style.width = '50px';
    // avatarImg.style.height = '50px';
    // avatarImg.style.borderRadius = '50%';
    avatarImg.id = 'p_iamg_send'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
    // Append the avatar image to the avatar <div>
    //avatarDiv.appendChild(avatarImg);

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
    timeDiv.style.textAlign = 'right';

    // Append the message text and time <div>s to the message <div>
    messageDiv.appendChild(textDiv);
    messageDiv.appendChild(timeDiv);

    // Append the avatar <div> and message <div> to the main message box <div>
    messageBox.appendChild(avatarDiv);
    messageBox.appendChild(messageDiv);

    message_aPP.appendChild(messageBox);

    var formData = new FormData();
    // Add chatText and visitor_email to formData
    formData.append('chatText', text);
    formData.append('visiter_email', senderEmail1);
    if (chatGroupId1 != 'peer') {
      formData.append('chat_group_id', chatGroupId1);
    }

    // Add files to formData
    for (var i = 0; i < files.length; i++) {
      formData.append('files[]', files[i]);
    }

   // sendMessageSender(text,senderEmail1);

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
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


  function appendChat2() {
    var text = document.getElementById("messageSend2").value;
    if (text.length == 0) {
      return;
    }
    document.getElementById("messageSend2").value = "";

    message_aPP = document.getElementById("appendTextBox2");
    var files = document.getElementById('txtMessageFilesChatBox2').files;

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
    avatarImg.src = "ProfileImages\\Images\\<?php echo $userProfileData['profile_picture'];?>";// You can set the src attribute here
    avatarImg.alt = '';
    avatarImg.style.width = '50px';
    avatarImg.style.height = '50px';
    avatarImg.style.borderRadius = '50%';
    avatarImg.id = 'p_iamg_send'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
    // Append the avatar image to the avatar <div>
    //avatarDiv.appendChild(avatarImg);
    messageBox.style.marginLeft = '80px';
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
    timeDiv.style.textAlign = 'right';

    // Append the message text and time <div>s to the message <div>
    messageDiv.appendChild(textDiv);
    messageDiv.appendChild(timeDiv);

    // Append the avatar <div> and message <div> to the main message box <div>
    messageBox.appendChild(avatarDiv);
    messageBox.appendChild(messageDiv);

    message_aPP.appendChild(messageBox);

    var formData = new FormData();
    // Add chatText and visitor_email to formData
    formData.append('chatText', text);
    formData.append('visiter_email', senderEmail2);
    if (chatGroupId2 != 'peer') {
      formData.append('chat_group_id', chatGroupId2);
    }
    // Add files to formData
    for (var i = 0; i < files.length; i++) {
      formData.append('files[]', files[i]);
    }

    $.ajax({

      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
      data: formData,
      processData: false, // Prevent jQuery from processing the data
      contentType: false,
      success: function (response) {


      },
      error: function (xhr, status, error) {

      }
    });

    if (files.length > 0) {
      appendSingleImage(files, "null", "own", "null", "null", "chatBox2");

    }

    document.getElementById('txtMessageFilesChatBox2').value = '';

    scrollToBottomTab2();
    document.getElementById('imageAppendIdChatBox2').innerHTML = null;
  }

  function appendChat3() {
    var text = document.getElementById("messageSend3").value;
    if (text.length == 0) {
      return;
    }
    document.getElementById("messageSend3").value = "";

    message_aPP = document.getElementById("appendTextBox3");
    var files = document.getElementById('txtMessageFilesChatBox2').files;


    var messageBox = document.createElement('div');
    messageBox.classList.add('single-message-box-inner', 'right');
    messageBox.id = 'messageAppendBoxMainPage_Send_Home';
    messageBox.style.display = 'flex';
    messageBox.style.marginTop = '16px';
    // Create the <div> for avatar
    var avatarDiv = document.createElement('div');
    avatarDiv.classList.add('avatar');
    messageBox.style.marginLeft = '80px';
    // Create the <img> element for the avatar
    var avatarImg = document.createElement('img');
    avatarImg.src = "ProfileImages\\Images\\<?php echo $userProfileData['profile_picture'];?>";// You can set the src attribute here
    avatarImg.alt = '';
    avatarImg.style.width = '50px';
    avatarImg.style.height = '50px';
    avatarImg.style.borderRadius = '50%';
    avatarImg.id = 'p_iamg_send'; // Fix typo: should be 'p_img_send' or 'p_img_send'?
    // Append the avatar image to the avatar <div>
    //avatarDiv.appendChild(avatarImg);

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
    timeDiv.style.textAlign = 'right';

    // Append the message text and time <div>s to the message <div>
    messageDiv.appendChild(textDiv);
    messageDiv.appendChild(timeDiv);

    // Append the avatar <div> and message <div> to the main message box <div>
    messageBox.appendChild(avatarDiv);
    messageBox.appendChild(messageDiv);
    message_aPP.appendChild(messageBox);

    var formData = new FormData();
    // Add chatText and visitor_email to formData
    formData.append('chatText', text);
    formData.append('visiter_email', senderEmail3);
    if (chatGroupId3 != 'peer') {
      formData.append('chat_group_id', chatGroupId3);
    }
    // Add files to formData
    for (var i = 0; i < files.length; i++) {
      formData.append('files[]', files[i]);
    }

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
      data: formData,
      processData: false, // Prevent jQuery from processing the data
      contentType: false,
      success: function (response) {


      },
      error: function (xhr, status, error) {

      }
    });

    if (files.length > 0) {
      appendSingleImage(files, "null", "own", "null", "null", "chatBox3");

    }

    document.getElementById('txtMessageFilesChatBox3').value = '';
    scrollToBottomTab3();
    document.getElementById('imageAppendIdChatBox3').innerHTML = null;
  }
  function handleEnterKey(e) {
    if (e.keyCode === 13) {
      e.preventDefault(); // Ensure it is only this code that runs

      var chat1 = document.getElementById("messageSend1").value;
      if (chat1.length > 0) {
        document.getElementById("chat1autoclick").click();
      }
      var chat2 = document.getElementById("messageSend2").value;
      if (chat2.length > 0) {
        document.getElementById("chat2autoclick").click();
      }
      var chat3 = document.getElementById("messageSend3").value;
      if (chat3.length > 0) {
        document.getElementById("chat3autoclick").click();
      }
    }

  }

  function capitalizeFirstLetter(string) {

    const words = string.split(" ");

    for (let i = 0; i < words.length; i++) {
      try {
        words[i] = words[i][0].toUpperCase() + words[i].substr(1);
      } catch (error) {

      }

    }
    var name = "";
    for (var c = 0; c < words.length; c++) {
      name = name + words[c] + " ";
    }

    return name;
  }


  document.getElementById('emojiButtonChatBox1').addEventListener('click', function (event) {
    var emojiPicker = document.getElementById('emojiPickerChatBox1');
    emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
    event.stopPropagation();
  });

  document.querySelectorAll('#emojiPickerChatBox1 span').forEach(function (emoji) {
    emoji.addEventListener('click', function () {
      var input = document.getElementById('messageSend1');
      input.value += emoji.textContent;
      document.getElementById('emojiPickerChatBox1').style.display = 'none';
    });
  });


  document.getElementById('emojiButtonChatBox2').addEventListener('click', function (event) {
    var emojiPicker = document.getElementById('emojiPickerChatBox2');
    emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
    event.stopPropagation();
  });

  document.querySelectorAll('#emojiPickerChatBox2 span').forEach(function (emoji) {
    emoji.addEventListener('click', function () {
      var input = document.getElementById('messageSend2');
      input.value += emoji.textContent;
      document.getElementById('emojiPickerChatBox2').style.display = 'none';
    });
  });

  document.getElementById('emojiButtonChatBox3').addEventListener('click', function (event) {
    var emojiPicker = document.getElementById('emojiPickerChatBox3');
    emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
    event.stopPropagation();
  });

  document.querySelectorAll('#emojiPickerChatBox3 span').forEach(function (emoji) {
    emoji.addEventListener('click', function () {
      var input = document.getElementById('messageSend3');
      input.value += emoji.textContent;
      document.getElementById('emojiPickerChatBox3').style.display = 'none';
    });
  });


  function openFileDialogPopupChatBox1() {
    document.getElementById("txtMessageFilesChatBox1").click();
  }

  function openFileDialogPopupChatBox2() {
    document.getElementById("txtMessageFilesChatBox2").click();
  }

  function openFileDialogPopupChatBox3() {
    document.getElementById("txtMessageFilesChatBox3").click();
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
          //img.style.borderRadius = '50%';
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
    scrollToBottomTab1();
  });

  document.getElementById('txtMessageFilesChatBox2').addEventListener('change', function (event) {
    document.getElementById('imageAppendIdChatBox2').innerHTML = null;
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
          //img.style.borderRadius = '50%';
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
          document.getElementById('imageAppendIdChatBox2').appendChild(img);
        };
        // Read the file as a Data URL (base64 string)
        reader.readAsDataURL(file);
      }

    }
    const file = event.target.files[0]; // Get the selected file
    scrollToBottomTab2();
  });

  document.getElementById('txtMessageFilesChatBox3').addEventListener('change', function (event) {
    document.getElementById('imageAppendIdChatBox3').innerHTML = null;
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
          //img.style.borderRadius = '50%';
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
          document.getElementById('imageAppendIdChatBox3').appendChild(img);
        };
        // Read the file as a Data URL (base64 string)
        reader.readAsDataURL(file);
      }

    }
    const file = event.target.files[0]; // Get the selected file
    scrollToBottomTab3();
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
      avatarDiv.appendChild(avatarImg);
    } else {
      singleMessageBoxInner.classList.add('single-message-box-inner', 'right');
      avatarDiv.classList.add('single-message-box-inner', 'right');
      avatarImg.src = 'ProfileImages/Images/<?php echo $userProfileData["profile_picture"]; ?>';
    }
    avatarImg.alt = 'avatar';

    // Append the avatar image to the avatar div
    // avatarDiv.appendChild(avatarImg);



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
      singleMessageBoxInner.style.marginLeft = '90px';
    }
    // Append the inner div to the outer div
    singleMessageBox.appendChild(singleMessageBoxInner);
    singleMessageBox.style.marginTop = "10px";
    // Append the outer div to the document body or any other desired parent element
    if (messageBoxId == 'chatBox1') {
      document.getElementById('appendTextBox1').appendChild(singleMessageBox);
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
    modalHeader.style.backgroundColor = 'gray';

    // Create the close button
    var closeButton = document.createElement('button');
    closeButton.setAttribute('type', 'button');
    closeButton.classList.add('close');
    closeButton.setAttribute('data-dismiss', 'modal');
    closeButton.setAttribute('aria-label', 'Close');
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
    controlPrevButton.setAttribute('style', 'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');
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
    controlNextButton.setAttribute('style', 'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');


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




  function scrollToBottomTab1() {
    setTimeout(
      function () {
        const element = document.getElementById('userChatTab');
        element.scrollTop = element.scrollHeight;
      }, 1000);
  }

  function scrollToBottomTab2() {
    setTimeout(
      function () {
        const element = document.getElementById('userChatTab2');
        element.scrollTop = element.scrollHeight;
      }, 1000);
  }

  function scrollToBottomTab3() {
    setTimeout(
      function () {
        const element = document.getElementById('userChatTab3');
        element.scrollTop = element.scrollHeight;
      }, 1000);
  }



  function appendOldChatImages(files, imagesList, messageType, folderPath, profilePic, messageBoxId) {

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
    var chatMediaGalleryDiv = document.createElement('div');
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
      avatarDiv.appendChild(avatarImg);
    } else {

      singleMessageBoxInner.classList.add('single-message-box-inner', 'right');
      avatarDiv.classList.add('single-message-box-inner', 'right');
      avatarImg.src = 'ProfileImages/Images/<?php echo $userProfileData["profile_picture"]; ?>';

    }

    avatarImg.alt = 'avatar';

    // Append the avatar image to the avatar div
    //avatarDiv.appendChild(avatarImg);



    // Create the single message div with class single-message
    var singleMessageDiv = document.createElement('div');
    singleMessageDiv.className = 'single-message p-0 bg-transparent';

    // Create the chat media gallery div with class chat-media-gallery and one-item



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








    // Append the chat media gallery div to the single message div
    singleMessageDiv.appendChild(chatMediaGalleryDiv);

    // Append the avatar div and single message div to the inner div

    if (messageType == "otherSide") {
      singleMessageBoxInner.appendChild(avatarDiv);
      singleMessageBoxInner.appendChild(singleMessageDiv);



    } else {
      singleMessageBoxInner.appendChild(avatarDiv);
      singleMessageBoxInner.appendChild(singleMessageDiv);
      singleMessageBoxInner.style.marginLeft = '90px';
    }

    // Append the inner div to the outer div
    singleMessageBox.appendChild(singleMessageBoxInner);
    singleMessageBox.style.marginTop = "10px";


    // Append the outer div to the document body or any other desired parent element
    if (messageBoxId == 'chatBox1') {
      document.getElementById('appendTextBox1').appendChild(singleMessageBox);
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
    modalHeader.style.backgroundColor = 'gray';

    // Create the close button
    var closeButton = document.createElement('button');
    closeButton.setAttribute('type', 'button');
    closeButton.classList.add('close');
    closeButton.setAttribute('data-dismiss', 'modal');
    closeButton.setAttribute('aria-label', 'Close');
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






    // Create the carousel control prev button
    var controlPrevButton = document.createElement('button');
    controlPrevButton.className = 'carousel-control-prev';
    controlPrevButton.type = 'button';
    controlPrevButton.setAttribute('data-bs-target', '#chatMediaGalleryCarousel' + randomInt);
    controlPrevButton.setAttribute('data-bs-slide', 'prev');
    controlPrevButton.setAttribute('style', 'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');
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
    controlNextButton.setAttribute('style', 'color: black; background-color: gray;height: 30px;margin-top:auto;margin-bottom:auto;');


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
        //contentDiv.scrollTop = contentDiv.scrollHeight;
      }, 2000);



  }


</script>


</html>