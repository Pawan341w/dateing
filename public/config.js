// config.js
const BASE_URL = "http://127.0.0.1:8000/api";
const AGORA_APP_ID = "YOUR_AGORA_APP_ID"; // 🔹 Replace with your Agora App ID

function getToken() {
  return localStorage.getItem("token");
}

function getUser() {
  return localStorage.getItem("username");
}

function saveLogin(token, username) {
  localStorage.setItem("token", token);
  localStorage.setItem("username", username);
}
