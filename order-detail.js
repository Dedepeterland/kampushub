const params = new URLSearchParams(window.location.search);
const id = params.get("id");

async function loadOrder() {
  const res = await fetch(`/api/orders/me?role=buyer`);
  const data = await res.json();
  const order = data.data.find(o => o.id == id);

  if (!order) return;

  document.getElementById("order").innerHTML = `
    <div class="card">
      <h3>Order #${order.id}</h3>
      <p>Status: <b>${order.status}</b></p>
      <p>Total: Rp ${order.totalAmount}</p>
      <p>Waktu Order: ${order.createdAt}</p>
      <p>Estimasi: ${order.estimateTime || "Belum ditentukan"}</p>
      <p>Bukti Bayar: ${order.buktiBayar ? "Sudah diupload" : "Belum ada"}</p>
    </div>
  `;

  loadChat(order);
}

function loadChat(order) {
  const box = document.getElementById("chatBox");
  box.innerHTML = "";

  order.chat.forEach(c => {
    const div = document.createElement("div");
    div.className = "card";
    div.innerHTML = `<b>${c.sender}:</b> ${c.message}`;
    box.appendChild(div);
  });
}

async function uploadBukti() {
  const file = document.getElementById("buktiInput").files[0];
  if (!file) return alert("Pilih file dulu");

  const reader = new FileReader();
  reader.onload = async () => {
    await fetch(`/api/order/${id}/bukti?role=buyer`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ bukti: reader.result })
    });
    alert("Bukti diupload");
    loadOrder();
  };
  reader.readAsDataURL(file);
}

async function loadChatOnly() {
  const res = await fetch(`/api/orders/me?role=buyer`);
  const data = await res.json();

  const order = data.data.find(o => o.id == id);
  if (!order) return;

  const box = document.getElementById("chatBox");
  box.innerHTML = "";

  order.chat.forEach(c => {
    const div = document.createElement("div");
    div.className = "chat-bubble " + 
      (c.sender === "buyer" ? "chat-me" : "chat-other");

    div.innerHTML = `
      ${c.message}
      <div style="font-size:11px; opacity:0.7; margin-top:4px;">
        ${new Date(c.time).toLocaleTimeString()}
      </div>
    `;

    box.appendChild(div);
  });

  box.scrollTop = box.scrollHeight;
}

async function sendChat() {
  const msg = document.getElementById("chatInput").value.trim();
  if (!msg) return;

  await fetch(`/api/order/${id}/chat?role=buyer`, {
    method: "POST",
    headers: { "Content-Type":"application/json" },
    body: JSON.stringify({
      sender: "buyer",
      message: msg
    })
  });

  document.getElementById("chatInput").value = "";
  loadChatOnly();
}


loadOrder();
setInterval(loadChatOnly, 3000);
