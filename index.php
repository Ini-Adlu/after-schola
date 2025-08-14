<!-- FILE: index.html -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Creativor - Elevate Your Brand</title>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Lora:wght@400;700&display=swap" rel="stylesheet">
  <meta name="description" content="Creativor — creative agency. Portfolio, services, and contact." />
  <style>
    :root{
      --bg:#F5F0E8; /* beige */
      --card:#FFF8F3;
      --text:#3B2F2F; /* dark brown */
      --muted:#7A6A63;
      --accent:#D4AF37; /* gold */
      --accent-dark:#B5651D; /* clay */
      --radius:14px;
      --container:1100px;
    }
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,Arial; margin:0; background:var(--bg); color:var(--text); -webkit-font-smoothing:antialiased}
    a{color:inherit; text-decoration:none}
    .container{max-width:var(--container); margin:0 auto; padding:32px}

    /* Navbar */
    header{background:transparent}
    .nav{display:flex; align-items:center; justify-content:space-between}
    .brand{font-family:Lora, serif; font-size:28px; font-weight:700}
    nav ul{display:flex; gap:22px; list-style:none; margin:0; padding:0}
    nav a{font-weight:600; color:var(--text); opacity:.9}

    /* Hero */
    .hero{display:grid; grid-template-columns:1fr 420px; gap:48px; align-items:center; padding:64px 0}
    .eyebrow{color:var(--muted); font-size:14px; font-weight:600}
    h1{font-family:Lora, serif; font-size:56px; line-height:1.02; margin:12px 0}
    p.lead{font-size:18px; color:var(--muted); max-width:55ch}
    .cta{display:inline-block; margin-top:20px; padding:14px 24px; background:var(--accent); color:#222; border-radius:10px; font-weight:700}
    .card{background:var(--card); border-radius:var(--radius); padding:12px; box-shadow:0 8px 30px rgba(59,47,47,0.06)}
    .hero-img{width:100%; border-radius:12px; display:block}

    /* Services */
    .services{padding:44px 0}
    .services-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:28px}
    .service{background:transparent; padding:18px}
    .service h3{font-family:Lora, serif; margin:12px 0 6px}
    .service p{color:var(--muted); margin:0}

    /* Portfolio */
    .portfolio{padding:44px 0}
    .grid{display:grid; grid-template-columns:repeat(3,1fr); gap:18px}
    .item{background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 6px 24px rgba(59,47,47,0.05)}
    .item img{width:100%; display:block}
    .item .meta{padding:12px}

    /* Contact */
    .contact{padding:44px 0}
    form{display:grid; gap:12px; grid-template-columns:1fr 1fr}
    form input, form textarea{padding:12px; border-radius:8px; border:1px solid #E6DFD6; background:transparent; color:var(--text)}
    form textarea{grid-column:1 / -1; min-height:140px; resize:vertical}
    .btn{padding:12px 16px; border-radius:10px; background:var(--accent-dark); color:white; border:0; cursor:pointer; font-weight:700}

    /* Footer */
    footer{padding:36px 0; color:var(--muted); font-size:14px}

    /* Animated Flowers */
    .flower {
      position: fixed;
      z-index: 100;
      pointer-events: none;
      opacity: 0.85;
      animation: flowerGrow 2s ease-in-out infinite alternate;
    }
    .flower-topleft { top: 0; left: 0; }
    .flower-topright { top: 0; right: 0; }
    .flower-bottomleft { bottom: 0; left: 0; }
    .flower-bottomright { bottom: 0; right: 0; }
    @keyframes flowerGrow {
      0% { transform: scale(0.7) rotate(-10deg); filter: blur(1px); }
      100% { transform: scale(1.1) rotate(10deg); filter: blur(0px); }
    }

    /* Creative Animated Flowers - Background */
    .flower-bg {
      position: absolute;
      z-index: -1;
      pointer-events: none;
      opacity: 0.45;
      filter: blur(0.5px);
      transition: opacity 0.5s;
    }
    .flower-big { width: 220px; height: 220px; }
    .flower-medium { width: 120px; height: 120px; }
    .flower-small { width: 60px; height: 60px; }
    .flower-bg1 { top: -40px; left: -40px; }
    .flower-bg2 { top: 40px; right: -60px; }
    .flower-bg3 { bottom: 20px; left: 30px; }
    .flower-bg4 { bottom: -50px; right: 10px; }
    .flower-bg5 { top: 50%; left: 10px; transform: translateY(-50%); }
    .flower-bg6 { bottom: 50px; right: 50%; transform: translateX(50%); }
    .flower-bg7 { top: 60%; right: 20px; transform: translateY(-50%); }
    .flower-bg8 { bottom: 10%; left: 70%; transform: translateX(-50%); }
    .flower-glow {
      filter: drop-shadow(0 0 18px #D4AF37) drop-shadow(0 0 8px #B5651D);
      animation: flowerGlow 2.5s ease-in-out infinite alternate;
    }
    @keyframes flowerGrowCreative {
      0% { transform: scale(0.7) rotate(-8deg); filter: blur(1px); }
      50% { transform: scale(1.15) rotate(12deg); filter: blur(0.2px); }
      100% { transform: scale(0.95) rotate(-6deg); filter: blur(0.7px); }
    }
    @keyframes flowerGlow {
      0% { filter: drop-shadow(0 0 8px #D4AF37) drop-shadow(0 0 2px #B5651D); }
      100% { filter: drop-shadow(0 0 22px #D4AF37) drop-shadow(0 0 12px #B5651D); }
    }
    .flower-bg svg { animation: flowerGrowCreative 3.5s cubic-bezier(.7,.2,.3,1) infinite alternate; }
    @media (max-width: 980px) {
      .flower-big { width: 120px; height: 120px; }
      .flower-medium { width: 80px; height: 80px; }
      .flower-small { width: 40px; height: 40px; }
      .flower-bg1, .flower-bg2, .flower-bg3, .flower-bg4, .flower-bg5, .flower-bg6, .flower-bg7, .flower-bg8 {
        top: unset; left: unset; right: unset; bottom: unset; transform: none;
      }
      .flower-bg1 { top: 0; left: 0; }
      .flower-bg2 { top: 0; right: 0; }
      .flower-bg3 { bottom: 0; left: 0; }
      .flower-bg4 { bottom: 0; right: 0; }
      .flower-bg5 { top: 40%; left: 10px; }
      .flower-bg6 { bottom: 40%; right: 10px; }
      .flower-bg7 { top: 70%; right: 10px; }
      .flower-bg8 { bottom: 10%; left: 70%; }
    }

    /* Responsive */
    @media (max-width:980px){
      .hero{grid-template-columns:1fr; text-align:center}
      nav ul{display:none}
      form{grid-template-columns:1fr}
      .services-grid, .grid{grid-template-columns:repeat(2,1fr)}
    }
    @media (max-width:560px){
      h1{font-size:36px}
      .services-grid, .grid{grid-template-columns:1fr}
      .container{padding:20px}
    }
  </style>
</head>
<body>
  <!-- Creative Animated Flowers in Background -->
<div class="flower-bg flower-big flower-bg1 flower-glow">
  <svg viewBox="0 0 220 220" fill="none">
    <g>
      <circle cx="110" cy="110" r="38" fill="#D4AF37">
        <animate attributeName="r" values="0;38;32;38" dur="3.5s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="110" cy="40" rx="18" ry="48" fill="#B5651D">
        <animate attributeName="ry" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="40" cy="110" rx="48" ry="18" fill="#B5651D">
        <animate attributeName="rx" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="180" cy="110" rx="48" ry="18" fill="#B5651D">
        <animate attributeName="rx" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="110" cy="180" rx="18" ry="48" fill="#B5651D">
        <animate attributeName="ry" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-medium flower-bg2 flower-glow">
  <svg viewBox="0 0 120 120" fill="none">
    <g>
      <circle cx="60" cy="60" r="18" fill="#D4AF37">
        <animate attributeName="r" values="0;18;12;18" dur="2.8s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="60" cy="20" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="20" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="100" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="60" cy="100" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-small flower-bg3">
  <svg viewBox="0 0 60 60" fill="none">
    <g>
      <circle cx="30" cy="30" r="8" fill="#D4AF37">
        <animate attributeName="r" values="0;8;5;8" dur="2.2s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="30" cy="10" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="10" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="50" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="30" cy="50" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-medium flower-bg4 flower-glow">
  <svg viewBox="0 0 120 120" fill="none">
    <g>
      <circle cx="60" cy="60" r="18" fill="#D4AF37">
        <animate attributeName="r" values="0;18;12;18" dur="2.8s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="60" cy="20" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="20" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="100" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="60" cy="100" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-small flower-bg5">
  <svg viewBox="0 0 60 60" fill="none">
    <g>
      <circle cx="30" cy="30" r="8" fill="#D4AF37">
        <animate attributeName="r" values="0;8;5;8" dur="2.2s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="30" cy="10" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="10" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="50" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="30" cy="50" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-big flower-bg6 flower-glow">
  <svg viewBox="0 0 220 220" fill="none">
    <g>
      <circle cx="110" cy="110" r="38" fill="#D4AF37">
        <animate attributeName="r" values="0;38;32;38" dur="3.5s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="110" cy="40" rx="18" ry="48" fill="#B5651D">
        <animate attributeName="ry" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="40" cy="110" rx="48" ry="18" fill="#B5651D">
        <animate attributeName="rx" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="180" cy="110" rx="48" ry="18" fill="#B5651D">
        <animate attributeName="rx" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="110" cy="180" rx="18" ry="48" fill="#B5651D">
        <animate attributeName="ry" values="0;48;38;48" dur="3.5s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-small flower-bg7">
  <svg viewBox="0 0 60 60" fill="none">
    <g>
      <circle cx="30" cy="30" r="8" fill="#D4AF37">
        <animate attributeName="r" values="0;8;5;8" dur="2.2s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="30" cy="10" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="10" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="50" cy="30" rx="12" ry="4" fill="#B5651D">
        <animate attributeName="rx" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="30" cy="50" rx="4" ry="12" fill="#B5651D">
        <animate attributeName="ry" values="0;12;8;12" dur="2.2s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>
<div class="flower-bg flower-medium flower-bg8 flower-glow">
  <svg viewBox="0 0 120 120" fill="none">
    <g>
      <circle cx="60" cy="60" r="18" fill="#D4AF37">
        <animate attributeName="r" values="0;18;12;18" dur="2.8s" repeatCount="indefinite"/>
      </circle>
      <ellipse cx="60" cy="20" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="20" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="100" cy="60" rx="24" ry="8" fill="#B5651D">
        <animate attributeName="rx" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
      <ellipse cx="60" cy="100" rx="8" ry="24" fill="#B5651D">
        <animate attributeName="ry" values="0;24;18;24" dur="2.8s" repeatCount="indefinite"/>
      </ellipse>
    </g>
  </svg>
</div>

  <header>
    <div class="container nav">
      <div class="brand">Creativor</div>
      <nav>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="container hero">
      <div>
        <div class="eyebrow">Kreativitas Pembuatan Miniatur</div>
        <h1>Kursus Creativor AfterSchola</h1>
        <p class="lead">Creativor adalah wadah bagi anak-anak dan remaja yang memiliki minat dalam seni pembuatan miniatur. Program ini tidak hanya mengajarkan teknik dasar pembuatan miniatur, tetapi juga membantu siswa mengembangkan imajinasi dan daya kreativitas mereka. Dengan memanfaatkan bahan-bahan yang beragam, mereka dapat menciptakan karya unik yang memiliki nilai estetika dan artistik tinggi.</p>
        <a class="cta" href="#contact">Get Started</a>
      </div>
      <div class="card">
        <img class="hero-img" src="card.jpg" alt="Portrait">
      </div>
    </section>

    <section id="services" class="container services">
      <h2 style="font-family:Lora, serif;">Tempatnya Kreativitas dan Inovasi Bertemu!</h2>
      <p style="color:var(--muted); max-width:60ch;">Kami menghadirkan kursus Creativor yang asik dan interaktif! Setiap sesi dirancang dengan kombinasi coaching inspiratif dan latihan praktik seru. Dengan biaya yang ramah di kantong, kamu bisa belajar dengan nyaman dan menyenangkan!</p>
      <div class="services-grid" style="margin-top:18px">
        <div class="service">
          <h3>Metode Kreatif, Belajar Efektif!</h3>
          <p>Dari pemula hingga ahli, semua bisa bergabung! Materi disusun dengan sistematik dan penuh eksplorasi, bikin kamu paham Creativor dengan cara yang nggak ngebosenin!</p>
        </div>
        <div class="service">
          <h3>Belajar Interaktif, Langsung Praktik!</h3>
          <p>Metode kami dirancang agar kamu nggak cuma paham teori, tapi juga bisa langsung action! Dengan pendekatan yang aplikatif, kamu akan mengasah logika dan kemampuan problem-solving.</p>
        </div>
        <div class="service">
          <h3>Jelajahi Dunia Digital Tanpa Batas!</h3>
          <p>Mau bikin game keren atau animasi unik? Di Creativor, imajinasi kamu bisa berkembang tanpa batas! Coding bukan sekadar mengetik kode, tapi menciptakan sesuatu yang luar biasa!</p>
        </div>
        <div class="service">
          <h3>Kurikulum Interaktif</h3>
          <p>Belajar creativor dengan metode yang menyenangkan ,menumbukan kreativitas dan semangat belajar generasi muda.</p>
        </div>
        <div class="service">
          <h3>Meningkatkan kreativitas anak</h3>
          <p>Membuat anak menjadi kreatif dengan ide ide yang inspiratif.</p>
        </div>
        <div class="service">
          <h3>Metode Praktek</h3>
          <p>Menyajikan metode praktek yang menyenangkan dengan ekplorasi dan membangun miniatur dengan ide baru.</p>
        </div>
      </div>
    </section>

    <section id="portfolio" class="container portfolio">
      <h2 style="font-family:Lora, serif;">Dokumentasi</h2>
      <p style="color:var(--muted); max-width:60ch;">Selected projects — a mix of visual identity, campaigns, and product photography.</p>
      <div class="grid" style="margin-top:18px">
        <div class="item"><img src="https://images.unsplash.com/photo-1504215680853-026ed2a45def?q=80&w=1200&auto=format&fit=crop" alt="Project 1"><div class="meta"><strong>Brand Launch</strong><div style="color:var(--muted);">Identity & packaging</div></div></div>
        <div class="item"><img src="https://images.unsplash.com/photo-1497493292307-31c376b6e479?q=80&w=1200&auto=format&fit=crop" alt="Project 2"><div class="meta"><strong>Campaign Visuals</strong><div style="color:var(--muted);">Social & short video</div></div></div>
        <div class="item"><img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop" alt="Project 3"><div class="meta"><strong>Product Photography</strong><div style="color:var(--muted);">E‑commerce assets</div></div></div>
      </div>
    </section>

    <section id="contact" class="container contact">
      <h2 style="font-family:Lora, serif;">Get in touch</h2>
      <p style="color:var(--muted); max-width:60ch;">Tell us about your project. We reply within 2 business days.</p>
      <form action="contact.php" method="post" style="margin-top:18px">
        <input type="text" name="name" placeholder="Your name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" placeholder="Tell us about your project" required></textarea>
        <button type="submit" class="btn">Send Message</button>
      </form>
    </section>
  </main>

  <footer>
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap">
      <div>&copy; Creativor — All rights reserved.</div>
      <div style="color:var(--muted)">Made with ♥ — Minimalist Warm</div>
    </div>
  </footer>
</body>
</html>



<!-- FILE: contact.php -->
<?php
/* Simple contact form handler.
   - Save this file as contact.php in the same folder as index.html
   - Update $to with your email address before deploying
   - If hosting on cPanel, ensure PHP mail() is configured or use SMTP library
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim(strip_tags($_POST['subject'])) : 'New message from website';
    $message = isset($_POST['message']) ? trim(htmlspecialchars($_POST['message'])) : '';

    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        http_response_code(400);
        echo "Please complete the form.";
        exit;
    }

    // Customize destination email here
    $to = 'your-email@example.com';

    $email_subject = "[Creativor] " . $subject;
    $body = "Name: $name\n" .
            "Email: $email\n\n" .
            "Message:\n" . $message . "\n";

    $headers = "From: $name <$email>\r\n" .
               "Reply-To: $email\r\n" .
               "Content-Type: text/plain; charset=UTF-8\r\n";

    // Try sending email
    if (mail($to, $email_subject, $body, $headers)) {
        // Redirect back to homepage with a success anchor
        header('Location: index.html#contact?sent=1');
        exit;
    } else {
        http_response_code(500);
        echo "Could not send email. Please try again later.";
        exit;
    }
}
?>
