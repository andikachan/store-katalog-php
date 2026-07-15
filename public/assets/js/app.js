document.addEventListener('DOMContentLoaded', function () {
  // Sticky header shrink on scroll
  var header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('scrolled', window.scrollY > 40);
    });
  }

  // Mobile nav toggle
  var burger = document.querySelector('.burger');
  var nav = document.querySelector('.main-nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      nav.classList.toggle('open');
      nav.style.display = nav.classList.contains('open') ? 'flex' : '';
    });
  }

  // Product gallery thumbnail swap
  document.querySelectorAll('.pd-thumbs img').forEach(function (thumb) {
    thumb.addEventListener('click', function () {
      var main = document.querySelector('.pd-gallery-main img');
      if (main) main.src = thumb.src.replace('/thumb/', '/');
      document.querySelectorAll('.pd-thumbs img').forEach(function (t) { t.classList.remove('active'); });
      thumb.classList.add('active');
    });
  });

  // Size / color swatch selection
  document.querySelectorAll('.swatch-size').forEach(function (el) {
    el.addEventListener('click', function () {
      el.parentElement.querySelectorAll('.swatch-size').forEach(function (s) { s.classList.remove('active'); });
      el.classList.add('active');
      var input = document.getElementById('selected_size');
      if (input) input.value = el.dataset.size;
    });
  });
  document.querySelectorAll('.swatch-color').forEach(function (el) {
    el.addEventListener('click', function () {
      el.parentElement.querySelectorAll('.swatch-color').forEach(function (s) { s.classList.remove('active'); });
      el.classList.add('active');
      var input = document.getElementById('selected_color');
      if (input) input.value = el.dataset.color;
    });
  });

  // Quantity selector (product detail + cart)
  document.querySelectorAll('.qty-selector').forEach(function (box) {
    var input = box.querySelector('input');
    box.querySelector('.qty-minus').addEventListener('click', function () {
      input.value = Math.max(1, parseInt(input.value || 1, 10) - 1);
      input.dispatchEvent(new Event('change'));
    });
    box.querySelector('.qty-plus').addEventListener('click', function () {
      input.value = parseInt(input.value || 1, 10) + 1;
      input.dispatchEvent(new Event('change'));
    });
  });

  // Add to cart (AJAX)
  var addForm = document.getElementById('add-to-cart-form');
  if (addForm) {
    addForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(addForm);
      fetch('/keranjang/tambah', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.success) {
            var badge = document.querySelector('.cart-count');
            if (badge) badge.textContent = data.cart_count;
            showToast('Produk ditambahkan ke keranjang');
          } else {
            showToast(data.message || 'Gagal menambahkan produk', true);
          }
        })
        .catch(function () { showToast('Terjadi kesalahan', true); });
    });
  }

  // Cart line qty update / remove (AJAX)
  document.querySelectorAll('.cart-qty-input').forEach(function (input) {
    input.addEventListener('change', function () {
      var fd = new FormData();
      fd.append('key', input.dataset.key);
      fd.append('qty', input.value);
      fd.append('csrf_token', window.CSRF_TOKEN || '');
      fetch('/keranjang/update', { method: 'POST', body: fd }).then(function () { location.reload(); });
    });
  });
  document.querySelectorAll('.cart-remove-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var fd = new FormData();
      fd.append('key', btn.dataset.key);
      fd.append('csrf_token', window.CSRF_TOKEN || '');
      fetch('/keranjang/hapus', { method: 'POST', body: fd }).then(function () { location.reload(); });
    });
  });

  function showToast(msg, isError) {
    var toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:' +
      (isError ? '#b00020' : '#0a0a0a') + ';color:#fafaf8;padding:14px 24px;font-family:JetBrains Mono,monospace;font-size:.8rem;z-index:999;';
    document.body.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 2600);
  }
});
