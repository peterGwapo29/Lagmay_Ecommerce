<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Perfumes & Fragrances Collection</title>

  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  
</head>
<body>

  <div class="page">
    <header class="header">
      <div class="header-left">
        <div class="logo">
          <img src="{{ asset('images/logo.png') }}" alt="Powder Bloom Logo" class="logo-img">
          <div class="logo-text">
            <div class="brand-name">Perfumes & Fragrances</div>
          </div>
        </div>
      </div>

      <nav class="topnav">
        <a href="#">Home</a>
        <a href="#">Shop</a>
        <a href="#">Collections</a>
        <a href="#">About</a>
      </nav>

      <div class="auth">
        <a class="btn" href="/register">Register</a>
        <a class="btn primary" href="/login">Login</a>
      </div>
    </header>

    <!-- Hero -->
    <section class="hero">
      <div class="hero-inner">
        <div class="hero-left">
          <span class="eyebrow">EXCLUSIVE 2025 RELEASE</span>
          <h1>Powder Bloom — Signature Collection</h1>
          <p class="lead">
            Discover your signature scent from our newest line — soft florals,
            warm woods, and fresh citrus blends, all designed to express your
            timeless elegance.
          </p>

          <div class="hero-actions">
            <a class="btn" href="#">Shop Now</a>
            <a class="btn" href="#">Explore Notes</a>
          </div>
        </div>

        <div class="hero-right">
          <div class="bottle-card">
            <div class="bottle-bg"></div>
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Featured Perfume Bottle">
          </div>
        </div>
      </div>

      <div class="feature-pill" aria-hidden="true">
        <div class="feature-item">
          <i>🚚</i>
          <div>
            <strong>Free Delivery</strong>
            <small>On orders over $50</small>
          </div>
        </div>
        <div class="feature-item">
          <i>🔁</i>
          <div>
            <strong>7-Day Returns</strong>
            <small>Hassle-free returns</small>
          </div>
        </div>
        <div class="feature-item">
          <i>💝</i>
          <div>
            <strong>Gift Wrapping</strong>
            <small>Available at checkout</small>
          </div>
        </div>
      </div>
    </section>


    <!-- Categories -->
    <section class="categories" aria-label="Categories">
      <div class="cat">
        <div class="icon">FL</div>
        <div>
          <h4>Floral</h4>
          <p>Soft, airy, romantic</p>
        </div>
      </div>

      <div class="cat">
        <div class="icon">WO</div>
        <div>
          <h4>Woody</h4>
          <p>Warm, grounding notes</p>
        </div>
      </div>

      <div class="cat">
        <div class="icon">CI</div>
        <div>
          <h4>Citrus</h4>
          <p>Bright & zesty energy</p>
        </div>
      </div>

      <div class="cat">
        <div class="icon">OR</div>
        <div>
          <h4>Oriental</h4>
          <p>Rich & spicy accords</p>
        </div>
      </div>

      <div class="cat">
        <div class="icon">UN</div>
        <div>
          <h4>Unisex</h4>
          <p>Balanced & modern</p>
        </div>
      </div>
    </section>

    <!-- Products -->
    <section class="products">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px">
        <h2 style="margin:0">All Fragrances</h2>
        <div style="color:var(--muted);font-weight:600">Showing 8 items</div>
      </div>

      <div class="grid">
        <!-- Product card (repeat) -->
        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Petal Whisper" />
          </div>
          <div class="product-info">
            <h3>Petal Whisper — Eau de Parfum</h3>
            <div style="color:var(--muted);font-size:13px">Top: Rose & Bergamot • Heart: Jasmine • Base: Vanilla</div>
            <div class="meta">
              <div class="price">$78</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Midnight Cedar" />
          </div>
          <div class="product-info">
            <h3>Midnight Cedar — Eau de Parfum</h3>
            <div style="color:var(--muted);font-size:13px">Warm cedar, amber & tobacco</div>
            <div class="meta">
              <div class="price">$84</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Citrus Rey" />
          </div>
          <div class="product-info">
            <h3>Citrus Rey — Eau de Toilette</h3>
            <div style="color:var(--muted);font-size:13px">Lemon, orange blossom & musk</div>
            <div class="meta">
              <div class="price">$52</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Golden Oud" />
          </div>
          <div class="product-info">
            <h3>Golden Oud — Parfum</h3>
            <div style="color:var(--muted);font-size:13px">Oud, saffron & leather</div>
            <div class="meta">
              <div class="price">$129</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Vanilla Silk" />
          </div>
          <div class="product-info">
            <h3>Vanilla Silk — Eau de Parfum</h3>
            <div style="color:var(--muted);font-size:13px">Creamy vanilla & tonka</div>
            <div class="meta">
              <div class="price">$72</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Sandal Bloom" />
          </div>
          <div class="product-info">
            <h3>Sandal Bloom — Eau de Toilette</h3>
            <div style="color:var(--muted);font-size:13px">Sandalwood & white florals</div>
            <div class="meta">
              <div class="price">$64</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Amber Rose" />
          </div>
          <div class="product-info">
            <h3>Amber Rose — Parfum</h3>
            <div style="color:var(--muted);font-size:13px">Rose, amber & balsamic</div>
            <div class="meta">
              <div class="price">$99</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="thumb">
            <img src="{{ asset('images/product/f1.jpg') }}" alt="Ocean Mist" />
          </div>
          <div class="product-info">
            <h3>Ocean Mist — Eau de Cologne</h3>
            <div style="color:var(--muted);font-size:13px">Marine accords & citrus</div>
            <div class="meta">
              <div class="price">$46</div>
              <a class="add" href="#">Add to Cart</a>
            </div>
          </div>
        </div>

      </div>
    </section>

    <footer>
      <div style="color:var(--muted)">&copy; 2025 Powder Bloom</div>
      <div class="socials">
        <a href="#" aria-label="facebook">FB</a>
        <a href="#" aria-label="instagram">IG</a>
        <a href="#" aria-label="twitter">TW</a>
      </div>
    </footer>
  </div>

</body>
</html>
