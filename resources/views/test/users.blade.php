<!DOCTYPE html>
<html>
<head>
  <title>Users</title>
</head>
<body>
  <h2>Welcome, <span id="username"></span></h2>
  <h3>Online Users</h3>
  <ul id="userList"></ul>

  <!-- Incoming Call Modal -->
  <div id="callModal" style="display:none; background:#00000090; position:fixed; top:0; left:0; right:0; bottom:0;">
    <div style="background:white; margin:100px auto; padding:20px; width:300px; text-align:center;">
      <h3 id="callerName"></h3>
      <audio id="ringtone" src="ring.mp3" loop></audio><br>
      <button id="acceptCall">Accept</button>
      <button id="rejectCall">Reject</button>
    </div>
  </div>

  <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
  <script>
    const token = localStorage.getItem('token');
    // console.log(token);
    const user = JSON.parse(localStorage.getItem('user'));
    document.getElementById('username').textContent = user.name;
// alert(token);
    // Fetch all users
    async function loadUsers() {
      const res = await fetch('http://127.0.0.1:8000/api/users', {
        headers: {Authorization: `Bearer ${token}`}
      });
      const users = await res.json();
      const ul = document.getElementById('userList');
      ul.innerHTML = '';
      users.users.forEach(u => {
        if (u.id !== user.id) {
          const li = document.createElement('li');
          li.innerHTML = `${u.name} <button onclick="callUser(${u.id})">Call</button>`;
          ul.appendChild(li);
        }
      });
    }

    loadUsers();

    // Agora token + call request
    async function callUser(receiverId) {
      const channel = `call_${Date.now()}`;
      const uid = user.id;

      const res = await fetch(`http://127.0.0.1:8000/api/agora/token?channel=${channel}&uid=${uid}`);
      const agoraToken = await res.text();

      const callRes = await fetch('http://127.0.0.1:8000/api/video-call/request', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', Authorization: `Bearer ${token}`},
        body: JSON.stringify({
          receiver_id: receiverId,
          channel_name: channel,
          token: agoraToken
        })
      });

      const data = await callRes.json();
      if (data.success) {
        localStorage.setItem('call', JSON.stringify(data.call));
        location.href = "call";
      } else {
        alert("Call failed");
      }
    }

    // WebSocket connection
    const socket = io("http://127.0.0.1:6001");
    socket.on(`private-App.Models.User.${user.id}`, (e) => {
      const event = e.event;
      const call = e.data.call;
      if (event === "CallRequested") {
        document.getElementById('callerName').textContent = `Incoming call from ${call.caller_id}`;
        document.getElementById('callModal').style.display = 'block';
        document.getElementById('ringtone').play();

        document.getElementById('acceptCall').onclick = async () => {
          await respondCall(call.id, 'accepted');
          localStorage.setItem('call', JSON.stringify(call));
          location.href = "call";
        };
        document.getElementById('rejectCall').onclick = async () => {
          await respondCall(call.id, 'rejected');
          document.getElementById('callModal').style.display = 'none';
        };
      }
    });

    async function respondCall(id, response) {
      await fetch(`http://127.0.0.1:8000/api/video-call/respond/${id}`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json', Authorization: `Bearer ${token}`},
        body: JSON.stringify({response})
      });
    }
  </script>
</body>
</html>
