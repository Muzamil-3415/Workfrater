
<html lang="en">
<head>

</head>
<body>
<audio controls preload="auto" id="playMessageSound"  style="display:none;">
     <source src="sounds/MessageSound.wav" type="audio/wav">

  </audio>

<!-- Modal -->
<div class="modal chat-modal" id="ChatModel1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="scrollbar-width: none;">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background-color:  #3b3c3b ;height:110px;">
          <div class="row" >




            <div class="col-md-3 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender1Imge" width="70" height="50" style="border-radius: 50%;visibility:hidden;margin-top:3px; border: 4px solid #03f867;"><br>
              <a href="javascript:chatPanel1Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color:  #03f867  ;text-decoration: underline;cursor: pointer;" id="label1"><label id="sender1Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;cursor: pointer;font-weight: bold;"></label></a>
            </div>

            <div class="col-md-3 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender2Imge" width="70" height="50" style="border-radius: 50%;visibility:hidden;border: 4px solid white;margin-top:3px;"><br>
              <a href="javascript:chatPanel2Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color: white ;text-decoration:underline;cursor: pointer;" id="label2"><label id="sender2Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;cursor: pointer;font-weight: bold;"></label></a>
            </div>

            <div class="col-md-3 text-center" style="margin-left:1;margin-right:0;">
              <img src=""  id="sender3Imge" width="70" height="50" style="border-radius: 50%;visibility:hidden;border: 4px solid white;margin-top:3px;"><br>
              <a href="javascript:chatPanel3Visible();" style="margin-left:0px;padding-top:0;padding-bottom:0;color: white ;text-decoration:underline;cursor: pointer;" id="label3"><label id="sender3Name" style="margin-left:0px;padding-top:0;padding-bottom:0;font-size:14px;text-decoration:underline;cursor: pointer;font-weight: bold;"></label></a>
            </div>

          </div>
          <button type="button" class="btn-close  btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="color:white;"></button>
        </div>

        <div class="modal-body" id="chat1Body">
          <div id="MessageHistory1"  style="height: 280px">
            <div class="main-chat-box-body">
              <div class="users-conversation" id="userChatTab" style="scrollbar-width: none;height: 300px;">
                <div class="single-message-box" id="appendTextBox1">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" id="chat1Footer" style="display:none;">


          <div class="row align-items-start" style="width:100%">
            <div class="col-10">
              <input type="text" autocomplete="off" class="form-control" id="messageSend1" name="sendSMS" placeholder="Type your message..." autofocus/>
            </div>
            <div class="col-1">
              <a href="#" class="send-msg-btn" onclick="appendChat1();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z" transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send" d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z" transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>

          </div>
        </div>
        <div class="modal-body" style="width:100%;height:300px;display:none;" id="chat2Body">
          <div id="MessageHistory2" style="height: 280px;width:400px;  overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
            scrollbar-width: none;">
            <div class="main-chat-box-body" style="margin-right:70px;">
              <div class="users-conversation" id="userChatTab2" style="scrollbar-width: none;height: 300px;">
                <div class="single-message-box" id="appendTextBox2">


                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="modal-footer" id="chat2Footer" style="display:none;">
          <div class="row align-items-start" style="width:100%">
            <div class="col-10">
              <input type="text" autocomplete="off" class="form-control" id="messageSend2" name="sendSMS" placeholder="Type your message..." />
            </div>
            <div class="col-1">
              <a href="#" class="send-msg-btn" onclick="appendChat2();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z" transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send" d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z" transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>
          </div>
        </div>
        <div class="modal-body" style="width:100%;height:300px;display:none;" id="chat3Body">
          <div id="MessageHistory3" style="height: 280px;width:400px;  overflow-y: scroll;
            overflow-x: hidden; word-wrap: break-word; -ms-overflow-style: none;
            scrollbar-width: none;">
            <div class="main-chat-box-body" style="margin-right:70px;">
              <div class="users-conversation" id="userChatTab3" style="scrollbar-width: none;height: 300px;">
                <div class="single-message-box" id="appendTextBox3">


                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="modal-footer" id="chat3Footer" style="display:none;">
          <div class="row align-items-start" style="width:100%">
            <div class="col-10">
              <input type="text" autocomplete="off" class="form-control" id="messageSend3" name="sendSMS" placeholder="Type your message..." />
            </div>
            <div class="col-1">
              <a href="#" class="send-msg-btn" onclick="appendChat3();">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40">
                  <g id="Group_6777" data-name="Group 6777" transform="translate(-1681.999 -1108)">
                    <path id="Path_479" data-name="Path 479" d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z" transform="translate(1681.999 1108)" fill="#14213d" />
                    <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send" d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z" transform="translate(1685.495 1114.497)" fill="#fff" />
                  </g>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>


  <div class="single-message-box-inner left" id="messageAppendBoxMainPage_Send" style="display:none;margin-top:10px;margin-right:20px;">
    <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamge" /></div>

    <div class="single-message">
      <div id="p_text"></div>
      <div id="t_time" style="font-size:12px;text-align:right;"></div>
    </div>

  </div>



  <div class="single-message-box-inner right" id="messageAppendBoxMainPage_Send_Home" style="display:none; margin-top: 16px;">
    <div class="avatar"><img src="" alt="" style="width:50px; height:50px;border-radius: 50%;" id="p_iamg_send" /></div>
    <div class="single-message" style="width: calc(100% - 50px); padding-left: 16px;">
      <div id="p_text_send"></div>
      <div id="t_time_send" style="font-size:12px;text-align:right;"></div>
    </div>
  </div>




  <div class="chat-separator1" id="date_seperator" style="display:none;height:40px;">

    <div style="margin-top:18px;"> <b><span id="date_seperated_date" ></span></b></div><br>

  </div>

















</body>

<script>
var chatDialogBox="false";
var chatOnInbox="false";
var chatModelCount=1;
var chat1="";
var chat2="";
var chat3="";
var senderEmail1="";
var senderEmail2="";
var senderEmail3="";
const month = ["Jan","Feb","Mar","Apr","May","June","July","Aug","Sep","Oct","Nov","Dec"];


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
           type:'POST',
           url:"{{ route('set_status_live.post')}}",
           data:{'urlLink':'not set'},
          success:function(data){



    },error:function(xhr, status, error){

    }
        });



    }, 10000);
}

var chat1OldChat=false;
var chat2OldChat=false;
var chat3OldChat=false;

var fetch1=false;
var fetch2=false;
var fetch3=false;

function checkMessageCount(){

     setInterval(function () {
        console.log('checking users messages routine is running.............running')
     $.ajax({
           type:'POST',
           url:"{{ route('checkRecMessageCount.post')}}",
           data:{'urlLink':''},
           success:function(data){
         var isDialogOpen='false';
               var obj = JSON.parse(data);

               if(obj.newMessage=='true'){
                $('#ChatModel1').modal('show');

                   let ding = document.getElementById('playMessageSound');
                	ding.play();
                   if(chatDialogBox=="false" && chatOnInbox=="false"){
                    if(chat1==""){
                      console.log('populated chat 1 messageeeeeeee................................................');
                      var messageDate = "";
                      var foundNewDate = false;

                          document.getElementById("sender1Imge").style.visibility='visible';
                          document.getElementById("sender1Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                          document.getElementById("sender1Name").innerHTML=obj.senderName;
                          document.getElementById("chat1Body").style.display='block';
                          document.getElementById("chat1Footer").style.display='block';


                          //showing old chat for user 1.....................................................
                          if(chat1OldChat==false){

                            console.log('printing .....................................');

                            FetchChat1Dialog(obj.sender_email_id,'appendTextBox1');


                            chat1OldChat=true;



                          }//end showing old chat........................................................................



                          chat1=obj.sendEmailProfile;
                          senderEmail1=obj.sender_email_id;

                    }else if(chat1!=obj.sendEmailProfile && chat2==""){

                      console.log('populated chat 2 messageeeeeeee................................................');
                       // message_aPP=document.getElementById("appendTextBox2");
                        document.getElementById("sender2Imge").style.visibility='visible';
                        document.getElementById("sender2Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                        document.getElementById("sender2Name").innerHTML=obj.senderName;
                        document.getElementById("chat2Body").style.display='block';
                        document.getElementById("chat2Footer").style.display='block';
                        //showing old chat for user 2.....................................................
                        if(chat2OldChat==false){
                          console.log('populated chat 2 box................................................');
                          FetchChat1Dialog(obj.sender_email_id,'appendTextBox2');

                          chat2OldChat=true;

                          }//end showing old chat........................................................................

                        chat2=obj.sendEmailProfile;
                         senderEmail2=obj.sender_email_id;

                    }else if(chat1!=obj.sendEmailProfile && chat2!=obj.sendEmailProfile){

                        document.getElementById("sender3Imge").style.visibility='visible';
                        document.getElementById("sender3Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                        document.getElementById("sender3Name").innerHTML=obj.senderName;
                        document.getElementById("chat3Body").style.display='block';
                        document.getElementById("chat3Footer").style.display='block';
                          //showing old chat for user 2.....................................................
                          if(chat3OldChat==false){
                          console.log('populated chat 3 box................................................');
                          FetchChat1Dialog(obj.sender_email_id,'appendTextBox3');

                          chat3OldChat=true;


                          }//end showing old chat........................................................................

                        chat3=obj.sendEmailProfile;
                         senderEmail3=obj.sender_email_id;

                    }




                     var today = new Date();
                     var h = today.getHours();
                     var m = today.getMinutes();
                     var timeStmp = document.createElement('div');
                     timeStmp.setAttribute("style","margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
                     var newNode = document.createElement('div');
                     newNode.setAttribute("style","background-color:#a7a2a1; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:0px;");
                     var imgsrc = document.createElement('img');
                     imgsrc.src ="ProfileImages/Images/"+obj.sendEmailProfile;
                     imgsrc.setAttribute("style","width:25px;height:25px;border-radius: 50%;margin-left:4px;margin-top:3px;margin-bottom:0px;float:left;");
                     timeStmp.innerHTML ="Time: "+h+":"+m;
                    newNode.innerHTML ="<b style='color:white;margin-left:2px;'>"+obj.senderName+'</b>'+'<br>'+ '<label>'+obj.textMesage+'</label>';
                    newNode.style.width = '70%';
                    var theDiv="";
                     message_aPP="";
                    document.getElementById('p_iamge').src="ProfileImages/Images/"+obj.sendEmailProfile;
                    document.getElementById('p_text').innerText=obj.textMesage;
                    document.getElementById('t_time').innerHTML='<?php echo date('h:i A');?>';

                   var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                   messageBox.style.display='flex';
                   const cloneMessageBox = messageBox.cloneNode(true);


                   messageBox.style.display='none';


                    if(chat1==obj.sendEmailProfile){

                     theDiv=document.getElementById("MessageHistory1");
                     message_aPP=document.getElementById("appendTextBox1");
                     document.getElementById("chat1Body").style.display='block';
                     document.getElementById("chat1Footer").style.display='block';
                      document.getElementById("chat2Body").style.display='none';
                     document.getElementById("chat2Footer").style.display='none';
                      document.getElementById("chat3Body").style.display='none';
                     document.getElementById("chat3Footer").style.display='none';
                     const element = document.getElementById('userChatTab');
                     element.scrollTop = element.scrollHeight;
                     if(fetch1==true){
                      message_aPP.appendChild(cloneMessageBox);
                      }
                    fetch1=true;
                    setTimeout(function() {
                           const element = document.getElementById('userChatTab');
                           element.scrollTop = element.scrollHeight;
                    }, 2000);

                    }else if(chat2==obj.sendEmailProfile)
                    {

                     theDiv=document.getElementById("MessageHistory2");
                     message_aPP=document.getElementById("appendTextBox2");
                     document.getElementById("chat1Body").style.display='none';
                     document.getElementById("chat1Footer").style.display='none';
                      document.getElementById("chat2Body").style.display='block';
                     document.getElementById("chat2Footer").style.display='block';
                      document.getElementById("chat3Body").style.display='none';
                     document.getElementById("chat3Footer").style.display='none';

                     document.getElementById("sender1Imge").style.border='4px solid white';
                     document.getElementById("label1").style.color='white';
                     document.getElementById("sender2Imge").style.border='4px solid #03f867';
                     document.getElementById("label2").style.color='#03f867';
                      document.getElementById("sender3Imge").style.border='4px solid white';
                      document.getElementById("label3").style.color='white';
                     const  element1 = document.getElementById('userChatTab2');
                     element1.scrollTop = element1.scrollHeight;
                     if(fetch2==true){
                      message_aPP.appendChild(cloneMessageBox);
                      }
                      fetch2=true;
                      setTimeout(function() {
                           const  element1 = document.getElementById('userChatTab2');
                           element1.scrollTop = element1.scrollHeight;

                      }, 2000);
                    }else if(chat3==obj.sendEmailProfile)
                    {
                     theDiv=document.getElementById("MessageHistory3");
                     message_aPP=document.getElementById("appendTextBox3");
                     document.getElementById("chat1Body").style.display='none';
                     document.getElementById("chat1Footer").style.display='none';
                     document.getElementById("chat2Body").style.display='none';
                     document.getElementById("chat2Footer").style.display='none';
                     document.getElementById("chat3Body").style.display='block';
                     document.getElementById("chat3Footer").style.display='block';

                     document.getElementById("sender1Imge").style.border='4px solid white';
                     document.getElementById("label1").style.color='white';
                     document.getElementById("sender2Imge").style.border='4px solid white';
                     document.getElementById("label2").style.color='white';
                      document.getElementById("sender3Imge").style.border='4px solid #03f867';
                      document.getElementById("label3").style.color='#03f867';
                     const element3 = document.getElementById('userChatTab3');
                     element3.scrollTop = element3.scrollHeight;
                     if(fetch3==true){
                      message_aPP.appendChild(cloneMessageBox);
                      }
                      fetch3=true;
                      setTimeout(function() {
                           const  element2 = document.getElementById('userChatTab3');
                           element2.scrollTop = element2.scrollHeight;
                      }, 2000);
                    }







                    scrollToBottomAuto();



                    }else if(chatDialogBox=="true" && chatOnInbox=="false" ){
                     //   showLiveChatDialogBox();
                    }
                    if(chatOnInbox=="true"){
                       var counttMessage= document.getElementById(  obj.sender_email_id+"MessageCount").innerHTML;
                      var intV= parseInt(counttMessage);
                      intV=intV+1;
                       document.getElementById(  obj.sender_email_id+"MessageCount").innerHTML=intV;
                       document.getElementById(obj.sender_email_id+"LiveStatus").src="logos/live.png";
                    }

               }
                 document.getElementById("showMessageCount").innerHTML=obj.msgCount;





    },error:function(xhr, status, error){

    }
        });



    },4000);
}

function FetchChat1Dialog(senderEmailAddress,chatTab){

 var message_aPP=document.getElementById(chatTab);

 var messageDate = "";
  var foundNewDate = false;
  $.ajax({
           type:'POST',
           url:"{{ route('getOldChatForDialogOne.post')}}",
           data:{'sender_email':senderEmailAddress},
           success:function(data){

            var obj = JSON.parse(data);

                           var dataObj=obj.old_chat;
                           dataObj.forEach(function(dataObj) {


                            var onlyT=new Date(dataObj.created_at);
                           const hoursAndMinutes = onlyT.getHours() + ':' + onlyT.getMinutes();


                           let year =new Date(dataObj.created_at).getYear();
                           let monthInt=new Date(dataObj.created_at).getMonth();
                           let mont = month[monthInt];
                           let day=new Date(dataObj.created_at).getDay();
                           let datee=day+"-"+mont+"-"+year;
                           var onlyDate=datee;
                           if(onlyDate!=messageDate){
                            messageDate = onlyDate;
                            foundNewDate = true;
                           }
                           if(foundNewDate==true){
                            messageDate = onlyDate;
                            foundNewDate = true;
                            document.getElementById('date_seperated_date').innerHTML="______________"+onlyDate+"_____________";
                            var date_seperated=document.getElementById('date_seperator');
                            date_seperated.style.display='flex';
                            const cloneDateSep = date_seperated.cloneNode(true);
                            message_aPP.appendChild(cloneDateSep);

                            foundNewDate = false;
                           }


                           var sender_email= dataObj.sender_email;
                           if(sender_email==senderEmailAddress){
                            console.log('recevied........................................');
                            console.log('chat recevied image::'+dataObj.profile_img);
                            document.getElementById('p_iamge').src="ProfileImages/Images/"+dataObj.profile_img;
                            document.getElementById('p_text').innerText=dataObj.sended_text;
                            document.getElementById('t_time').innerHTML=hoursAndMinutes;
                            var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                            messageBox.style.display='flex';
                            const cloneMessageBox = messageBox.cloneNode(true);

                            message_aPP.appendChild(cloneMessageBox);


                            }else{
                              console.log('send........................................');
                              console.log('chat send image::'+dataObj.profile_img_sender);
                          //  message_aPP=document.getElementById(chatTab);
                            document.getElementById('p_iamg_send').src="ProfileImages/Images/"+dataObj.profile_img;
                            document.getElementById('p_text_send').innerText=dataObj.sended_text;
                            document.getElementById('t_time_send').innerHTML=hoursAndMinutes;
                            var messageBox=document.getElementById('messageAppendBoxMainPage_Send_Home');
                            messageBox.style.display='flex';
                            const cloneMessageBox = messageBox.cloneNode(true);
                            message_aPP.appendChild(cloneMessageBox);
                            }


                          });





           },error:function(xhr, status, error){

       }
          });


          setTimeout(function() {
                           const element = document.getElementById('userChatTab');
                           element.scrollTop = element.scrollHeight;
                           const  element1 = document.getElementById('userChatTab2');
                           element1.scrollTop = element1.scrollHeight;
                           const  element2 = document.getElementById('userChatTab3');
                           element2.scrollTop = element2.scrollHeight;
                           document.getElementById("messageSend1").focus();
                          }, 2000);
}



function CheckReplayBackFromUser(){
//   var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
//                    messageBox.style.display='none';
//                    const cloneMessageBox = messageBox.cloneNode(true);

//                    message_aPP=document.getElementById("appendTextBox1");

//                    message_aPP.appendChild(cloneMessageBox);
//                    const element = document.getElementById('userChatTab');
//                    element.scrollTop = element.scrollHeight;
//                    messageBox.style.display='none';
   var  uerEmail='no';


     uerEmail='<?php

     if (isset($profile_user_email_id)) {
     echo $profile_user_email_id;
         }

     ?>';

 if (uerEmail) {
      setInterval(function () {
console.log('Checking new message rec from user');

     $.ajax({
           type:'POST',
           url:"{{ route('check_replay_back.post')}}",
           data:{'user_email_check':uerEmail},
           success:function(data){
        var obj = JSON.parse(data);

         if(obj.isFound=='true'){

              let ding = document.getElementById('playMessageSound');
            	ding.play();
             if(chatOnInbox=="false"){

              var message_aPP="";
                    document.getElementById('p_iamge').src=obj.profile_pic;
                    document.getElementById('p_text').innerText=obj.messageTxt;
                    document.getElementById('t_time').innerHTML='<?php echo date('h:i A');?>';

                   var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                   messageBox.style.display='flex';
                   const cloneMessageBox = messageBox.cloneNode(true);

                   message_aPP=document.getElementById("appendTextBoxProfilePage");

                   message_aPP.appendChild(cloneMessageBox);
                   const element = document.getElementById('userChatTabProfilePage');
                   element.scrollTop = element.scrollHeight;
                   messageBox.style.display='none';





             }else if(chatOnInbox=="true"){

        //    document.getElementById('senderUserProfilePicSender').src=obj.profile_pic;
        //    document.getElementById('senderUserTextMessageSender').innerText=obj.messageTxt;
        //    document.getElementById('senderUserTextMessageSenderTime').innerText='<?php echo  date('Y-m-d H:i:s');?>';
        //    const  elem = document.getElementById('appendedTextBlockSender');
        //    elem.style.display='block';
        //    const  clonee = elem.cloneNode(true);
        //    document.getElementById('ChatDialogBox').appendChild(clonee);
        //    elem.style.display='none';

        //    const element = document.getElementById('scc');
        //     element.scrollTop = element.scrollHeight;

















             }
         }


     },error:function(xhr, status, error){
        // alert(xhr.responseText);
     }
         });



     }, 3000);
 }


 }











window.onload = function () {

    startTimer();

    CheckReplayBackFromUser();
   // checkMessageCount();
    scrollToBottomAuto();
    checkVideoCallLink();


};

function appendChat1() {
    var text = document.getElementById("messageSend1").value;
    document.getElementById("messageSend1").value = "";
    message_aPP = document.getElementById("appendTextBox1");
    document.getElementById('p_iamg_send').src = '';
    document.getElementById('p_text_send').innerText = text;
    document.getElementById('t_time_send').innerHTML = '<?php echo date('h:i A'); ?>';

    var messageBox = document.getElementById('messageAppendBoxMainPage_Send_Home');
    messageBox.style.display = 'flex';
    const cloneMessageBox = messageBox.cloneNode(true);
    message_aPP.appendChild(cloneMessageBox);
    messageBox.style.display = 'none';
    const element = document.getElementById('userChatTab');
    element.scrollTop = element.scrollHeight;



    $.ajax({
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
      data: {
        'chatText': text,
        'visiter_email': senderEmail1
      },
      success: function(response) {


      },
      error: function(xhr, status, error) {
        alert(xhr.responseText);
      }
    });




  }


  function appendChat2() {
    var text = document.getElementById("messageSend2").value;
    document.getElementById("messageSend2").value = "";

    message_aPP = document.getElementById("appendTextBox2");
    document.getElementById('p_iamg_send').src = '<?php echo $profile_image; ?>';
    document.getElementById('p_text_send').innerText = text;
    document.getElementById('t_time_send').innerHTML = '<?php echo date('h:i A'); ?>';

    var messageBox = document.getElementById('messageAppendBoxMainPage_Send_Home');
    messageBox.style.display = 'flex';
    const cloneMessageBox = messageBox.cloneNode(true);
    message_aPP.appendChild(cloneMessageBox);
    messageBox.style.display = 'none';
    const element = document.getElementById('userChatTab2');
    element.scrollTop = element.scrollHeight;


    $.ajax({
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
      data: {
        'chatText': text,
        'visiter_email': senderEmail2
      },
      success: function(response) {


      },
      error: function(xhr, status, error) {
        alert(xhr.responseText);
      }
    });



  }

  function appendChat3() {
    var text = document.getElementById("messageSend3").value;
    document.getElementById("messageSend3").value = "";

    message_aPP = document.getElementById("appendTextBox3");
    document.getElementById('p_iamg_send').src = '<?php echo $profile_image; ?>';
    document.getElementById('p_text_send').innerText = text;
    document.getElementById('t_time_send').innerHTML = '<?php echo date('h:i A'); ?>';

    var messageBox = document.getElementById('messageAppendBoxMainPage_Send_Home');
    messageBox.style.display = 'flex';
    const cloneMessageBox = messageBox.cloneNode(true);
    message_aPP.appendChild(cloneMessageBox);
    messageBox.style.display = 'none';
    const element = document.getElementById('userChatTab3');
    element.scrollTop = element.scrollHeight;

    $.ajax({
      type: 'POST',
      url: "{{ route('submitChat.post') }}",
      data: {
        'chatText': text,
        'visiter_email': senderEmail3
      },
      success: function(response) {


      },
      error: function(xhr, status, error) {
        alert(xhr.responseText);
      }
    });




  }
</script>
</html>