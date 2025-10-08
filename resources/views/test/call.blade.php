<!DOCTYPE html>
<html>
<head>
  <title>Video Call</title>
  <script src="https://download.agora.io/sdk/release/AgoraRTC_N.js"></script>
</head>
<body>
  <h2>Video Call</h2>
  <div id="local"></div>
  <div id="remote"></div>
  <button id="endCall">End Call</button>

  <script>
    const user = JSON.parse(localStorage.getItem('user'));
    const call = JSON.parse(localStorage.getItem('call'));
    const APP_ID = "0fcba897d0c04675b4fe917642e0914d";
    const token = call.token;
    const channel = call.channel_name;

    const client = AgoraRTC.createClient({mode: "rtc", codec: "vp8"});
    let localTrack;

    async function startCall() {
      await client.join(APP_ID, channel, token, user.id);
      localTrack = await AgoraRTC.createMicrophoneAndCameraTracks();
      localTrack[1].play("local");
      await client.publish(localTrack);
      client.on("user-published", async (user, mediaType) => {
        await client.subscribe(user, mediaType);
        if (mediaType === "video") {
          const remotePlayer = document.createElement("div");
          remotePlayer.id = user.uid;
          document.getElementById("remote").append(remotePlayer);
          user.videoTrack.play(remotePlayer);
        }
      });
    }

    startCall();

    document.getElementById("endCall").onclick = async () => {
      await fetch(`http://127.0.0.1:8000/api/video-call/end/${call.id}`, {
        headers: {Authorization: `Bearer ${localStorage.getItem('token')}`}
      });
      localTrack[0].close();
      localTrack[1].close();
      client.leave();
      location.href = "users.html";
    };
  </script>
</body>
</html>
