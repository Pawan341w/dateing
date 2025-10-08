// agora.js
let client;
let localTracks = [];
let remoteUsers = {};

async function startCall() {
  const channel = "rwe";
  const uid = Math.floor(Math.random() * 100000);

  const tokenResponse = await fetch(`http://127.0.0.1:8000/api/agora/token?channel=${channel}&uid=${uid}`, {
    headers: {
      "Authorization": "Bearer " + getToken(),
      "Accept": "application/json"
    }
  });

  const tokenData = await tokenResponse.json();
  if (!tokenData.status) {
    alert("Failed to fetch Agora token: " + tokenData.message);
    return;
  }

  const token = tokenData.data.token;

  client = AgoraRTC.createClient({ mode: "rtc", codec: "vp8" });

  await client.join(AGORA_APP_ID, channel, token, uid);

  localTracks = await AgoraRTC.createMicrophoneAndCameraTracks();

  const localPlayer = document.createElement("div");
  localPlayer.id = `player-${uid}`;
  localPlayer.style.width = "45%";
  localPlayer.style.borderRadius = "10px";
  document.getElementById("local-player").append(localPlayer);
  localTracks[1].play(localPlayer);

  await client.publish(localTracks);
  console.log("📡 Published local stream successfully!");

  client.on("user-published", async (user, mediaType) => {
    await client.subscribe(user, mediaType);
    console.log("Subscribed to user:", user.uid);

    if (mediaType === "video") {
      const remotePlayer = document.createElement("div");
      remotePlayer.id = `player-${user.uid}`;
      remotePlayer.style.width = "45%";
      remotePlayer.style.borderRadius = "10px";
      document.getElementById("remote-player").append(remotePlayer);
      user.videoTrack.play(remotePlayer);
    }

    if (mediaType === "audio") {
      user.audioTrack.play();
    }
  });
  client.on("user-unpublished", user => {
    const player = document.getElementById(`player-${user.uid}`);
    if (player) player.remove();
  });
}

async function endCall() {
  if (localTracks.length) {
    localTracks.forEach(track => track.stop() && track.close());
  }
  if (client) {
    await client.leave();
  }
  document.getElementById("local-player").innerHTML = "";
  document.getElementById("remote-player").innerHTML = "";
  alert("Call ended");
}
