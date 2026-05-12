<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/includes/config.php';

if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
$request_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$og_scheme = $is_https ? 'https' : 'http';
$script_name = (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php');
$og_page_url = $og_scheme . '://' . $request_host . $script_name;

$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($site_tagline, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#2563eb">
  <meta property="og:title" content="<?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($site_tagline, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($og_page_url, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:locale" content="tr_TR">
  <meta name="twitter:card" content="summary">
  <title><?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232563eb'/%3E%3Ctext x='16' y='22' text-anchor='middle' fill='white' font-size='15' font-family='system-ui,sans-serif' font-weight='700'%3EB%3C/text%3E%3C/svg%3E">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <a class="skip-link" href="#icerik">İçeriğe geç</a>

  <header class="site-header">
    <div class="wrap header-inner">
      <a class="logo" href="#"><?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?></a>
      <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Menüyü aç/kapat">Menü</button>
      <nav class="nav" id="site-nav" aria-label="Ana menü">
        <ul class="nav-list">
          <li><a href="#hakkimda">Hakkımda</a></li>
          <li><a href="#yetenekler">Yetenekler</a></li>
          <li><a href="#projeler">Projeler</a></li>
          <li><a href="#iletisim">İletişim</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="icerik">
    <section class="hero">
      <div class="wrap">
        <h1><?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="role"><?= htmlspecialchars($site_tagline, ENT_QUOTES, 'UTF-8') ?></p>
        <p class="motto">i am &gt; i was</p>
        <p class="lead">&ldquo;Geleceğin mimarisini bugünden kodluyorum. Karmaşık sistemleri basit çözümlere, fikirleri somut projelere dönüştürmek için buradayım.&rdquo;</p>
        <div class="hero-actions">
          <a class="btn" href="#projeler">Projelerimi Gör</a>
          <a class="btn btn-ghost" href="#iletisim">İletişime Geç</a>
        </div>
        <div class="quick-facts">
          <span class="fact-chip">Computer Engineering Student</span>
          <span class="fact-chip">Club Founder &amp; President</span>
          <span class="fact-chip">AI &amp; Cybersecurity</span>
          <span class="fact-chip">Work &amp; Travel Alumni</span>
        </div>
      </div>
    </section>

    <section id="hakkimda" class="fade-in">
      <div class="wrap">
        <h2>Hakkımda</h2>
        <div class="about-grid">
          <div class="card">
            <h3>Kısaca ben</h3>
            <p>Karabük Üniversitesi Bilgisayar Mühendisliği öğrencisiyim. Kulüp liderliği, proje üretimi ve gerçek dünya deneyimiyle teknik gelişimimi birleştiriyorum.</p>
          </div>
          <div class="card">
            <h3>Odak alanım</h3>
            <p>Temiz kod, sürdürülebilir yapı ve kullanıcı odaklı dijital ürünler. Özellikle yapay zeka, siber güvenlik ve modern web teknolojileri üzerinde çalışıyorum.</p>
          </div>
          <div class="card">
            <h3>Kariyer adımları</h3>
            <p>Staj deneyimlerim ve Microsoft eğitim kabul süreciyle uluslararası standartlarda üretim ve öğrenme disiplinimi güçlendiriyorum.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="yetenekler" class="fade-in">
      <div class="wrap">
        <h2>Yetenekler &amp; ilgi alanları</h2>
        <div class="cards">
          <article class="card">
            <h3>Kullandığım diller</h3>
            <p>C, Python, Java ve SQL ile algoritma, uygulama geliştirme ve veritabanı tarafında aktif olarak proje üretiyorum.</p>
          </article>
          <article class="card">
            <h3>Web geliştirme</h3>
            <p>HTML, CSS, JavaScript ve PHP ile sade, hızlı ve kullanıcı odaklı web arayüzleri ve içerik odaklı siteler geliştiriyorum.</p>
          </article>
          <article class="card">
            <h3>Araçlar &amp; çalışma ortamı</h3>
            <p>Git, GitHub, SQL ve Linux/Kali Linux ortamlarında proje geliştiriyor; sürüm kontrolü ve güvenlik farkındalığına önem veriyorum.</p>
          </article>
          <article class="card">
            <h3>İlgi alanları</h3>
            <p>Yapay zeka, siber güvenlik ve ölçeklenebilir sistem tasarımı konularında kendimi sürekli geliştiriyorum.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="projeler" class="fade-in">
      <div class="wrap">
        <h2>Projeler</h2>
        <div class="cards cards-projects">
          <article class="card">
            <h3>IBP Sunum (PHP)</h3>
            <p>PHP tabanlı çalışmalar yaptığım ve içerik odaklı geliştirme pratiği kazandığım proje. Web tarafı üretim sürecimi güçlendirdi.</p>
            <a href="https://github.com/bariscandasci/IBP-sunum" rel="noopener noreferrer">Projeye Git</a>
          </article>
          <article class="card">
            <h3>baris-can-dasci-web</h3>
            <p>Kişisel web projelerimde modern arayüz yaklaşımı, sade tasarım ve performans odaklı sayfa kurgusu üzerinde çalışıyorum.</p>
            <a href="https://github.com/bariscandasci/baris-can-dasci-web" rel="noopener noreferrer">Projeye Git</a>
          </article>
          <article class="card">
            <h3>ggtech</h3>
            <p>TypeScript ile sürdürdüğüm proje; modern web araçları ve düzenli commit akışıyla geliştiriliyor.</p>
            <a href="https://github.com/bariscandasci/ggtech" rel="noopener noreferrer">Projeye Git</a>
          </article>
        </div>
      </div>
    </section>

    <section id="iletisim" class="fade-in">
      <div class="wrap">
        <h2>İletişim</h2>
        <p class="lead" style="max-width:none; margin-bottom:1rem">Her türlü soru ve iş birliği teklifleriniz için bana ulaşabilirsiniz.</p>

        <?php if ($flash): ?>
          <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>" role="status">
            <?= htmlspecialchars($flash['text'], ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <div class="contact-links">
          <a href="https://bariscandasci.com" rel="noopener noreferrer">bariscandasci.com</a>
          <a href="https://github.com/bariscandasci" rel="noopener noreferrer">GitHub</a>
          <a href="https://www.linkedin.com/in/barış-can-daşci-809541340/" rel="noopener noreferrer">LinkedIn</a>
        </div>

        <form class="form-grid" method="post" action="contact.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
          <div class="contact-hp" aria-hidden="true">
            <label for="hp_company">Şirket</label>
            <input id="hp_company" name="hp_company" type="text" tabindex="-1" autocomplete="off" value="">
          </div>
          <div>
            <label for="name">Ad Soyad</label>
            <input id="name" name="name" type="text" autocomplete="name" required maxlength="120">
          </div>
          <div>
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" autocomplete="email" required maxlength="254">
          </div>
          <div>
            <label for="message">Mesaj</label>
            <textarea id="message" name="message" required maxlength="4000"></textarea>
          </div>
          <div>
            <button type="submit" class="btn">Gönder</button>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <p>&copy; <?= $site_year ?> <?= htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8') ?>. Tüm hakları saklıdır.</p>
    </div>
  </footer>

  <script src="assets/js/main.js" defer></script>
</body>
</html>
