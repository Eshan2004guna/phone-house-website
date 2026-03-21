<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION["user_id"]);
$userName = $isLoggedIn ? $_SESSION["user_name"] : "";
$isAdmin = $isLoggedIn && ($_SESSION["user_role"] ?? "user") === "admin";

$productRows = [];
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $productRows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Phone Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 gap-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-lg">P</div>
          <div>
            <h1 class="font-bold text-lg">PhoneHub</h1>
            <p class="text-xs text-slate-500 -mt-1">Smartphone Store</p>
          </div>
        </div>

        <nav class="hidden md:flex items-center gap-6 font-medium">
          <a href="#home" class="hover:text-blue-600">Home</a>
          <a href="#shop" class="hover:text-blue-600">Shop</a>
          <a href="#product-details" class="hover:text-blue-600">Product</a>
          <a href="#contact" class="hover:text-blue-600">Contact</a>
        </nav>

        <div class="flex items-center gap-3">
          <div class="flex items-center bg-slate-100 rounded-xl px-3 py-2 w-40 sm:w-64">
            <input id="searchInput" type="text" placeholder="Search phones..." class="bg-transparent outline-none w-full text-sm" />
          </div>

          <?php if ($isLoggedIn): ?>
            <?php if ($isAdmin): ?>
              <a href="admin_dashboard.php" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-xl font-medium">
                Admin
              </a>
            <?php endif; ?>
            <span class="hidden sm:inline text-sm font-medium text-slate-700">
              Hi, <?php echo htmlspecialchars($userName); ?>
            </span>
            <a href="logout.php" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl font-medium">
              Logout
            </a>
          <?php else: ?>
            <a href="login.php" class="bg-slate-100 hover:bg-slate-200 text-slate-800 px-4 py-2 rounded-xl font-medium">
              Login
            </a>
            <a href="signup.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-medium">
              Sign Up
            </a>
          <?php endif; ?>

          <button id="cartBtn" class="relative bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-medium">
            Cart
            <span id="cartCount" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-slate-900 text-white text-xs flex items-center justify-center">0</span>
          </button>
        </div>
      </div>
    </div>
  </header>

  <section id="home" class="relative overflow-hidden bg-gradient-to-r from-blue-700 via-blue-700 to-indigo-700 text-white">
    <div class="absolute inset-x-0 bottom-0 h-28 bg-white/70 blur-2xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
      <div class="grid lg:grid-cols-2 gap-10 items-center">
        <div>
          <h2 class="text-5xl md:text-7xl font-extrabold leading-[0.95] tracking-tight mb-8">
            Discover the Latest<br />
            Smartphones
          </h2>
          <p class="text-xl md:text-2xl text-blue-100 mb-10 max-w-2xl">
            Premium devices from top brands. Best prices guaranteed.
          </p>
          <a href="#shop" class="inline-flex items-center gap-4 bg-white text-blue-700 font-semibold px-6 py-4 rounded-2xl hover:bg-slate-100 transition">
            <span>Shop Now</span>
            <span class="text-2xl leading-none">→</span>
          </a>
        </div>

        <div class="hidden lg:block">
          <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80" class="w-full h-[420px] object-cover rounded-3xl shadow-2xl" alt="Hero phone image" />
        </div>
      </div>
    </div>
  </section>

  <section class="py-8 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-wrap gap-3 justify-center">
        <button class="brandFilter px-5 py-2 rounded-full bg-blue-600 text-white" data-brand="All">All</button>
        <button class="brandFilter px-5 py-2 rounded-full bg-slate-100 hover:bg-slate-200" data-brand="Apple">Apple</button>
        <button class="brandFilter px-5 py-2 rounded-full bg-slate-100 hover:bg-slate-200" data-brand="Samsung">Samsung</button>
        <button class="brandFilter px-5 py-2 rounded-full bg-slate-100 hover:bg-slate-200" data-brand="Google">Google</button>
        <button class="brandFilter px-5 py-2 rounded-full bg-slate-100 hover:bg-slate-200" data-brand="Xiaomi">Xiaomi</button>
      </div>
    </div>
  </section>

  <section id="shop" class="py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <h3 class="text-3xl font-bold">Shop Phones</h3>
      </div>

      <div class="grid lg:grid-cols-4 gap-8">
        <aside class="lg:col-span-1 bg-white rounded-3xl p-6 shadow-sm border border-slate-200 h-fit">
          <h4 class="font-bold text-lg mb-4">Filters</h4>

          <div class="mb-6">
            <label class="block font-medium mb-2">Maximum Price: <span id="priceValue">2500</span></label>
            <input id="priceRange" type="range" min="500" max="2500" step="100" value="2500" class="w-full" />
          </div>

          <div class="mb-6">
            <p class="font-medium mb-2">Storage</p>
            <div class="space-y-2 text-sm">
              <label class="flex items-center gap-2"><input type="radio" name="storage" value="All" checked> All</label>
              <label class="flex items-center gap-2"><input type="radio" name="storage" value="128GB"> 128GB</label>
              <label class="flex items-center gap-2"><input type="radio" name="storage" value="256GB"> 256GB</label>
              <label class="flex items-center gap-2"><input type="radio" name="storage" value="512GB"> 512GB</label>
            </div>
          </div>

          <button id="clearFilters" class="w-full bg-slate-900 text-white py-3 rounded-2xl hover:bg-slate-800">Clear Filters</button>
        </aside>

        <div class="lg:col-span-3">
          <div id="productsGrid" class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6"></div>
        </div>
      </div>
    </div>
  </section>

  <section id="product-details" class="py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="grid lg:grid-cols-2 gap-0">
          <div class="p-8 bg-slate-100">
            <img id="detailImage" src="" alt="Product" class="w-full h-[460px] object-cover rounded-3xl" />
          </div>
          <div class="p-8 lg:p-10">
            <p id="detailBrand" class="text-blue-600 font-semibold mb-2"></p>
            <h3 id="detailName" class="text-3xl font-bold mb-4"></h3>
            <div class="flex items-center gap-4 mb-6">
              <span id="detailPrice" class="text-3xl font-extrabold">$0</span>
            </div>

            <div class="mb-6">
              <p class="font-semibold mb-2">Choose Storage</p>
              <div id="storageOptions" class="flex flex-wrap gap-3"></div>
            </div>

            <button id="detailAddToCart" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-semibold">
              Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer id="contact" class="bg-slate-900 text-slate-300 pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      © 2026 PhoneHub. All rights reserved.
    </div>
  </footer>

  <div id="cartDrawer" class="fixed top-0 right-0 h-full w-full sm:w-[430px] bg-white shadow-2xl border-l border-slate-200 transform translate-x-full transition-transform duration-300 z-[60] flex flex-col">
    <div class="flex items-center justify-between p-5 border-b border-slate-200">
      <h3 class="text-xl font-bold">Your Cart</h3>
      <button id="closeCart" class="text-slate-500 hover:text-slate-900 text-2xl">&times;</button>
    </div>

    <div id="cartItems" class="flex-1 overflow-y-auto p-5 space-y-4"></div>

    <div class="border-t border-slate-200 p-5">
      <div class="flex items-center justify-between text-lg font-bold mb-4">
        <span>Total</span>
        <span id="cartTotal">$0</span>
      </div>
    </div>
  </div>

  <div id="overlay" class="fixed inset-0 bg-black/40 hidden z-50"></div>

  <script>
    const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    const products = <?php
      $jsProducts = [];
      foreach ($productRows as $p) {
        $jsProducts[] = [
          "id" => (int)$p["id"],
          "name" => $p["name"],
          "brand" => $p["brand"],
          "image" => $p["image"],
          "variants" => [
            "128GB" => (float)$p["price_128"],
            "256GB" => (float)$p["price_256"],
            "512GB" => (float)$p["price_512"]
          ],
          "defaultStorage" => $p["default_storage"]
        ];
      }
      echo json_encode($jsProducts, JSON_UNESCAPED_SLASHES);
    ?>;

    let selectedBrand = 'All';
    let maxPrice = 2500;
    let selectedStorage = 'All';
    let searchTerm = '';
    let cart = [];
    let selectedDetailProductId = products.length ? products[0].id : 0;
    let selectedDetailStorage = products.length ? products[0].defaultStorage : '128GB';

    const productsGrid = document.getElementById('productsGrid');
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    const searchInput = document.getElementById('searchInput');
    const cartCount = document.getElementById('cartCount');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartDrawer = document.getElementById('cartDrawer');
    const overlay = document.getElementById('overlay');
    const detailImage = document.getElementById('detailImage');
    const detailBrand = document.getElementById('detailBrand');
    const detailName = document.getElementById('detailName');
    const detailPrice = document.getElementById('detailPrice');
    const detailAddToCart = document.getElementById('detailAddToCart');
    const storageOptions = document.getElementById('storageOptions');

    function renderProducts() {
      const filtered = products.filter(product => {
        const basePrice = product.variants[product.defaultStorage];
        const matchesBrand = selectedBrand === 'All' || product.brand === selectedBrand;
        const matchesPrice = basePrice <= maxPrice;
        const matchesStorage = selectedStorage === 'All' || Object.keys(product.variants).includes(selectedStorage);
        const matchesSearch =
          product.name.toLowerCase().includes(searchTerm) ||
          product.brand.toLowerCase().includes(searchTerm);

        return matchesBrand && matchesPrice && matchesStorage && matchesSearch;
      });

      if (filtered.length === 0) {
        productsGrid.innerHTML = `<div class="sm:col-span-2 xl:col-span-3 bg-white rounded-3xl border border-slate-200 p-10 text-center">No products found</div>`;
        return;
      }

      productsGrid.innerHTML = filtered.map(product => `
        <div class="group bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-300">
          <div class="overflow-hidden">
            <img src="${product.image}" alt="${product.name}" class="w-full h-60 object-cover transition duration-300 ease-out group-hover:scale-105" />
          </div>
          <div class="p-5">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm font-medium text-blue-600">${product.brand}</span>
              <span class="text-xs bg-slate-100 px-3 py-1 rounded-full">${product.defaultStorage}</span>
            </div>
            <h4 class="text-xl font-bold mb-2">${product.name}</h4>
            <p class="text-2xl font-extrabold mb-4">$${product.variants[product.defaultStorage]}</p>
            <div class="flex gap-3">
              <button onclick="showDetails(${product.id})" class="flex-1 bg-slate-100 hover:bg-slate-200 py-3 rounded-2xl font-medium">View Details</button>
              <button onclick="quickAddById(${product.id})" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-2xl font-medium">Add</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    function renderStorageOptions(product) {
      const storages = Object.keys(product.variants);
      storageOptions.innerHTML = storages.map(storage => `
        <button
          onclick="selectStorage('${storage}')"
          class="px-4 py-2 rounded-xl border transition ${
            storage === selectedDetailStorage
              ? 'border-blue-600 bg-blue-50 text-blue-700'
              : 'border-slate-300 hover:border-blue-600'
          }"
        >${storage}</button>
      `).join('');
    }

    function selectStorage(storage) {
      const product = products.find(p => p.id === selectedDetailProductId);
      if (!product) return;
      selectedDetailStorage = storage;
      detailPrice.textContent = `$${product.variants[storage]}`;
      renderStorageOptions(product);
    }

    function showDetails(id) {
      const product = products.find(p => p.id === id);
      if (!product) return;
      selectedDetailProductId = id;
      selectedDetailStorage = product.defaultStorage;
      detailImage.src = product.image;
      detailBrand.textContent = product.brand;
      detailName.textContent = product.name;
      detailPrice.textContent = `$${product.variants[selectedDetailStorage]}`;
      renderStorageOptions(product);
      document.getElementById('product-details').scrollIntoView({ behavior: 'smooth' });
    }

    async function fetchCart() {
      if (!isLoggedIn) {
        cart = [];
        renderCart();
        return;
      }

      const response = await fetch('cart_api.php?action=get');
      const data = await response.json();
      cart = data.success ? data.cart : [];
      renderCart();
    }

    async function addToCart(id, storage = null) {
      if (!isLoggedIn) {
        window.location.href = 'login.php';
        return;
      }

      const product = products.find(p => p.id === id);
      if (!product) return;

      const chosenStorage = storage || product.defaultStorage;
      const chosenPrice = product.variants[chosenStorage];

      const formData = new FormData();
      formData.append('action', 'add');
      formData.append('product_id', id);
      formData.append('storage', chosenStorage);
      formData.append('price', chosenPrice);

      const response = await fetch('cart_api.php', { method: 'POST', body: formData });
      const data = await response.json();

      if (data.success) {
        await fetchCart();
      } else {
        alert(data.message || 'Cart failed');
      }
    }

    async function quickAddById(id) {
      const product = products.find(p => p.id === id);
      if (!product) return;
      await addToCart(id, product.defaultStorage);
      openCart();
    }

    async function removeFromCart(id, storage) {
      const formData = new FormData();
      formData.append('action', 'remove');
      formData.append('product_id', id);
      formData.append('storage', storage);

      const response = await fetch('cart_api.php', { method: 'POST', body: formData });
      const data = await response.json();
      if (data.success) await fetchCart();
    }

    async function changeQty(id, storage, change) {
      const item = cart.find(p => p.id === id && p.storage === storage);
      if (!item) return;

      const formData = new FormData();
      formData.append('action', 'update');
      formData.append('product_id', id);
      formData.append('storage', storage);
      formData.append('qty', item.qty + change);

      const response = await fetch('cart_api.php', { method: 'POST', body: formData });
      const data = await response.json();
      if (data.success) await fetchCart();
    }

    function renderCart() {
      const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
      const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

      cartCount.textContent = totalItems;
      cartTotal.textContent = `$${totalPrice.toFixed(2)}`;

      if (cart.length === 0) {
        cartItems.innerHTML = `<div class="text-center py-10">Your cart is empty</div>`;
        return;
      }

      cartItems.innerHTML = cart.map(item => `
        <div class="flex gap-4 bg-slate-50 rounded-2xl p-3 border border-slate-200">
          <img src="${item.image}" class="w-20 h-20 rounded-xl object-cover" alt="${item.name}" />
          <div class="flex-1">
            <h5 class="font-bold">${item.name}</h5>
            <p class="text-sm text-slate-500">${item.storage} • $${Number(item.price).toFixed(2)}</p>
            <div class="flex items-center justify-between mt-3">
              <div class="flex items-center gap-2">
                <button onclick="changeQty(${item.id}, '${item.storage}', -1)" class="w-8 h-8 rounded-lg bg-white border">-</button>
                <span>${item.qty}</span>
                <button onclick="changeQty(${item.id}, '${item.storage}', 1)" class="w-8 h-8 rounded-lg bg-white border">+</button>
              </div>
              <button onclick="removeFromCart(${item.id}, '${item.storage}')" class="text-red-500 text-sm font-medium">Remove</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    function openCart() {
      cartDrawer.classList.remove('translate-x-full');
      overlay.classList.remove('hidden');
    }

    function closeCart() {
      cartDrawer.classList.add('translate-x-full');
      overlay.classList.add('hidden');
    }

    document.querySelectorAll('.brandFilter').forEach(button => {
      button.addEventListener('click', () => {
        selectedBrand = button.dataset.brand;
        document.querySelectorAll('.brandFilter').forEach(btn => {
          btn.classList.remove('bg-blue-600', 'text-white');
          btn.classList.add('bg-slate-100');
        });
        button.classList.add('bg-blue-600', 'text-white');
        button.classList.remove('bg-slate-100');
        renderProducts();
      });
    });

    priceRange.addEventListener('input', () => {
      maxPrice = Number(priceRange.value);
      priceValue.textContent = maxPrice;
      renderProducts();
    });

    document.querySelectorAll('input[name="storage"]').forEach(radio => {
      radio.addEventListener('change', () => {
        selectedStorage = radio.value;
        renderProducts();
      });
    });

    searchInput.addEventListener('input', () => {
      searchTerm = searchInput.value.trim().toLowerCase();
      renderProducts();
    });

    document.getElementById('clearFilters').addEventListener('click', () => {
      selectedBrand = 'All';
      maxPrice = 2500;
      selectedStorage = 'All';
      searchTerm = '';
      searchInput.value = '';
      priceRange.value = 2500;
      priceValue.textContent = 2500;
      document.querySelector('input[name="storage"][value="All"]').checked = true;
      document.querySelectorAll('.brandFilter').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-slate-100');
      });
      document.querySelector('.brandFilter[data-brand="All"]').classList.add('bg-blue-600', 'text-white');
      document.querySelector('.brandFilter[data-brand="All"]').classList.remove('bg-slate-100');
      renderProducts();
    });

    document.getElementById('cartBtn').addEventListener('click', openCart);
    document.getElementById('closeCart').addEventListener('click', closeCart);
    overlay.addEventListener('click', closeCart);
    detailAddToCart.addEventListener('click', () => addToCart(selectedDetailProductId, selectedDetailStorage));

    renderProducts();
    if (products.length) showDetails(products[0].id);
    fetchCart();
  </script>
</body>
</html>