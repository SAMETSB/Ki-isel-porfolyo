<?php
include 'baglan.php';

if ($_POST) {
    $ad_soyad = htmlspecialchars($_POST['ad_soyad']);
    $email = htmlspecialchars($_POST['email']);
    $mesaj = htmlspecialchars($_POST['mesaj']);

    if (!empty($ad_soyad) && !empty($email) && !empty($mesaj)) {
        
        // 1. ADIM: Veritabanına Kaydet (Senin mevcut yapın)
        $ekle = $db->prepare("INSERT INTO mesajlar (ad_soyad, email, mesaj) VALUES (?, ?, ?)");
        $kaydet = $ekle->execute([$ad_soyad, $email, $mesaj]);

        if ($kaydet) {
            
            // 2. ADIM: Mail Gönder (Yeni eklediğimiz kısım)
            $kime = "samettasbasi230@gmail.com"; // <--- BURAYA KENDİ MAİLİNİ YAZ
            $konu = "Portfolyodan Yeni Mesaj: " . $ad_soyad;
            
            $mail_icerik = "Siteden yeni bir iletişim formu dolduruldu:\n\n";
            $mail_icerik .= "Gönderen: " . $ad_soyad . "\n";
            $mail_icerik .= "E-posta: " . $email . "\n";
            $mail_icerik .= "Mesaj: " . $mesaj . "\n";

            $headers = "From: " . $email . "\r\n";
            $headers .= "Reply-To: " . $email . "\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            // Maili gönder (Hata olsa bile veritabanına kaydettiğimiz için kullanıcıya başarı mesajı veriyoruz)
            @mail($kime, $konu, $mail_icerik, $headers);

            echo "<script>alert('Mesajınız başarıyla iletildi!'); window.location.href='index.php';</script>";
            
        } else {
            echo "Veritabanına kaydedilirken bir hata oluştu.";
        }
    }
}
?>