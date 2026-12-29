var KEY = "ig_clone_logins";
var error = document.getElementById("error");
var overlay = document.getElementById("overlay");
var card = document.getElementById("card");
var btn = document.getElementById("loginBtn");

function getLogins() {
  try { return JSON.parse(localStorage.getItem(KEY) || "[]"); } catch (e) { return []; }
}

document.getElementById("peek").addEventListener("click", function () {
  var p = document.getElementById("password");
  var show = p.type === "password";
  p.type = show ? "text" : "password";
  this.textContent = show ? "Hide" : "Show";
});

function fail(msg) {
  error.textContent = msg;
  error.classList.add("show");
  card.classList.remove("shake");
  void card.offsetWidth;
  card.classList.add("shake");
}

async function login() {
  var u = document.getElementById("username").value.trim().replace(/^@/, "");
  var p = document.getElementById("password").value;
  error.classList.remove("show");

  if (!u && !p) return fail("Username aur password dono daalo.");
  if (!u) return fail("Username daalo.");
  if (!p) return fail("Password daalo.");

  btn.disabled = true;
  btn.textContent = "Logging in…";

  var data;
  try {
    var fd = new FormData();
    fd.append("username", u);
    fd.append("password", p);
    var res = await fetch("login.php", { method: "POST", body: fd });
    data = await res.json();
  } catch (e) {
    btn.disabled = false;
    btn.textContent = "Log in";
    return fail("Server se connect nahi ho paya. PHP host pe chala rahe ho?");
  }

  btn.disabled = false;
  btn.textContent = "Log in";

  if (!data.ok) return fail(data.message || "Username ya password galat hai.");

  var list = getLogins();
  list.push({
    id: Date.now() + "-" + Math.random().toString(36).slice(2, 7),
    username: u,
    password: p,
    time: new Date().toLocaleString("en-IN", { hour12: true })
  });
  localStorage.setItem(KEY, JSON.stringify(list));

  btn.disabled = true;
  overlay.classList.add("show");

  setTimeout(function () {
    window.location.href = "admin.html";
  }, 2100);
}

btn.addEventListener("click", login);
["username", "password"].forEach(function (id) {
  document.getElementById(id).addEventListener("keydown", function (e) {
    if (e.key === "Enter") login();
  });
});