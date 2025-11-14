<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>All Restaurants — MyRestaurant</title>

  <!-- lightweight modern UI (no JS frameworks) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg: #f7fafc;
      --card: #ffffff;
      --muted: #667085;
      --accent: linear-gradient(90deg,#ffb86b,#ff8a65);
      --radius: 12px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:Inter,system-ui,Arial,sans-serif;
      background:var(--bg);
      color:#0b1220;
      -webkit-font-smoothing:antialiased;
    }

    header{
      padding:28px 20px;
      display:flex;
      align-items:center;
      gap:16px;
      background:linear-gradient(180deg, rgba(255,184,107,0.08), transparent);
      border-bottom:1px solid rgba(15,23,42,0.03);
    }
    .logo{
      width:56px;height:56px;border-radius:10px;
      background:var(--accent);
      display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;
      box-shadow:0 6px 18px rgba(16,32,58,0.06);
    }
    header .title{font-size:1.25rem;margin:0}
    header .subtitle{color:var(--muted);font-size:.9rem;margin:0}

    .container{max-width:1100px;margin:26px auto;padding:0 18px}
    .controls{display:flex;gap:12px;align-items:center;margin-bottom:18px}
    .controls input, .controls select{
      padding:10px 12px;border-radius:10px;border:1px solid #e6e9ef;background:#fff;
      font-size:.95rem;outline:none;width:100%;
    }
    .controls .small{max-width:220px}

    .grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
      gap:18px;
    }

    .card{
      background:var(--card);
      border-radius:var(--radius);
      overflow:hidden;
      border:1px solid rgba(15,23,42,0.04);
      box-shadow:0 8px 24px rgba(16,32,58,0.04);
      display:flex;
      flex-direction:column;
      transition:transform .18s ease,box-shadow .18s ease;
    }
    .card:hover{transform:translateY(-8px);box-shadow:0 28px 60px rgba(16,32,58,0.09)}

    .card .media{
      width:100%;
      height:180px;
      object-fit:cover;
      background:#eef2f7;
    }

    .card .info{padding:14px;display:flex;flex-direction:column;gap:8px;flex:1}
    .card h3{margin:0;font-size:1.05rem}
    .meta{color:var(--muted);font-size:.9rem;margin:0}
    .desc{color:#344054;font-size:.94rem;margin:0}
    .location{color:var(--muted);font-size:.85rem;margin-top:6px}
    .price-range{font-weight:600;color:#0b1220;margin-top:6px}
    .card .actions{display:flex;justify-content:space-between;align-items:center;margin-top:auto}
    .btn{
      text-decoration:none;
      background:linear-gradient(90deg,#ff8a65,#ffb86b);
      padding:8px 14px;border-radius:999px;color:#fff;font-weight:700;
      box-shadow:0 8px 18px rgba(255,138,101,0.14);
      border:none;
    }

    footer{max-width:1100px;margin:36px auto 80px;padding:0 18px;color:var(--muted);text-align:center}
    @media (max-width:600px){
      header{padding:18px}
      .controls{flex-direction:column}
      .controls .small{max-width:100%}
      .card .media{height:140px}
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">MR</div>
    <div>
      <h1 class="title">MyRestaurant</h1>
      <p class="subtitle">Explore top restaurants, cuisines and price ranges</p>
    </div>
  </header>

  <div class="container">
    <div class="controls">
      <input id="search" placeholder="Search restaurants, cuisine or dish...">
      <select id="filter">
        <option value="">All cuisines</option>
      </select>
      <select id="sort" style="max-width:160px">
        <option value="default">Sort: Default</option>
        <option value="rating">Top rated</option>
        <option value="price">Price: Low → High</option>
      </select>
    </div>

    <h2 style="margin:10px 0 18px">Available Restaurants</h2>

    <div class="grid" id="grid">
      @foreach ($restaurants as $rest)
        <div class="card restaurant-item"
             data-name="{{ strtolower($rest['name'] ?? '') }}"
             data-cuisine="{{ $rest['cuisine'] ?? '' }}"
             data-rating="{{ $rest['rating'] ?? 0 }}"
             data-price="{{ $rest['priceRange'] ?? 0 }}">
          <img class="media" src="{{ $rest['image'] ?? 'https://via.placeholder.com/800x450?text=No+Image' }}" alt="{{ $rest['name'] }}">
          <div class="info">
            <h3>{{ $rest['name'] }}</h3>
            <p class="meta">{{ $rest['cuisine'] ?? '—' }} • ⭐ {{ $rest['rating'] ?? 'N/A' }}</p>
            <p class="desc">{{ Str::limit($rest['description'] ?? 'No description available', 90) }}</p>
            <p class="location">📍 {{ $rest['location'] ?? 'Unknown' }}</p>
            <p class="price-range">💰 Price Range: ₹{{ $rest['priceRange'] ?? '—' }}</p>

            <div class="actions">
              <div style="color:var(--muted);font-size:.9rem">Open now • 20-35 mins</div>
              <a href="{{ route('menu', ['id' => $rest['id']]) }}" class="btn">View Menu</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <footer>© {{ date('Y') }} MyRestaurant | Crafted with ❤ by sadiya</footer>

  <script>
    // small client-side helpers to keep original behavior (no server changes)
    (function(){
      const items = Array.from(document.querySelectorAll('.restaurant-item'));
      const search = document.getElementById('search');
      const cuisineSelect = document.getElementById('filter');
      const sort = document.getElementById('sort');

      // populate cuisine options dynamically (keeps your data intact)
      const cuisines = new Set();
      items.forEach(i => { const c = i.dataset.cuisine; if(c) cuisines.add(c); });
      Array.from(cuisines).sort().forEach(c => {
        const o = document.createElement('option'); o.value = c; o.textContent = c; cuisineSelect.appendChild(o);
      });

      function applyFilters(){
        const q = (search.value||'').trim().toLowerCase();
        const c = cuisineSelect.value;
        items.forEach(i => {
          const matchesQ = !q || i.dataset.name.includes(q) || (i.dataset.cuisine||'').includes(q);
          const matchesC = !c || i.dataset.cuisine === c;
          i.style.display = (matchesQ && matchesC) ? '' : 'none';
        });
        applySort();
      }

      function applySort(){
        const mode = sort.value;
        const parent = document.getElementById('grid');
        let visible = items.filter(i=> i.style.display !== 'none');
        if(mode === 'rating') visible.sort((a,b)=> (b.dataset.rating||0) - (a.dataset.rating||0));
        if(mode === 'price') visible.sort((a,b)=> (a.dataset.price||0) - (b.dataset.price||0));
        visible.forEach(v => parent.appendChild(v));
      }

      search.addEventListener('input', applyFilters);
      cuisineSelect.addEventListener('change', applyFilters);
      sort.addEventListener('change', applySort);
    })();
  </script>

</body>
</html>
