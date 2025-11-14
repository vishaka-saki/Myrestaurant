<!Doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $menu['restaurantName'] ?? 'Restaurant Menu' }} — MyRestaurant</title>

  <!-- Bootstrap (kept for quick use) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{--muted:#6b7280;--accent1:#ff8a65;--accent2:#ffb86b}
    body{font-family:Inter,system-ui,Arial;background:linear-gradient(180deg,#f7fafc,#ffffff);color:#091224}
    header{display:flex;gap:16px;align-items:center;padding:20px 0}
    .brand{display:flex;gap:12px;align-items:center}
    .brand .logo{width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--accent1),var(--accent2));display:flex;align-items:center;justify-content:center;color:white;font-weight:800}
    .hero-title{margin:0}
    .hero-sub{color:var(--muted);margin:0}

    .menu-wrap{display:grid;grid-template-columns:1fr 340px;gap:28px;align-items:start}
    @media(max-width:992px){.menu-wrap{grid-template-columns:1fr}}

    .filters-row{display:flex;gap:8px;align-items:center;margin-bottom:12px}
    .dish-card{border-radius:12px;border:1px solid #eef2f7;background:white;overflow:hidden;transition:transform .18s ease,box-shadow .18s ease}
    .dish-card:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(13,38,63,0.06)}
    .dish-media{height:160px;object-fit:cover;width:100%}
    .card-body{padding:12px}

    .price-tag{background:linear-gradient(90deg,var(--accent2),var(--accent1));color:white;padding:6px 10px;border-radius:12px;font-weight:700}
    .diet{font-weight:700;padding:6px 8px;border-radius:8px;border:1px solid #eef2f7}

    aside.card{border-radius:12px;padding:16px}
    .cart-empty{color:var(--muted)}

    footer{margin-top:36px;padding:28px 0;text-align:center;color:var(--muted)}
  </style>
</head>
<body>

<div class="container py-4">
  <header>
    <div class="brand">
      <div class="logo">QR</div>
      <div>
        <h2 class="hero-title">{{ $menu['restaurantName'] ?? 'Restaurant Menu' }}</h2>
        <small class="hero-sub">{{ $menu['restaurantName'] ? 'Explore the signature dishes' : 'Explore our special dishes' }}</small>
      </div>
    </div>

    <div class="ms-auto d-none d-md-block">
      <a href="{{ route('restaurants') }}" class="btn btn-outline-secondary">← Back to restaurants</a>
    </div>
  </header>

  <div class="menu-wrap">
    <main>
      <div class="filters-row">
        <input id="searchDish" class="form-control" placeholder="Search dishes, e.g. biryani, spicy...">
        <select id="dietFilter" class="form-select" style="max-width:160px">
          <option value="">All</option>
          <option value="veg">Veg</option>
          <option value="nonveg">Non-veg</option>
        </select>
        <select id="spiceFilter" class="form-select" style="max-width:160px">
          <option value="">Any spice</option>
          <option value="Low">Low</option>
          <option value="Medium">Medium</option>
          <option value="High">High</option>
        </select>
      </div>

      <section id="menuGrid" class="row g-3">
        @php
          // support both structures: $menu['data'] (your latest blade) or $menu array of items
          $items = [];
          if(isset($menu['data']) && is_array($menu['data'])){
              $items = $menu['data'];
          } elseif(is_array($menu) && count($menu) && isset($menu[0])){
              $items = $menu;
          }
        @endphp

        @if(count($items) === 0)
          <div class="col-12 text-center py-6">
            <img src="https://cdn.jsdelivr.net/gh/tabler/tabler-icons/icons/no-data.svg" style="width:120px;opacity:.7" alt="no-data">
            <h4 class="mt-3">No menu items found</h4>
            <p class="text-muted">Try another restaurant or come back later.</p>
          </div>
        @endif

        @foreach($items as $item)
          <div class="col-sm-6 col-md-4">
            <div class="dish-card">
              <img src="{{ $item['image'] ?? 'https://via.placeholder.com/800x450?text=No+Image' }}" class="dish-media" alt="{{ $item['name'] ?? 'Dish' }}">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h5 style="margin:0">{{ $item['name'] ?? 'Untitled' }}</h5>
                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($item['description'] ?? 'No description', 80) }}</div>
                  </div>
                  <div class="text-end">
                    <div class="price-tag">₹{{ $item['price'] ?? '0' }}</div>
                    <div class="small text-muted" style="margin-top:6px">{{ $item['currency'] ?? 'INR' }}</div>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                  <div class="d-flex gap-2 align-items-center">
                    <div class="diet">{{ ($item['isVeg'] ?? false) ? '🥦 Veg' : '🍖 Non-veg' }}</div>
                    <div class="small text-muted">🌶 {{ $item['spiceLevel'] ?? 'Medium' }}</div>
                  </div>
                  <div>
                    <button class="btn btn-sm btn-outline-secondary btn-add" data-name="{{ $item['name'] ?? '' }}" data-price="{{ $item['price'] ?? 0 }}">Add</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </section>
    </main>

    <aside class="card">
      <h5>Your Order</h5>
      <div id="cartList" class="mt-3">
        <div class="cart-empty">No items yet</div>
      </div>

      <div class="mt-3 d-flex justify-content-between align-items-center">
        <strong>Total</strong>
        <strong id="cartTotal">₹0</strong>
      </div>

      <div class="mt-3">
        <button id="checkoutBtn" class="btn btn-success w-100" disabled>Checkout</button>
      </div>

      <small class="d-block mt-2 text-muted">Demo cart stores items locally. Integrate backend to persist orders.</small>
    </aside>
  </div>

  <footer>
    <p>© {{ date('Y') }} MyRestaurant • Bon Appétit</p>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (function(){
    const items = Array.from(document.querySelectorAll('.dish-card'));
    const cart = [];
    const cartList = document.getElementById('cartList');
    const cartTotal = document.getElementById('cartTotal');
    const checkoutBtn = document.getElementById('checkoutBtn');

    function renderCart(){
      cartList.innerHTML = '';
      if(cart.length === 0){ cartList.innerHTML = '<div class="cart-empty">No items yet</div>'; checkoutBtn.disabled = true; cartTotal.textContent = '₹0'; return; }
      let total = 0;
      cart.forEach(it => {
        const div = document.createElement('div'); div.className = 'd-flex justify-content-between align-items-center mb-2';
        div.innerHTML = `<div><strong>${it.name}</strong><div class="small text-muted">x${it.qty}</div></div><div>₹${it.price * it.qty}</div>`;
        cartList.appendChild(div);
        total += it.price * it.qty;
      });
      cartTotal.textContent = '₹' + total; checkoutBtn.disabled = false;
    }

    document.querySelectorAll('.btn-add').forEach(b => {
      b.addEventListener('click', ()=>{
        const name = b.dataset.name; const price = Number(b.dataset.price) || 0;
        const found = cart.find(c=>c.name===name);
        if(found) found.qty += 1; else cart.push({name, price, qty:1});
        renderCart();
      });
    });

    document.getElementById('searchDish').addEventListener('input', (e)=>{
      const q = e.target.value.trim().toLowerCase();
      document.querySelectorAll('#menuGrid .col-sm-6').forEach(col => {
        const text = col.textContent.toLowerCase();
        col.style.display = text.includes(q) ? '' : 'none';
      });
    });

    document.getElementById('dietFilter').addEventListener('change', (e)=>{
      const v = e.target.value; document.querySelectorAll('#menuGrid .col-sm-6').forEach(col => {
        const isVeg = col.querySelector('.diet').textContent.includes('Veg');
        if(!v) col.style.display = ''; else if(v==='veg') col.style.display = isVeg ? '' : 'none'; else col.style.display = !isVeg ? '' : 'none';
      });
    });

    document.getElementById('spiceFilter').addEventListener('change', (e)=>{
      const v = e.target.value; document.querySelectorAll('#menuGrid .col-sm-6').forEach(col => {
        const spiceText = col.querySelector('.small.text-muted').textContent || '';
        col.style.display = !v || spiceText.includes(v) ? '' : 'none';
      });
    });

    checkoutBtn.addEventListener('click', ()=>{ alert('Demo checkout — implement server side to place orders.'); });
  })();
</script>
</body>
</html>
