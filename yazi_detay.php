<?php 
include 'baglan.php'; 

if(!isset($_GET['id']) || empty($_GET['id'])){ header("Location: index.php"); exit; }
$id = $_GET['id'];
$sorgu = $db->prepare("SELECT * FROM projeler WHERE id = ?");
$sorgu->execute([$id]);
$proje = $sorgu->fetch(PDO::FETCH_ASSOC);
if(!$proje){ header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $proje['AİRNEST YOLCU SİTESİ']; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: #050505; color: #fff; overflow-x: hidden; }

        .bg-slider {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100vh;
            z-index: -1;
            filter: brightness(0.8); 
        }
        .swiper-img { width: 100%; height: 100vh; object-fit: cover; }

        .main-content {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 50px 8%;
            background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.2) 50%, transparent 100%);
        }

        .glass-card {
            max-width: 650px;
            padding: 40px;
            backdrop-filter: blur(15px);
            background: rgba(0, 0, 0, 0.5); 
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
        }

        .back-btn {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 20px;
            transition: 0.3s;
            font-weight: 600;
        }
        .back-btn:hover { color: #fff; }

        .project-title {
            font-size: 3.5rem; /* Biraz küçülttüm ki yeni bilgilerle dengelensin */
            font-weight: 900;
            line-height: 1;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #fff, #60A5FA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- YENİ: HİKAYE VE ÇÖZÜM BÖLÜMÜ --- */
        .project-story {
            margin-bottom: 30px;
            border-left: 3px solid #60A5FA;
            padding-left: 20px;
        }
        .story-item { margin-bottom: 20px; }
        .story-item h4 { 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            color: #60A5FA; 
            letter-spacing: 1px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .story-item p { font-size: 1.05rem; color: rgba(255,255,255,0.9); line-height: 1.5; }

        .feature-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }
        .feature-box span { color: #60A5FA; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; }
        .feature-box p { font-size: 0.95rem; color: #fff; }

        .actions { display: flex; gap: 20px; }
        .btn {
            padding: 15px 30px;
            border-radius: 100px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.4s;
            font-size: 0.9rem;
        }
        .btn-main { background: #fff; color: #000; }
        .btn-main:hover { background: #60A5FA; color: #fff; transform: translateY(-5px); }

        .footer-info {
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
        }

        @media (max-width: 768px) {
            .project-title { font-size: 2.5rem; }
            .feature-list { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="bg-slider">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="img/<?php echo $proje['resim_url']; ?>" class="swiper-img"></div>
                <?php 
                if(!empty($proje['slider_resimler'])){
                    $resimler = explode(',', $proje['slider_resimler']);
                    foreach($resimler as $r){
                        echo "<div class='swiper-slide'><img src='img/".trim($r)."' class='swiper-img'></div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <main class="main-content">
        <div class="glass-card">
            <a href="index.php" class="back-btn">← PORTFOLYO</a>
            
            <h1 class="project-title"><?php echo $proje['proje_adi']; ?></h1>
            
            <div class="project-story">
                <div class="story-item">
                    <h4><i class="fas fa-bullseye"></i> Neden Geliştirildi?</h4>
                    <p>Bu proje, uçuş, otel ve kiralık araba rezervasyonlarını tek bir platformda birleştirmeyi amaçlayan bir web uygulamasıdır. Kullanıcıların seyahat planlamalarını daha kolay ve hızlı bir şekilde tamamlamasını sağlamak için tasarlanmıştır.
<ul>

<li>Uçuş Rezervasyonu: Gideceğiniz yere en uygun uçuşları bulun ve rezervasyonunuzu yapın.</li>
<li>Otel Rezervasyonu: Konaklayacağınız otelleri keşfedin ve oda ayırtın.</li>
<li>Kiralık Araba: Seyahatiniz boyunca kullanabileceğiniz araçları kiralayın.</li>
<li>Hepsi Bir Arada Çözüm: Tüm seyahat ihtiyaçlarınızı tek bir yerden yönetin.</li>

</p>
                </div>
                <div class="story-item">
                    <h4><i class="fas fa-magic"></i> Ne Çözüm Sunuyor?</h4>
                    <p>Bu proje, seyahat planlama sürecindeki karmaşıklığı azaltmak ve kullanıcıya sorunsuz bir deneyim sunmak amacıyla geliştirilmiştir. Kullanıcı arayüzü basit ve anlaşılır olacak şekilde tasarlanmıştır.

</p>
                </div>
            </div>

            <div class="feature-list">
                <div class="feature-box">
                    <span>01. UÇUŞ</span>
                    <p>Akıllı rota optimizasyonu.</p>
                </div>
                <div class="feature-box">
                    <span>02. OTEL</span>
                    <p>Geniş konaklama veritabanı.</p>
                </div>
                <div class="feature-box">
                    <span>03. ARAÇ</span>
                    <p>Hızlı kiralama modülü.</p>
                </div>
                <div class="feature-box">
                    <span>04. DENEYİM</span>
                    <p>Minimalist ve hızlı arayüz.</p>
                </div>
            </div>

            <div class="actions">
                <?php if(!empty($proje['github_link'])): ?>
                    <a href="<?php echo $proje['github_link']; ?>" target="_blank" class="btn btn-main">
                        <i class="fab fa-github"></i> GITHUB'DA İNCELE
                    </a>
                <?php endif; ?>
            </div>

            <div class="footer-info">
                GELİŞTİRİCİ: SAMET TAŞBAŞI / MEZUNİYET PROJESİ
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: "fade",
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            speed: 1500
        });
    </script>
</body>
</html>