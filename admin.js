var API = "admin.php";

function $(id) { return document.getElementById(id); }

function mask(s) { return "\u2022".repeat(Math.min(s.length, 12)); }

async function post(action, extra) {
  var fd = new FormData();
  fd.append("action", action);
  if (extra) {
    Object.keys(extra).forEach(function (k) { fd.append(k, extra[k]); });
  }
  var res = await fetch(API, { method: "POST", body: fd });
  return res.json();
}

function showGate(msg) {
  $("gate").hidden = false;
  $("panel").hidden = true;
  $("gateErr").textContent = msg || "";
}

function showPanel() {
  $("gate").hidden = true;
  $("panel").hidden = false;
  load();
}

async function load() {
  var data;
  try {
    var res = await fetch(API + "?action=list");
    if (res.status === 401) return showGate("Session khatam, dobara login karo.");
    data = await res.json();
  } catch (e) {
    return;
  }
  if (!data.ok) return;

  var items = data.items || [];
  var body = $("tbody");
  body.innerHTML = "";
  $("count").textContent = items.length;
  $("empty").classList.toggle("hide", items.length > 0);

  items.forEach(function (item, i) {
    var tr = document.createElement("tr");

    var td1 = document.createElement("td");
    td1.className = "muted";
    td1.textContent = items.length - i;

    var td2 = document.createElement("td");
    td2.className = "mono";
    td2.textContent = item.username || "-";

    var td3 = document.createElement("td");
    var row = document.createElement("div");
    row.className = "rowpw";
    var pw = document.createElement("span");
    pw.className = "mono";
    var real = item.password || "";
    pw.textContent = mask(real);
    var eye = document.createElement("button");
    eye.className = "eye";
    eye.textContent = "show";
    eye.onclick = function () {
      var hidden = pw.textContent.charAt(0) === "\u2022";
      pw.textContent = hidden ? real : mask(real);
      eye.textContent = hidden ? "hide" : "show";
    };
    row.appendChild(pw);
    row.appendChild(eye);
    td3.appendChild(row);

    var td4 = document.createElement("td");
    td4.className = "muted";
    td4.textContent = item.time || "-";

    var td5 = document.createElement("td");
    td5.className = "muted mono";
    td5.textContent = item.ip || "-";

    var td6 = document.createElement("td");
    var del = document.createElement("button");
    del.className = "del";
    del.textContent = "delete";
    del.onclick = async function () {
      await post("delete", { id: item.id });
      load();
    };
    td6.appendChild(del);

    [td1, td2, td3, td4, td5, td6].forEach(function (td) { tr.appendChild(td); });
    body.appendChild(tr);
  });
}

$("adminLoginBtn").onclick = async function () {
  var p = $("adminPass").value;
  if (!p) { $("gateErr").textContent = "Password daalo"; return; }
  var data = await post("login", { password: p });
  if (data.ok) { $("adminPass").value = ""; showPanel(); }
  else { $("gateErr").textContent = data.message || "Password galat hai"; }
};

$("adminPass").addEventListener("keydown", function (e) {
  if (e.key === "Enter") $("adminLoginBtn").click();
});

$("refreshBtn").onclick = load;

$("clearAll").onclick = async function () {
  await post("clear");
  load();
};

$("logoutBtn").onclick = async function () {
  await post("logout");
  showGate("");
};

// page khulte hi list try karo (session ho to seedha panel)
(async function () {
  try {
    var res = await fetch(API + "?action=list");
    if (res.status === 401) return showGate("");
    var data = await res.json();
    if (data.ok) showPanel();
    else showGate("");
  } catch (e) {
    showGate("");
  }
})();