<?php
require 'config.php';

// Forma yuborilganda ma'lumotni 'arizalar' jadvaliga saqlash
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ism']) && !empty($_POST['telefon'])) {
    $stmt = $pdo->prepare("INSERT INTO arizalar (ism, telefon, xabar) VALUES (?, ?, ?)");
    $stmt->execute([
        trim($_POST['ism']),
        trim($_POST['telefon']),
        trim($_POST['xabar'] ?? '')
    ]);
    header("Location: index.php?yuborildi=1#ariza");
    exit;
}

// Yo'nalishlar va faol kurslarni bazadan olish
$kategoriyalar = $pdo->query("SELECT * FROM kurs_kategoriyalari ORDER BY id ASC")->fetchAll();
$kurslar = $pdo->query("
    SELECT k.*, kat.nomi AS kategoriya_nomi 
    FROM kurslar k 
    JOIN kurs_kategoriyalari kat ON k.kategoriya_id = kat.id 
    WHERE k.faolmi = 1 
    ORDER BY k.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O'quv Markazi va Onlayn Test Platformasi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7fb; color: #1e293b; line-height: 1.6; }
        header { background: #1e3a8a; color: #fff; padding: 18px 0; }
        .container { max-width: 1050px; margin: 0 auto; padding: 0 20px; }
        .nav { display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: 500; }
        .hero { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; padding: 55px 20px; text-align: center; }
        .hero h1 { font-size: 32px; margin-bottom: 12px; }
        .section { padding: 45px 0; }
        .section h2 { margin-bottom: 20px; color: #0f172a; font-size: 24px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .card { background: #fff; padding: 22px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .card h3 { color: #1d4ed8; margin-bottom: 8px; }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 20px; font-size: 13px; margin-bottom: 10px; }
        .form-box { max-width: 540px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
        input, textarea { width: 100%; padding: 12px; margin: 8px 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; }
        button { width: 100%; padding: 13px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .alert { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; border: 1px solid #86efac; }
    </style>
</head>
<body>

<header>
    <div class="container nav">
        <strong>EDU-PLATFORM.UZ</strong>
        <nav>
            <a href="index.php">Bosh sahifa</a>
            <a href="#yonalishlar">Yo'nalishlar</a>
            <a href="#ariza">Ariza qoldirish</a>
            <a href="login.php">Kirish</a>
        </nav>
    </div>
</header>

<div class="hero">
    <div class="container">
        <h1>Zamonaviy bilimlar va onlayn testlar platformasi</h1>
        <p>Kurslarga yoziling, bilimingizni onlayn testlar orqali sinab ko'ring va natijalaringizni kuzating.</p>
    </div>
</div>

<div class="container section" id="yonalishlar">
    <h2>O'quv yo'nalishlari</h2>
    <div class="grid">
        <?php foreach ($kategoriyalar as $kat): ?>
            <div class="card">
                <span class="badge">Yo'nalish</span>
                <h3><?= htmlspecialchars($kat['nomi']) ?></h3>
                <p>Malakali ustozlar bilan nazariy va amaliy mashg'ulotlar hamda muntazam test sinovlari.</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if (!empty($kurslar)): ?>
<div class="container section">
    <h2>Ochiq kurslar</h2>
    <div class="grid">
        <?php foreach ($kurslar as $kurs): ?>
            <div class="card">
                <span class="badge"><?= htmlspecialchars($kurs['kategoriya_nomi']) ?></span>
                <h3><?= htmlspecialchars($kurs['nomi']) ?></h3>
                <p><?= htmlspecialchars($kurs['qisqa_tavsif']) ?></p>
                <p style="margin-top: 10px;"><strong>Narxi:</strong> <?= number_format($kurs['narxi'], 0, '.', ' ') ?> so'm/oy</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="container section" id="ariza">
    <div class="form-box">
        <h2 style="text-align: center;">Bepul konsultatsiyaga yozilish</h2>
        <?php if (isset($_GET['yuborildi'])): ?>
            <div class="alert">Arizangiz muvaffaqiyatli qabul qilindi! Tez orada bog'lanamiz.</div>
        <?php endif; ?>
        <form method="POST" action="index.php">
            <label>Ism va familiyangiz</label>
            <input type="text" name="ism" placeholder="Masalan: Sardor Karimov" required>
            
            <label>Telefon raqamingiz</label>
            <input type="text" name="telefon" placeholder="+998 90 123 45 67" required>
            
            <label>Qaysi kurs yoki test bo'yicha murojaat qilyapsiz?</label>
            <textarea name="xabar" rows="3" placeholder="Izohingizni yozing..."></textarea>
            
            <button type="submit">Ariza yuborish</button>
        </form>
    </div>
</div>

</body>
</html>