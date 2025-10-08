<!DOCTYPE html>
<html>
<head>
  <title>Login with OTP</title>
</head>
<body>
  <h2>Login with OTP</h2>

  <div id="step1">
    <input type="text" id="phone" placeholder="Enter phone number"><br>
    <button onclick="sendOtp()">Send OTP</button>
  </div>

  <div id="step2" style="display:none;">
    <input type="text" id="otp" placeholder="Enter OTP"><br>
    <button onclick="verifyOtp()">Verify OTP</button>
  </div>

  <script>
    const BASE_URL = "http://127.0.0.1:8000/api";

    async function sendOtp() {
      const phone = document.getElementById('phone').value;
      if (!phone) return alert("Enter phone number");

      const formData = new FormData();
      formData.append('phone', phone);

      const res = await fetch(`${BASE_URL}/send-otp`, {
        method: 'POST',
        body: formData
      });

      const data = await res.json();
      if (data.status==200 ){
        alert("OTP sent to " + phone);
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
        localStorage.setItem('login_phone', phone);
      } else {
        alert("Failed to send OTP");
      }
    }

    async function verifyOtp() {
      const phone = localStorage.getItem('login_phone');
      const otp = document.getElementById('otp').value;

      if (!otp) return alert("Enter OTP");

      const formData = new FormData();
      formData.append('phone', phone);
      formData.append('otp', otp);

      const res = await fetch(`${BASE_URL}/verify-otp`, {
        method: 'POST',
        body: formData
      });

      const data = await res.json();
      if (data.status && data.access_token) {
        // alert(data.access_token);

        alert("Login successful!");
        localStorage.setItem('token', data.access_token);
        localStorage.setItem('user', JSON.stringify(data.user));
        window.location.href = "users.html"; // redirect to users page
      } else {
        alert("Invalid OTP");
      }
    }
  </script>
</body>
</html>
