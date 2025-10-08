<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Video Call</title>
<script src="https://download.agora.io/sdk/release/AgoraRTC_N.js"></script>
<style>
  body{ font-family: Arial; }
  #liveList button { margin:5px; padding:5px 10px; cursor:pointer; }
  #incomingCall, #callingUser, #videoCall { display:none; border:1px solid #ccc; padding:10px; margin:10px; background:#f9f9f9; }
  #localStream, #remoteStream { width:320px; height:240px; background:#000; margin:10px 5px; display:inline-block; }
</style>
</head>
<body>

<h2>Online Users</h2>
<div id="liveList">Loading...</div>

<!-- Incoming call -->
<div id="incomingCall">
  <p id="incomingText"></p>
  <button id="acceptCall">Accept</button>
  <button id="rejectCall">Reject</button>
</div>

<!-- Outgoing call -->
<div id="callingUser">
  <p id="callingText"></p>
  <button id="cancelCall">Cancel</button>
</div>

<!-- Video call -->
<div id="videoCall">
  <h3 id="callWith"></h3>
  <div id="localStream"></div>
  <div id="remoteStream"></div>
  <button id="endCallBtn">End Call</button>
</div>

<!-- Audio -->
<audio id="ringTone" loop>
  <source src="../assets/ring/request.mp3" type="audio/mpeg">
</audio>
<audio id="responseTone" loop>
  <source src="../assets/ring/response.mp3" type="audio/mpeg">
</audio>

<script>
const userId = 1; // your user id
const username = "pawan"; // your username

let ws = new WebSocket("ws://127.0.0.1:8086");
let liveUsers = [];
let currentCall = null;
let client, localTracks;

// DOM
const liveList = document.getElementById('liveList');
const incomingCallDiv = document.getElementById('incomingCall');
const incomingText = document.getElementById('incomingText');
const acceptBtn = document.getElementById('acceptCall');
const rejectBtn = document.getElementById('rejectCall');
const callingDiv = document.getElementById('callingUser');
const callingText = document.getElementById('callingText');
const cancelBtn = document.getElementById('cancelCall');
const videoCallDiv = document.getElementById('videoCall');
const callWithText = document.getElementById('callWith');
const localStreamDiv = document.getElementById('localStream');
const remoteStreamDiv = document.getElementById('remoteStream');
const endCallBtn = document.getElementById('endCallBtn');
const ringTone = document.getElementById('ringTone');
const responseTone = document.getElementById('responseTone');

let userInteracted=false;
document.addEventListener('click',()=>{userInteracted=true;},{once:true});
function safePlay(audio){ if(userInteracted) audio.play().catch(()=>{}); }
function safePause(audio){ audio.pause(); audio.currentTime=0; }

// WebSocket identify
ws.onopen = ()=>{ ws.send(JSON.stringify({type:'identify', userId})); };

// WebSocket messages
ws.onmessage = async e=>{
    const data = JSON.parse(e.data);

    // Online users
    if(data.type==='online_users'){
        liveUsers = data.users.filter(u=>u.id!==userId).map(u=>({user_id:u.id, username:u.nickname}));
        renderLiveUsers();
    }

    // Incoming call
    if(data.type==='incoming_call'){
        currentCall = {fromUserId:data.fromUserId, fromUser:data.fromUser, channel:data.channel};
        incomingText.textContent = `${data.fromUser} is calling...`;
        incomingCallDiv.style.display='block';
        safePlay(ringTone);
    }

    // Call response
    if(data.type==='call_response'){
        callingDiv.style.display='none';
        safePause(responseTone);
        if(data.response==='accepted'){
            await startAgora(true, currentCall.channel, currentCall.fromUser);
        } else {
            alert(`${data.fromUser} rejected your call`);
        }
    }

    // Call ended
    if(data.type==='call_ended'){
        endAgoraCall();
        alert('Call ended');
    }

    // User online/offline updates
    if(data.type==='user_status'){
        const u = data.user;
        if(data.status==='online'){
            if(!liveUsers.find(x=>x.user_id===u.id)) liveUsers.push({user_id:u.id, username:u.nickname});
        } else {
            liveUsers = liveUsers.filter(x=>x.user_id!==u.id);
        }
        renderLiveUsers();
    }
};

// Render live users
function renderLiveUsers(){
    liveList.innerHTML='';
    if(liveUsers.length===0){ liveList.textContent='No live users'; return; }
    liveUsers.forEach(u=>{
        const btn=document.createElement('button');
        btn.textContent = u.username+' 📞';
        btn.onclick = ()=> sendCallRequest(u.user_id, u.username);
        liveList.appendChild(btn);
    });
}

// Outgoing call
function sendCallRequest(toUserId, toUsername){
    currentCall={toUser:toUserId, fromUserId:userId, channel:'channel_'+userId+'_'+toUserId, callWith:toUsername};
    callingDiv.style.display='block';
    callingText.textContent=`Calling ${toUsername}...`;
    safePlay(responseTone);

    ws.send(JSON.stringify({
        type:'call_request',
        toUser:toUserId,
        fromUserId:userId,
        fromUser:username,
        channel: currentCall.channel,
        token:'demoToken'
    }));
}

// Accept / Reject
acceptBtn.onclick = async ()=>{
    safePause(ringTone);
    ws.send(JSON.stringify({
        type:'call_response',
        toUser: currentCall.fromUserId,
        fromUserId: userId,
        response:'accepted',
        channel: currentCall.channel
    }));
    incomingCallDiv.style.display='none';
    await startAgora(false, currentCall.channel, currentCall.fromUser);
};

rejectBtn.onclick = ()=>{
    safePause(ringTone);
    ws.send(JSON.stringify({
        type:'call_response',
        toUser: currentCall.fromUserId,
        fromUserId: userId,
        response:'rejected',
        channel: currentCall.channel
    }));
    incomingCallDiv.style.display='none';
};

// Cancel outgoing
cancelBtn.onclick = ()=>{
    safePause(responseTone);
    callingDiv.style.display='none';
    if(currentCall) ws.send(JSON.stringify({type:'end_call', toUser:currentCall.toUser}));
};

// End call
endCallBtn.onclick = ()=>{
    ws.send(JSON.stringify({type:'end_call', toUser:currentCall.toUser}));
    endAgoraCall();
};

// Start Agora
async function startAgora(isCaller, channel, otherUser){
    callWithText.textContent = `Call with: ${otherUser}`;
    const APP_ID='0fcba897d0c04675b4fe917642e0914d'; // replace
    const TOKEN=await fetch(`/api/agora/token?channel=${channel}&uid=${userId}`).then(r=>r.json()).then(d=>d.token);

    client = AgoraRTC.createClient({mode:'rtc', codec:'vp8'});
    await client.join(APP_ID, channel, TOKEN, userId);

    localTracks = await AgoraRTC.createMicrophoneAndCameraTracks();
    localTracks[1].play(localStreamDiv);
    await client.publish(localTracks);

    client.on('user-published', async (user, mediaType)=>{
        await client.subscribe(user, mediaType);
        if(mediaType==='video') user.videoTrack.play(remoteStreamDiv);
        if(mediaType==='audio') user.audioTrack.play();
    });

    videoCallDiv.style.display='block';
    callingDiv.style.display='none';
}

function endAgoraCall(){
    if(localTracks){ localTracks.forEach(t=>t.close()); localTracks=null; }
    if(client){ client.leave(); client=null; }
    videoCallDiv.style.display='none';
    callingDiv.style.display='none';
    incomingCallDiv.style.display='none';
}
</script>
</body>
</html>
