<?php
session_start();
require_once 'config.php';

// Standart kirish paroli (Render'da ADMIN_PASS o'zgaruvchisi kiritilsa, o'shani oladi)
$admin_parol = getenv('ADMIN_PASS') ?: 'admin12345';
$xato = '';

if (isset($_GET['chiqish'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['parol'])) {
    if (hash_equals((string)$admin_parol, (string)$_POST['parol'])) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $xato = "Parol noto'g'ri kiritildi!";
    }
}

$kirganmi = !empty($_SESSION['admin_logged_in']);
$arizalar = [];
$ustunlar = [];
$id_ustun = null;
$baza_xato = '';

if ($kirganmi) {
    try {
        $stmt = $pdo->query("SELECT * FROM arizalar");
        $arizalar = array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));

        if (!empty($arizalar)) {
            $ustunlar = array_keys($arizalar[0]);
            $id_ustun = $ustunlar[0];
        }

        if (isset($_GET['ochirish']) && $id_ustun !== null) {
            $del = $pdo->prepare("DELETE FROM arizalar WHERE `$id_ustun` = ?");
            $del->execute([$_GET['ochirish']]);
            header("Location: admin.php");
            exit;
        }
    } catch (PDOException $e) {
        $baza_xato = "Ma'lumotlarni o'qishda xatolik: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Arizalar</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f3f6fb; color: #1e293b; }
        .navbar { background: #1e3a8a; color: #fff; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 20px; }
        .navbar a { color: #fff; text-decoration: none; margin-left: 16px; font-size: 14px; background: rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 8px; }
        .navbar a:hover { background: rgba(255,255,255,0.25); }
        .container { max-width: 1100px; margin: 32px auto; padding: 0 16px; }
        .login-box { max-width: 380px; margin: 80px auto; background: #fff; padding: 32px; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
        .login-box h2 { margin-bottom: 18px; text-align: center; color: #1e3a8a; }
        .login-box input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 14px; font-size: 15px; }
        .btn { width: 100%; padding: 12px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #1d4ed8; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; text-align: center; }
        .card { background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 6px 20px rgba(0,0,0,0.05); overflow-x: auto; }
        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .badge { background: #dbeafe; color: #1e40af; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; color: #475569; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        tr:hover { background: #f8fafc; }
        .del-btn { color: #dc2626; text-decoration: none; font-weight: 600; padding: 5px 10px; border-radius: 6px; background: #fef2f2; }
        .del-btn:hover { background: #fee2e2; }
        .empty { text-align: center; padding: 40px; color: #64748b; }
    </style>
</head>
<body>

<?php if (!$kirganmi): ?>
    <div class="login-box">
        <h2>Admin panelga kirish</h2>
        <?php if ($xato): ?>
            <div class="error"><?= htmlspecialchars($xato) ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="password" name="parol" placeholder="Admin parolini kiriting" required>
            <button type="submit" class="btn">Kirish</button>
        </form>
        <p style="text-align:center; margin-top:14px;"><a href="index.php" style="color:#64748b; font-size:13px; text-decoration:none;">← Bosh sahifaga qaytish</a></p>
    </div>
<?php else: ?>
    <div class="navbar">
        <h1>EDU-PLATFORM.UZ — Admin Panel</h1>
        <div>
            <a href="index.php">Saytga o'tish</a>
            <a href="admin.php?chiqish=1">Chiqish</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="header-row">
                <h2>Kelib tushgan arizalar</h2>
                <span class="badge">Jami: <?= count($arizalar) ?> ta</span>
            </div>

            <?php if ($baza_xato): ?>
                <div class="error"><?= htmlspecialchars($baza_xato) ?></div>
            <?php elseif (empty($arizalar)): ?>
                <div class="empty">Hozircha hech qanday ariza kelib tushmagan.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($ustunlar as $ustun): ?>
                                <th><?= htmlspecialchars($ustun) ?></th>
                            <?php endforeach; ?>
                            <th>Amal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($arizalar as $qator): ?>
                            <tr>
                                <?php foreach ($ustunlar as $ustun): ?>
                                    <td><?= htmlspecialchars((string)($qator[$ustun] ?? '')) ?></td>
                                <?php endforeach; ?>
                                <td>
                                    <a class="del-btn" href="admin.php?ochirish=<?= urlencode((string)$qator[$id_ustun]) ?>" onclick="return confirm('Ushbu arizani o\'chirmoqchimisiz?')">O'chirish</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

</body>
</html>
