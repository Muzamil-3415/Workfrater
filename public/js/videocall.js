let APP_ID = "73e8edbdef7f4a6d81d4eae91be83a5f";
let token = null;
let uid = String(Math.floor(Math.random() * 10000));
let client;
let channel;
let isRecCall=false;
let channelName;


let localStream;
let remoteStream;
let peerConnection;
let videoCountWeb=1;
let videoCount = 1;
let localTracks = [];
let remoteUsers = {};




let localScreenTracks;
let sharingScreen = false;
let audioMuted=false;

let screenCaptureStream;
let isScreenIsShared=false;

let isWebCamOn=true;
let  audioPlay1 = new Audio('logos/ringing_tone.wav');

let init = async (type,screenType) => {
 if(type=='sender'){
    audioPlay1.play(); 
 }
   
client= AgoraRTC.createClient({mode:'rtc',codec:'vp8'}); 
await client.join(APP_ID,channelName,token,uid);

document.getElementById("video-call-btn").style.background="green";
document.getElementById("mic-btn").style.background="green";
    
client.on('user-published', handleUserPublished);


joinStream(screenType);

}

let audioCallerType;
let deviceNamee;
let initAudio= async (type,deviceName) => {
 if(type=='sender'){
    audioPlay1.play(); 
 }
audioCallerType=type;
deviceNamee=deviceName;
client= AgoraRTC.createClient({mode:'rtc',codec:'vp8'}); 
   
//client= AgoraRTC.createClient({mode:'rtc',codec:'vp8'}); 
await client.join(APP_ID,channelName,token,uid);
client.on('user-published', handleUserPublishedAudio);
client.on('user-left', handelAudioUserLeft);

joinStreamAudio();
//joinChannel(channelName, uid);
}



const joinChannel = async (channelName, userId) => {
  try {
    // Replace 'your_token' with the actual token or use null for testing purposes
 
    await client.join(APP_ID, channelName, token, uid);
    
    // Create and publish the local audio track
    const localAudioTrack = await AgoraRTC.createMicrophoneAudioTrack();
    await client.publish([localAudioTrack]);
    document.getElementById('connMessage').innerHTML="Connected";
    console.log('Joined channel successfully');
      
  } catch (error) {
    console.error('Error joining channel:', error);
  }
};


let joinStream = async (screenTyle) => {
    if(screenTyle=='desktop'){
        document.getElementById('rightFrameControll').style.display='none';
     }
    document.getElementById('RightPanelVideoFrame').style.display='block';

try{
    
    if(screenTyle=='desktop'){
    localTracks = await AgoraRTC.createMicrophoneAndCameraTracks({}, {encoderConfig:{
        width:{min:640, ideal:1920, max:1920},
        height:{min:480, ideal:1080, max:1080}
    }});
    }else{
      
          localTracks = await AgoraRTC.createMicrophoneAndCameraTracks({}, {encoderConfig:{
           width: { max: 640, ideal: 480, min: 320 },
           height: { max: 480, ideal: 360, min: 240 },
           frameRate: { max: 30, ideal: 15, min: 10 },
           bitrate: { max: 800, ideal: 500, min: 300 },
              
              
          }});
    }

    localTracks[1].play(document.getElementById("user-local"));
    await client.publish([localTracks[0], localTracks[1]]);
   }catch(error){
        alert('Your Machine Does not have Video Cam Connected');  
    
  }
  }
  
  

let joinStreamAudio = async () => {
try {
localTracks = await AgoraRTC.createMicrophoneAudioTrack();
 audioPlay1.pause();
 await client.publish(localTracks);
 if(audioCallerType=='rec'){
        if(deviceNamee=='mobile'){
              document.getElementById('connMessagemob1').innerHTML="Connected";   
           }else{
              document.getElementById('connMessage1').innerHTML="Connected";   
        }
    }
} catch (error) {
  alert('Your Machine Does not have Microphone Connected');
  
} finally {

}

}





let handleUserPublished = async (user, mediaType) => {
    document.getElementById('LeftPanelVideoFrame').style.display='block';
    document.getElementById('leftFrameControll').style.display='none';
    audioPlay1.pause();
    remoteUsers[user.uid] = user;
    await client.subscribe(user, mediaType);

         
                combinedStream1.addTrack(user.videoTrack.getMediaStreamTrack());
                combinedStream1.addTrack( user.audioTrack.getMediaStreamTrack());
                
                
    if(mediaType === 'video'){

        user.videoTrack.play(document.getElementById("user-remote"))
    }
    if(mediaType === 'audio'){
        user.audioTrack.play();
      
    }
}

let handleUserPublishedAudio = async (user, mediaType) => {

    if(audioCallerType=='sender'){
        if(deviceNamee=='mobile'){
              document.getElementById('connMessagemob').innerHTML="Connected";   
           }else{
              document.getElementById('connMessage').innerHTML="Connected";   
        }
      
    }else{
        if(deviceNamee=='mobile'){
              document.getElementById('connMessagemob1').innerHTML="Connected"; 
           }else{
              document.getElementById('connMessage1').innerHTML="Connected";   
        }
    }
    remoteUsers[user.uid] = user
    await client.subscribe(user, mediaType)
    audioPlay1.pause();
    user.audioTrack.play();
   
}



let handelAudioUserLeft = async() => {
   
    if(audioCallerType=='sender'){
        if(deviceNamee=='mobile'){
              document.getElementById('connMessagemob').innerHTML="Not Connected";   
           }else{
              document.getElementById('connMessage').innerHTML="Not Connected";   
        }
      
    }else{
        if(deviceNamee=='mobile'){
              document.getElementById('connMessagemob1').innerHTML="Not Connected"; 
           }else{
              document.getElementById('connMessage1').innerHTML="Not Connected";   
        }
    }
}



let shareScreen = async (e) => {

        document.getElementById("leftPanel").style.display='none';
        document.getElementById("callscontolls").style.transform = 'translate(8%, -50%)';
        document.getElementById("rightPanel").classList.remove("col-6");
        document.getElementById("rightPanel").classList.add("col-12"); 
        
    // document.getElementById("rightPanel").toggleClass('col-12');
    
    if(isScreenIsShared==true){
        return;
    }
    document.getElementById("user-local").remove();
    let player = `<div class="video-player" id="user-local" style="width:100%;height:100vh;"></div>`;
    document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
    localScreenTracks = await AgoraRTC.createScreenVideoTrack();
    localScreenTracks.play(document.getElementById("user-local"));
    await client.unpublish([localTracks[1]]);
    await client.publish([localScreenTracks]);
    isScreenIsShared=true;
    document.getElementById("camera-btn").style.background="green";
    document.getElementById("video-call-btn").style.background="#d4b1ee";
    
}




let shareVideo = async (e) => {
    if(isScreenIsShared==true){

    document.getElementById("camera-btn").style.background="#d4b1ee";
    document.getElementById("video-call-btn").style.background="green";
    isScreenIsShared=false;
    await client.unpublish([localScreenTracks]);
    document.getElementById("user-local").remove();

    let player = `<div class="video-player" id="user-local" style="width:100%;height:100vh;"></div>`;
    document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);

    localTracks[1].play(document.getElementById("user-local"));
    await client.publish([localTracks[1]]);
    document.getElementById("leftPanel").style.display='block';
    document.getElementById("callscontolls").style.transform = 'translate(-15%, -50%)';
    document.getElementById("rightPanel").classList.remove("col-12");
    document.getElementById("rightPanel").classList.add("col-6");
    
    }else if(isScreenIsShared==false){
        if(isWebCamOn==true){
       document.getElementById("user-local").remove();
       await client.unpublish([localTracks[1]]);
       isWebCamOn=false;
              document.getElementById("video-call-btn").style.background="#d4b1ee";
        }else{
           
            isWebCamOn=true;
          //  document.getElementById("user-local").remove();

            let player = `<div class="video-player" id="user-local" style="width:100%;height:100vh;"></div>`;
            document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
            document.getElementById("video-call-btn").style.background="green";
            localTracks[1].play(document.getElementById("user-local"));
            await client.publish([localTracks[1]]);
          }
    }

}

let shareVideoMobile = async (e) => {
    if(isWebCamOn==true){
       document.getElementById("user-local").remove();
       await client.unpublish([localTracks[1]]);
       isWebCamOn=false;
              document.getElementById("video-call-btn").style.background="#d4b1ee";
        }else{
            isWebCamOn=true;
            let player = `<div class="video-player" id="user-local" style="width:100%;height:50vh;"></div>`;
            document.getElementById('user-container-local').insertAdjacentHTML('beforeend', player);
            document.getElementById("video-call-btn").style.background="green";
            localTracks[1].play(document.getElementById("user-local"));
            await client.publish([localTracks[1]]);
     }
 
}



let closeConversation = async () => {
 document.getElementById("ringingTone").pause(); 

  for(let i = 0; localTracks.length > i; i++){
    localTracks[i].stop();
    localTracks[i].close();
    }
    if(localScreenTracks){
     await client.unpublish([localScreenTracks]);
     localScreenTracks.stop();
     localScreenTracks.close();
    }
    screenCaptureStream.getTracks().forEach(function(track) {
        track.stop();
    });
    await client.unpublish([localTracks[0], localTracks[1]]);
    isRecCall=false;
    $('#VideoCallDialog').modal('hide');

}

let closeConversationAudio = async () => {
    client.leave(() => {
    console.log('Left the channel');
  }, (err) => {
    console.error('Error leaving channel', err);
  });
}

let toggleAudio = async () => {
    // let audioTrack= localStream.getTracks().find(track => track.kind === 'audio');
    if(audioMuted==false){
        audioMuted=true;
        await localTracks[0].setMuted(true);
        document.getElementById("mic-btn").style.background="#d4b1ee";
    }else{
        audioMuted=false;
        await localTracks[0].setMuted(false);
        document.getElementById("mic-btn").style.background="green";
    }
}



let toggleAudioForAudioCall = async () => {
    // let audioTrack= localStream.getTracks().find(track => track.kind === 'audio');
    if(audioMuted==false){

        audioMuted=true;
        await localTracks.setMuted(true);
        document.getElementById("mic-btn").style.background="#fb2323 ";
    }else{

        audioMuted=false;
        await localTracks.setMuted(false);
        document.getElementById("mic-btn").style.background="green";
    }
}


window.onload = function() {
    document.getElementById('mic-btn').addEventListener('click',toggleAudio);
    document.getElementById('leave-btn').addEventListener('click',closeConversation);

}



