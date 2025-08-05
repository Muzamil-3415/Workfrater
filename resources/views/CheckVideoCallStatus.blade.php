<?php

$userInfo = Session::get('userInfo');

$sessionEmail = Session::get('emailId');

?>
<html lang="en">

<head>

</head>

<body>
  <audio id="endCall" style="display:none;" preload loop>
    <!-- <source src="sounds/endcall.wav" type="audio/ogg"> -->

  </audio>

  <div class="modal" tabindex="-1" role="dialog" id="CallDialogBox">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Incomming Call......</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="CloseVideoCall();">
            <span aria-hidden="true">&times;</span>

        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-3" style="text-align:right;">
              <img src="" id="caller_image_profile" width="70" height="70" style="border-radius: 50%;">
            </div>
            <div class="col-sm-6">
              <div id="full_name_videocall" style="font-size:20px;margin-top:15px;"></div>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onclick="AccpetCall();">Accept Call</button>
          <button type="button" class="btn btn-danger" onclick="CloseVideoCall();">Cancel Call</button>
        </div>
      </div>
    </div>
  </div>



  <div class="modal" tabindex="-1" role="dialog" id="CallDialogBoxAudio">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Incomming Audio Call......</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="CloseVideoCall();">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-3" style="text-align:right;">
              <img src="" id="caller_image_profile_audio" width="70" height="70" style="border-radius: 50%;">
            </div>
            <div class="col-sm-6">
              <div id="full_name" style="font-size:20px;margin-top:15px;"></div>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onclick="AccpetCallAudio();">Accept Call</button>
          <button type="button" class="btn btn-danger" onclick="CloseAudioCall();">Cancel Call</button>
        </div>
      </div>
    </div>
  </div>








  <div class="modal" tabindex="-1" role="dialog" id="callended">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color:red;">
        <div class="modal-header">
          <h5 class="modal-title" style="color:white;"><b style="font-size:20px;">Call Ended.......................</b>
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="EndCallFromRec();">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">

            <div class="col-sm-6">
              <div id="full_name" style="font-size:20px;margin-top:15px;"></div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>



  <!-- MessageModel.................................................................................................. -->
  <div class="modal fade" id="messageModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel" style="font-size:26px;"><b>Alert</b></h5>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-3"><img src="logos//alert.png" style="width:120px; height:120px;border-radius:50%;"></div>
            <div class="col-9" style="font-size:20px;font-style:bold;"><b id="alertMessage">Video Call Cannot Started,
                Start Please Select Full Screen Option.</b></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeDialog();">OK</button>

        </div>
      </div>
    </div>
  </div>
  <!-- MessageModel End................................................................................................. -->

  <!-- Confirmation Dilaog Box to left the video call................................................................................................. -->



</body>

<script>

  let audioPlay = new Audio('logos/ringing_tone.wav');
  audioPlay.muted = true;
  var dialogAlreadyOpend = 'false';
  var isGroupVideoCall = false;
  var Channel_ID_Group_Video;

  var callerFullName = '<?php echo $userProfileData->first_name . '  ' . $userProfileData->second_name;?>';

  var micStatus = true;
  var cameraStaus = true;
  function MicMute() {
    if (micStatus == true) {
      document.getElementById("mic").src = "videocallicons/micmute.png";
      micStatus = false;
    } else {
      document.getElementById("mic").src = "videocallicons/mic.png";
      micStatus = true;
    }

  }
  function closeDialog() {
    $('#messageModel').modal('hide');
    $('#VideoCallDialog').modal('hide');
    //  document.getElementById("ringingTone").pause();

  }

  var micStatusTemp = true;
  var videoCamStatusTemp = true;
  function ToggleMute() {
    if (micStatusTemp == true) {
      document.getElementById('micStatusTemp').src = "videocallicons/micmute.png";
      micStatusTemp = false;
    } else {
      document.getElementById('micStatusTemp').src = "videocallicons/mic.png";
      micStatusTemp = true;
    }
    toggleAudio();
  }
  function ToggleCameraMute() {
    if (videoCamStatusTemp == true) {
      document.getElementById('cameraStatusTemp').src = "videocallicons/cameramute.png";
      videoCamStatusTemp = false;
    } else {
      document.getElementById('cameraStatusTemp').src = "videocallicons/camera.png";
      videoCamStatusTemp = true;
    }
    toggleCamera();
  }
  function CameraMute() {
    if (cameraStaus == true) {
      document.getElementById("camera").src = "videocallicons/cameramute.png";
      cameraStaus = false;
    } else {
      document.getElementById("camera").src = "videocallicons/camera.png";
      cameraStaus = true;
    }
  }

  var caller_profile_pic = "";
  var calling_profile_pic = "";
  var id = "";
  var rec = "";
  function AccpetCall() {
    const data = {
      caller_profile_pic: objectCallerIfo.caller_profile_pic,
      caller_full_name: objectCallerIfo.caller_name,
      rec_profile_pic: '<?php echo $userProfileData['profile_picture'];?>',
      rec_full_name: '<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name'];?>',
      channel_id: objectCallerIfo.caller_channel_id
    };
    const queryParams = new URLSearchParams(data).toString();
    //here i need to wait for waiting
    audioPlay.pause();
    $('#CallDialogBox').modal('hide');

    if (isGroupVideoCall == false) {
      if (window.orientation == 0) {

      //  window.open("{{route('PeerToPeerVideoCallMobileParticipantLoby')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
      window.open("{{route('videocalldashboardmobileReceiverPeerToPeer')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
    //  window.open("{{route('videocalldashboardmobileReceiverPeerToPeer')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
      } else {
        var width = 1300;
        var height = 900;
        var screenWidth = window.innerWidth;
        var screenHeight = window.innerHeight;
        var left = (screenWidth - width) / 2;
        var top = (screenHeight - height) / 2;
        // Construct query parameters
      //  window.open("{{route('PeerToPeerVideoCallParticipantLoby')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
        window.open("{{route('PeerToPeerVideoCallReceiverDesktopView')}}?channel_id=" + encodeURIComponent(objectCallerIfo.caller_channel_id), "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
      }
    } else {

      if (window.orientation == 0) {

        window.open("{{route('NormalMeetingMobileParticipantLoby')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
        //  window.open("{{route('NormalMeetingVideoCallReceiverMobileView')}}?channel_id=" + Channel_ID_Group_Video, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
      } else {

        var width = 1300;
        var height = 900;
        var screenWidth = window.innerWidth;
        var screenHeight = window.innerHeight;
        var left = (screenWidth - width) / 2;
        var top = (screenHeight - height) / 2;
        // Construct query parameters
        window.open("{{route('NormalMeetingCallParticipantLoby')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
        //window.open("{{route('NormalMeetingVideoCallReceiverDesktopView')}}?channel_id=" + Channel_ID_Group_Video, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
      }
    }



  }

  function AccpetCallAudio() {
    audioPlay.pause();
    $('#CallDialogBoxAudio').modal('hide');

    isRecCall = true;
    if (window.orientation == 0) {
      window.open("{{route('audiocalldashboardmobile')}}?caller_profile_img=" + caller_profile_pic + "&calling_profile_img=" + calling_profile_pic + "&id=" + id + "&rec=true", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
    } else {
      window.open("{{route('audiocalldashboard')}}?caller_profile_img=" + caller_profile_pic + "&calling_profile_img=" + calling_profile_pic + "&id=" + id + "&rec=true", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
    }


  }

  function DeleteVideoCallEntryFromDB(channelName) {

    $.ajax({
      type: 'POST',
      url: "{{ route('AcceptCall.post')}}",
      data: { 'channel_id': channelName },
      success: function (data) {
      }, error: function (xhr, status, error) {

      }
    });

  }

  function CloseVideoCall() {
    audioPlay.pause();
    $('#CallDialogBox').modal('hide');
  }
  function CloseAudioCall() {

    $('#CallDialogBoxAudio').modal('hide');
  }
  function EndCallFromRec() {
    $('#callended').modal('hide');
  }



  var objectCallerIfo = null;
  function checkVideoCallLink() {
    setInterval(function () {
      console.log('checking video call..............');
      $.ajax({
        type: 'POST',
        url: "{{ route('checkVideoCallLink.post')}}",
        data: { 'data': '' },
        success: function (data) {
          var obj = JSON.parse(data);
          if (obj.IsDataFound == 'yes') {
            isGroupVideoCall = obj.isGroupVideoCall;
            Channel_ID_Group_Video = obj.caller_channel_id;
            objectCallerIfo = obj;

            $('#CallDialogBox').modal('show');
            document.getElementById('caller_image_profile').src = "ProfileImages/Images/" + obj.caller_profile_pic;
            audioPlay.play();
            audioPlay.muted = false;
            document.getElementById('full_name_videocall').innerHTML = obj.caller_name;
          }

        }, error: function (xhr, status, error) {
          //  alert(xhr.responseText);
        }
      });

    }, 4000);
  }//...................................................




  function sendToServer(blob, videoCount, recordingType) {
    var data = new FormData();
    data.append('video', blob); //Correct: sending the Blob itself
    data.append('videoCount', videoCount);
    if (recordingType == 'caller') {


      $.ajax({

        xhr: function () {
          var xhr = new window.XMLHttpRequest();

          xhr.upload.addEventListener("progress", function (evt) {
            if (evt.lengthComputable) {
              var percentComplete = evt.loaded / evt.total;
              percentComplete = parseInt(percentComplete * 100);

              console.log('percentage Video UPloading:::No' + "%" + percentComplete);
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

              console.log('percentage Video UPloading:::No' + "%" + percentComplete);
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
        success: function (data) {
          //   console.log(data);
        },
        error: function (e) {
          console.log("ERROR : ", e);
        }
      });

    }

  }




  function isMobile() {
    return /android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos/i.test(navigator.userAgent);
  }

  //open video call dialog  panel for user..........................................................

  var isMobile = <?php echo isMobile();?>;
  function OpenVideoChatDialog(channel_id) {

    call_type = 'Video';
    $.ajax({
      type: 'POST',
      url: "{{ route('GetNormalVideoCallChannelInfo.post')}}",
      data: {
        'channel_id': channel_id
      },
      success: function (data) {
        var obj = JSON.parse(data);
        if (call_type == 'Video') {
          if (isMobile == 1) {
            //  window.open("{{route('NormalMeetingVideoCallMobileView')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
            window.open("{{route('NormalMeetingVideoCallMobileLoby')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
          } else {
            //  window.open("{{route('NormalMeetingVideoCallDesktopView')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");

            var width = 1300;
            var height = 900;
            var screenWidth = window.innerWidth;
            var screenHeight = window.innerHeight;
            var left = (screenWidth - width) / 2;
            var top = (screenHeight - height) / 2;
            window.open("{{route('NormalMeetingVideoLoby')}}", "_blank",
              "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);


          }


        }


      }, error: function (xhr, status, error) {
        alert("Network Issue Try Again");
      }
    });
    // MakeCallRequest(caller_name,caller_profile_pic,calling_name,calling_prfile_pic,calling_email,call_type,channel_id);
  }



  function GenerateClassRoomsLinks(caller_name, caller_profile_picc, class_name, calling_prfile_picc, calling_emaill) {

    call_type = 'Video';
    $.ajax({
      type: 'POST',
      url: "{{ route('GenerateClassRoomLinksForStudents')}}",
      data: {
        'email_id_Calling': calling_email,
        'profile_image_calling': calling_profile_pic,
        'caller_profile_image': caller_profile_pic,
        'caller_name': caller_name,
        'class_name': class_name,
        'call_type': call_type
      },
      success: function (data) {
        var obj = JSON.parse(data);


        if (call_type == 'Video') {
          if (isMobile == 1) {
            window.open("{{route('videocalldashboardmobile')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
          } else {
            window.open("{{route('videocalldashboard')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
          }
        }


      }, error: function (xhr, status, error) {
        alert("Network Issue Try Again");
      }
    });


  }



  function OpenVideoChatDialogMeeting(channel_id) {


    call_type = 'Video';
    $.ajax({
      type: 'POST',
      url: "{{ route('VideChatInfoNormalMeeting')}}",
      data: {
        'channel_id': channel_id
      },
      success: function (data) {
        var obj = JSON.parse(data);
        if (call_type == 'Video') {

          const data = {
            caller_profile_pic: obj.caller_profile_pic,
            caller_full_name: obj.caller_name,

            rec_profile_pic: '<?php echo $userProfileData['profile_picture'];?>',
            rec_full_name: '<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name'];?>',
            channel_id: obj.channel_id
          };
          const queryParams = new URLSearchParams(data).toString();
          if (isMobile == 1) {
            window.open("{{route('NormalMeetingVideoCallReceiverMobileView')}}?channel_id=" + channel_id, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
          } else {

            var width = 1300;
            var height = 900;
            var screenWidth = window.innerWidth;
            var screenHeight = window.innerHeight;
            var left = (screenWidth - width) / 2;
            var top = (screenHeight - height) / 2;
            // Construct query parameters
            window.open("{{route('NormalMeetingCallParticipantLoby')}}" + '?' + queryParams, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
            // window.open("{{route('NormalMeetingVideoCallReceiverDesktopView')}}?channel_id=" + channel_id, "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
          }
        }
      }, error: function (xhr, status, error) {
        alert("Network Issue Try Again");
      }
    });

  }

  function MakeCallRequest(caller_name, caller_profile_pic, calling_name, calling_prfile_pic, calling_email, call_type, channel_id) {

    $.ajax({
      type: 'POST',
      url: "{{ route('GetNormalVideoCallChannelInfo.post')}}",
      data: {
        'email_id_Calling': calling_email,
        'profile_image_calling': calling_prfile_pic,
        'caller_profile_image': caller_profile_pic,
        'caller_name': caller_name,
        'calling_name': calling_name,
        'call_type': call_type,
        'channel_id': channel_id
      },
      success: function (data) {
        var obj = JSON.parse(data);


        if (call_type == 'Video') {
          if (isMobile == 1) {
            window.open("{{route('videocalldashboardmobile')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
          } else {
            window.open("{{route('videocalldashboard')}}", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=1000, height=1000");
          }


        }


      }, error: function (xhr, status, error) {
        alert("Network Issue Try Again");
      }
    });
  }

  //End video call dialog panel.....................................................................................................








</script>

</html>