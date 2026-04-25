// =============================================
// Kantha Rice Millet N Poha — Main Script
// =============================================

document.addEventListener('DOMContentLoaded', function () {

  // ── Mobile menu toggle ──
  const navToggle = document.getElementById('nav-toggle');
  const navLinks = document.getElementById('nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      navToggle.classList.toggle('active');
      navLinks.classList.toggle('open');
    });
    // Close menu when clicking a link
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navToggle.classList.remove('active');
        navLinks.classList.remove('open');
      });
    });
  }

  // ── Smooth scroll to section ──
  document.querySelectorAll('a[data-scroll]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.dataset.scroll);
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ── Gallery toggle ──
  const galleryBtn = document.getElementById('gallery-more-btn');
  const galleryExtra = document.getElementById('gallery-extra');
  if (galleryBtn && galleryExtra) {
    galleryBtn.addEventListener('click', function () {
      const open = galleryExtra.classList.toggle('open');
      galleryBtn.textContent = open ? '🔼 Show Less' : '🖼️ View More Photos';
    });
  }

  // ── Owl Carousel for reviews ──
  if (typeof jQuery !== 'undefined' && jQuery('#reviews-carousel').length) {
    jQuery('#reviews-carousel').owlCarousel({
      loop: true, margin: 20, nav: true, dots: true,
      autoplay: true, autoplayTimeout: 3500, autoplayHoverPause: true,
      responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 3 } }
    });
  }

  // ── Contact form submission ──
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const fd = new FormData(contactForm);
      fetch('includes/contact_handler.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          const msg = document.getElementById('form-success');
          if (msg) { msg.style.display = 'block'; msg.textContent = data.message || 'Message sent!'; }
          contactForm.reset();
          setTimeout(() => { if (msg) msg.style.display = 'none'; }, 5000);
        })
        .catch(() => alert('Something went wrong. Please try WhatsApp.'));
    });
  }

  // ── Product star review ──
  const starSelect = document.getElementById('star-select');
  if (starSelect) {
    let rating = 5;
    starSelect.querySelectorAll('span').forEach(function (s, i) {
      s.addEventListener('mouseover', function () {
        starSelect.querySelectorAll('span').forEach((x, j) => x.classList.toggle('active', j <= i));
      });
      s.addEventListener('click', function () {
        rating = i + 1;
        document.getElementById('review-rating').value = rating;
      });
    });
    starSelect.addEventListener('mouseleave', function () {
      const r = parseInt(document.getElementById('review-rating').value) || 5;
      starSelect.querySelectorAll('span').forEach((x, j) => x.classList.toggle('active', j < r));
    });
  }

  // ── Toast ──
  window.showToast = function (msg) {
    const t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
  };

  // ── Product filter (All Products page) ──
  document.querySelectorAll('.filter-btn[data-cat]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.filter-btn[data-cat]').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const cat = this.dataset.cat;
      document.querySelectorAll('.all-products-grid .product-card').forEach(function (card) {
        const cardCat = card.dataset.category || '';
        card.style.display = (cat === 'all' || cardCat === cat) ? '' : 'none';
      });
    });
  });

});
