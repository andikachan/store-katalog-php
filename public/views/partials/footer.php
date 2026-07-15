<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4>MONOCHROME</h4>
        <p style="color:var(--mid); font-size:.9rem; max-width:280px;"><?= e(setting('site_tagline')) ?></p>
        <p style="color:var(--mid); font-size:.85rem; margin-top:14px;"><?= e(setting('address')) ?></p>
      </div>
      <div>
        <h4>Belanja</h4>
        <ul>
          <li><a href="/kategori/baju">Baju</a></li>
          <li><a href="/kategori/sepatu">Sepatu</a></li>
          <li><a href="/kategori/tas">Tas</a></li>
          <li><a href="/kategori/aksesoris">Aksesoris</a></li>
        </ul>
      </div>
      <div>
        <h4>Bantuan</h4>
        <ul>
          <li><a href="/tentang-kami">Tentang Kami</a></li>
          <li><a href="/kontak">Kontak</a></li>
          <li><a href="https://wa.me/<?= e(setting('whatsapp')) ?>">WhatsApp</a></li>
          <li><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
        </ul>
      </div>
      <div>
        <h4>Ikuti Kami</h4>
        <ul>
          <?php if (setting('instagram')): ?><li><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
          <?php if (setting('facebook')): ?><li><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener">Facebook</a></li><?php endif; ?>
          <?php if (setting('tiktok')): ?><li><a href="<?= e(setting('tiktok')) ?>" target="_blank" rel="noopener">TikTok</a></li><?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span><?= e(setting('footer_text')) ?></span>
      <span>Dibuat dengan presisi &mdash; katalog fashion premium</span>
    </div>
  </div>
</footer>

<script src="/assets/js/app.js"></script>
</body>
</html>
