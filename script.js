function updateBadge() {
    let cart = JSON.parse(localStorage.getItem('cheeky_cart')) || [];
    const total = cart.reduce((acc, item) => acc + item.qty, 0);
    document.querySelectorAll('#cart-count-badge').forEach(b => {
        b.innerText = total;
        b.style.display = total > 0 ? "block" : "none";
    });
}

function addToCart(id, name, price, img) {
    const selected = document.querySelector('input[name="opt"]:checked');
    if (!selected) { alert("Pilih opsi ukuran/warna dulu!"); return; }

    let cart = JSON.parse(localStorage.getItem('cheeky_cart')) || [];
    const idx = cart.findIndex(i => i.id === id && i.opt === selected.value);
    
    if (idx !== -1) { cart[idx].qty += 1; } 
    else { cart.push({ id, name, price, img, opt: selected.value, qty: 1 }); }
    
    localStorage.setItem('cheeky_cart', JSON.stringify(cart));
    updateBadge();
    alert(name + " berhasil masuk keranjang!");
}

document.addEventListener('DOMContentLoaded', updateBadge);