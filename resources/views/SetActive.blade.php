
<html lang="en">
<head>

</head>
<body>
    <div class="modal" tabindex="-1" role="dialog" id="messageAert" >
  <div class="modal-dialog" role="document" style="width:400px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><img src="" alt="" width="50" height="50"
                        style="border-radius: 50%;" id="senderImage"></img> <label id="senderName"></label></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="background-color:grey;">
          <label style="color:white;font-size:18px;color:#99f729;">Message Received:</label>
          <div id="message" style="color:white;font-size:18px;"></div>

      </div>

    </div>
  </div>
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

function checkIfUserIsAlive(){
  var  uerEmail='no';
     uerEmail='<?php     
    
     if (isset($profile_user_email_id)) {
    echo $profile_user_email_id;
        }
    
    ?>';
 
if (uerEmail) {
     setInterval(function () {
   
   
    $.ajax({
           type:'POST',
           url:"{{ route('check_live.post')}}",
           data:{'user_email_add':uerEmail},
          success:function(data){
            
               
              if(data=='true'){
               
       //    document.getElementById("liveStatus").src="logos/live.png";
        //   document.getElementById("liveStatusChat").src="logos/live.png";
         }else
         {

         //  document.getElementById("liveStatus").src="logos/notlive.png";
         //  document.getElementById("liveStatusChat").src="logos/notlive.png";
         }
         
  
     
    },error:function(xhr, status, error){ 
      //  alert(xhr.responseText);
    }
        });
   


    }, 8000);
}
    
    
}

function checkMessageCount(){
                  // var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                  //   messageBox.style.display='none';
                  //   const cloneMessageBox = messageBox.cloneNode(true);
                  //   messageBox.style.display='none';
                  //   var message_aPP1=document.getElementById("appendTextBox1");
                  //   message_aPP1.appendChild(cloneMessageBox);

                  //  var messageBox1=document.getElementById('messageAppendBoxMainPage_Send');
                  //   messageBox1.style.display='none';
                  //   const cloneMessageBox1 = messageBox.cloneNode(true);
                  //   cloneMessageBox1.style.display='none';
                  //   var message_aPP2=document.getElementById("appendTextBox2");
                  //   message_aPP2.appendChild(cloneMessageBox1);

                  //   var messageBox2=document.getElementById('messageAppendBoxMainPage_Send');
                  //   messageBox2.style.display='none';
                  //   const cloneMessageBox2 = messageBox.cloneNode(true);
                  //   cloneMessageBox2.style.display='none';
                  //   var message_aPP3=document.getElementById("appendTextBox3");
                  //   message_aPP3.appendChild(cloneMessageBox2);
     setInterval(function () {
        
     $.ajax({
           type:'POST',
           url:"{{ route('checkRecMessageCount.post')}}",
           data:{'urlLink':''},
           success:function(data){
         var isDialogOpen='false';
               var obj = JSON.parse(data);

               if(obj.newMessage=='true'){
             
          
                 
                  
                   if(chatDialogBox=="false" && chatOnInbox=="false"){
                    if(chat1==""){
                    
                            document.getElementById("sender1Imge").style.visibility='visible';
                          document.getElementById("sender1Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                          document.getElementById("sender1Name").innerHTML=obj.senderName;
                          document.getElementById("chat1Body").style.display='block';
                          document.getElementById("chat1Footer").style.display='block';
                          chat1=obj.sendEmailProfile;
                          senderEmail1=obj.sender_email_id; 
                       
                    }else if(chat1!=obj.sendEmailProfile ){
               
                        document.getElementById("sender2Imge").style.visibility='visible';
                        document.getElementById("sender2Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                        document.getElementById("sender2Name").innerHTML=obj.senderName;
                        document.getElementById("chat2Body").style.display='block';
                        document.getElementById("chat2Footer").style.display='block';
                        chat2=obj.sendEmailProfile;
                         senderEmail2=obj.sender_email_id; 
                      
                    }else if(chat1!=obj.sendEmailProfile && chat2!=obj.sendEmailProfile){
                        document.getElementById("sender3Imge").style.visibility='visible';
                        document.getElementById("sender3Imge").src="ProfileImages/Images/"+obj.sendEmailProfile;
                        document.getElementById("sender3Name").innerHTML=obj.senderName;
                        document.getElementById("chat3Body").style.display='block';
                        document.getElementById("chat3Footer").style.display='block';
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
                    var message_aPP="";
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
                     const  element1 = document.getElementById('userChatTab2');
                   element1.scrollTop = element1.scrollHeight;
                  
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
                     const element3 = document.getElementById('userChatTab3');
                     element3.scrollTop = element3.scrollHeight;
            
                    }
                    message_aPP.appendChild(cloneMessageBox);
           
      
                 
                  
                  
                   var sc=document.getElementById('MessageHistory1');
                    sc.scrollTop = sc.scrollHeight;
                    sc=document.getElementById('MessageHistory2');
                    sc.scrollTop = sc.scrollHeight;
                    sc=document.getElementById('MessageHistory1');
                    sc.scrollTop = sc.scrollHeight;
                    scrollToBottomAuto();
    
                 $('#ChatModel1').modal('show');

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



function deleteReadChatMail(senderEmail,textMessag){
 var sendDeleteCommand= setInterval(function () {
     $.ajax({
           type:'POST',
           url:"{{route('deleteReadedChat.post')}}",
           data:{'sender_email':senderEmail,'textMessage':textMessag},
           success:function(data){
               
                clearInterval(sendDeleteCommand);
               
           },error:function(xhr, status, error){ 
        
            }
        });
        
  },4000);    
}


 function CheckReplayBackFromUser(){
  var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                   messageBox.style.display='none';
                   const cloneMessageBox = messageBox.cloneNode(true);

                   message_aPP=document.getElementById("appendTextBox1");

                   message_aPP.appendChild(cloneMessageBox);
                   const element = document.getElementById('userChatTab');
                   element.scrollTop = element.scrollHeight;
                   messageBox.style.display='none';
   var  uerEmail='no';

 
     uerEmail='<?php     
    
     if (isset($profile_user_email_id)) {
     echo $profile_user_email_id;
         }
    
     ?>';

 if (uerEmail) {
      setInterval(function () {
console.log('calling.................');
   
     $.ajax({
           type:'POST',
           url:"{{ route('check_replay_back.post')}}",
           data:{'user_email_check':uerEmail},
           success:function(data){
        var obj = JSON.parse(data);

         if(obj.isFound=='true'){ 

              let ding = new Audio('sounds/MessageSound.wav');
            	ding.play();
             if(chatOnInbox=="false"){

              var message_aPP="";
                    document.getElementById('p_iamge').src=obj.profile_pic;
                    document.getElementById('p_text').innerText=obj.messageTxt;
                    document.getElementById('t_time').innerHTML='<?php echo date('h:i A');?>';
                    
                   var messageBox=document.getElementById('messageAppendBoxMainPage_Send');
                   messageBox.style.display='flex';
                   const cloneMessageBox = messageBox.cloneNode(true);

                   message_aPP=document.getElementById("appendTextBox1");

                   message_aPP.appendChild(cloneMessageBox);
                   const element = document.getElementById('userChatTab');
                   element.scrollTop = element.scrollHeight;
                   messageBox.style.display='none';





            //    var today = new Date();
            //    var h = today.getHours();
            //    var m = today.getMinutes();
            //    var timeStmp = document.createElement('div');
            //    //timeStmp.setAttribute("style","margin-left:130px;margin-top:0px;margin-bottom:0px;font-size: 10px");
            //     timeStmp.setAttribute("style","margin-left:0px;margin-top:10px;margin-bottom:0px;font-size: 14px;color:white;font-weight: bold;");
            //    var newNode = document.createElement('div');
            //    //newNode.setAttribute("style","background-color:#a7a2a1; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:0px;");
            //     newNode.setAttribute("style","background-color:#a7a2a1; color: white;border-radius: 10px; font-size: 16px;padding-left: 30px;padding-right:20px;margin-top:3px;margin-left:0px;");
            //    var imgsrc = document.createElement('img');
            //    imgsrc.src =obj.profile_pic;
            //    imgsrc.setAttribute("style","width:20px;height:20px;border-radius: 50%;margin-left:4px;margin-top:3px;margin-bottom:0px;float:left;");
            //  //  newNode.innerHTML ="<b style='color:green;'>"+obj.fullName+'</b>'+" : "+obj.messageTxt;
            //    //timeStmp.innerHTML =h+":"+m;
            //       timeStmp.innerHTML ="Time: "+h+":"+m;
            //            newNode.innerHTML ="<b style='color:white;margin-left:2px;'>"+obj.fullName+'</b>'+'<br>'+ '<label>'+obj.messageTxt+'</label>';
            //    newNode.style.width = '70%';
            //    var theDiv=document.getElementById("MessageHistory");
            //    theDiv.appendChild(imgsrc);
            //    newNode.appendChild(timeStmp);
            //    theDiv.appendChild(newNode);
            //    theDiv.scrollTop = theDiv.scrollHeight;
             }else if(chatOnInbox=="true"){
                
           document.getElementById('senderUserProfilePicSender').src=obj.profile_pic;
           document.getElementById('senderUserTextMessageSender').innerText=obj.messageTxt;
           document.getElementById('senderUserTextMessageSenderTime').innerText='<?php echo  date('Y-m-d H:i:s');?>';
           const  elem = document.getElementById('appendedTextBlockSender');
           elem.style.display='block';
           const  clonee = elem.cloneNode(true);
           document.getElementById('ChatDialogBox').appendChild(clonee);
           elem.style.display='none';

           const element = document.getElementById('scc');
            element.scrollTop = element.scrollHeight;
            


              
                 
                 
                 
                 
                 
                 
                 
                 
                 
                 
                 
                 
                 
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
    checkIfUserIsAlive();
    checkMessageCount();
    scrollToBottomAuto();
    CheckReplayBackFromUser();

    
};
</script>
</html>