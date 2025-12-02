const navbar = document.getElementById("navbar");
let role = localStorage.getItem("role");

// Jika role tidak valid → reset
const validRoles = ["buyer", "seller", "admin"];
if (!validRoles.includes(role)) {
  role = null;
  localStorage.removeItem("role");
}

let html = `
<nav class="nav">
  <div class="nav-left">
    <a href="/index.html" class="logo"><b>KampusHub</b></a>
  </div>

  <div class="nav-right">
`;

if (!role) {
  html += `
    <a href="/index.html">Home</a>
    <a href="/buyer-products.html">Produk</a>
    <a href="/kategori.html">Kategori</a>
  <a href="/auth-buyer.html">Buyer</a>
    <a href="/auth-seller.html">Seller</a>
  `;
}

if (role === "buyer") {
  html += `
    <a href="/index.html">Home</a>
    <a href="/buyer-products.html">Produk</a>
    <a href="/kategori.html">Kategori</a>
    <a href="/buyer-cart.html">Keranjang</a>
    <a href="/buyer-orders.html">Order Saya</a>
    <a href="/buyer-profile.html">Profil</a>
    <span class="logout" onclick="logout()">Logout</span>
  `;
}

if (role === "seller") {
  html += `
    <a href="/seller-dashboard.html">Dashboard</a>
    <a href="/seller-products.html">Produk Saya</a>
    <a href="/seller-orders.html">Order Masuk</a>
    <span class="logout" onclick="logout()">Logout</span>
  `;
}

if (role === "admin") {
  html += `
    <a href="/super-admin-1029-dashboard.html">Dashboard</a>
    <a href="/admin-seller-list.html">Penjual</a>
    <a href="/admin-seller-codes.html">Kode Penjual</a>
    <span class="logout" onclick="logout()">Logout</span>
  `;
}

html += `
  </div>
</nav>
`;

navbar.innerHTML = html;

function logout() {
  localStorage.clear();
  window.location.href = "/index.html";
}
