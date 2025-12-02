// Ambil user ID buyer
const buyerId = localStorage.getItem("userId");

// =======================
// LOAD PROFIL BUYER
// =======================
function loadProfile() {
  const saved = JSON.parse(localStorage.getItem("buyerProfile") || "{}");

  document.getElementById("buyerName").value = saved.name || "";
  document.getElementById("buyerEmail").value = saved.email || "";
  document.getElementById("buyerPhone").value = saved.phone || "";
  document.getElementById("buyerFaculty").value = saved.faculty || "";

  if (saved.photo) {
    document.getElementById("buyerPhoto").src = saved.photo;
  }
}

// =======================
// SIMPAN PROFIL
// =======================
function saveProfile() {
  const photoInput = document.getElementById("buyerPhotoInput").files[0];

  if (photoInput) {
    const reader = new FileReader();
    reader.onload = () => {
      saveProfileData(reader.result);
    };
    reader.readAsDataURL(photoInput);
  } else {
    saveProfileData(null);
  }
}

function saveProfileData(base64Photo) {
  let profile = JSON.parse(localStorage.getItem("buyerProfile") || "{}");

  profile.name = document.getElementById("buyerName").value;
  profile.email = document.getElementById("buyerEmail").value;
  profile.phone = document.getElementById("buyerPhone").value;
  profile.faculty = document.getElementById("buyerFaculty").value;

  if (base64Photo) profile.photo = base64Photo;

  localStorage.setItem("buyerProfile", JSON.stringify(profile));

  showToast("Profil berhasil disimpan!");
}

// =======================
// RIWAYAT ORDER BUYER
// =======================
async function loadHistory() {
  const res = await fetch(`/api/orders/me?role=buyer`);
  const data = await res.json();

  const list = document.getElementById("historyList");
  list.innerHTML = "";

  if (!data.success || data.data.length === 0) {
    list.innerHTML = "<p>Belum ada riwayat pembelian.</p>";
    return;
  }

  data.data.forEach(o => {
    const div = document.createElement("div");
    div.className = "card reveal";
    div.style.cursor = "pointer";
    div.onclick = () => window.location.href = "/order-detail.html?id=" + o.id;

    div.innerHTML = `
      <h3>Order #${o.id}</h3>
      <p>Total: Rp ${o.totalAmount}</p>
      <p>Status: ${o.status}</p>
      <p class="small">${o.createdAt}</p>
    `;

    list.appendChild(div);
  });

  revealOnScroll();
}

// JALANKAN
loadProfile();
loadHistory();
