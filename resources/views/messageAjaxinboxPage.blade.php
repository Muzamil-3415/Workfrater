
<html lang="en">
<head>

</head>
<body>
<audio controls preload="auto" id="playMessageSound"  style="display:none;">
     <source src="sounds/MessageSound.wav" type="audio/wav">

  </audio>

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
    console.log('Setting live Status........................');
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



 function CheckReplayBackFromUser(){

   var  uerEmail='no';

 
     uerEmail='<?php     
    
     if (isset($profile_user_email_id)) {
     echo $profile_user_email_id;
         }
    
     ?>';

 if (uerEmail) {
      setInterval(function () {
console.log('Chcking Message for inbox page...........');
   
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


             }else if(chatOnInbox=="true"){
                
           document.getElementById('senderUserProfilePicSender').src=obj.profile_pic;
           document.getElementById('senderUserTextMessageSender').innerText=obj.messageTxt;
           document.getElementById('senderUserTextMessageSenderTime').innerText='<?php echo  date('h:i A');?>';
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
scrollToBottomAuto();
CheckReplayBackFromUser();
checkVideoCallLink();
if(displayMessageDialgo=='true'){
    document.getElementById('messageSendingFrame').style.display='block';
}

    
};
</script>
</html>