function loadCart() {
  const cart = JSON.parse(localStorage.getItem("cart") || "[]");
  const list = document.getElementById("cart-list");

  list.innerHTML = "";

  if (cart.length === 0) {
    list.innerHTML = "<p>Keranjang kosong.</p>";
    document.getElementById("totalHarga").textContent = "Rp 0";
    return;
  }

  let total = 0;

  cart.forEach((item, index) => {
    const div = document.createElement("div");
    div.className = "card reveal";

    div.innerHTML = `
      <img src="${item.imageUrl}" style="width:120px; height:120px; object-fit:cover; border-radius:10px;">
      <h3>${item.name}</h3>
      <p>Harga: Rp ${item.price}</p>
      <p>Jumlah: ${item.qty}</p>
      <button class="btn btn-danger" onclick="hapusItem(${index})">Hapus</button>
    `;

    list.appendChild(div);

    total += item.price * item.qty;
  });

  document.getElementById("totalHarga").textContent = "Rp " + total;
}

function hapusItem(i) {
  let cart = JSON.parse(localStorage.getItem("cart") || "[]");
  cart.splice(i, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  loadCart();
}

async function checkout() {
  const cart = JSON.parse(localStorage.getItem("cart") || "[]");

  if (cart.length === 0) {
    alert("Keranjang masih kosong");
    return;
  }

  for (let item of cart) {
    await fetch("/api/orders?role=buyer", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        productId: item.productId,
        quantity: item.qty
      })
    });
  }

  localStorage.removeItem("cart");

  alert("Checkout berhasil! Pesanan kamu sudah masuk.");
  window.location.href = "/buyer-orders.html";
}

loadCart();
