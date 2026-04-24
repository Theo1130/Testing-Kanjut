<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to claim promo";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$promo_id = $_GET['promo_id'] ?? null;

if (!$promo_id) {
    $_SESSION['error'] = "Promo tidak ditemukan.";
    header("Location: promo.php");
    exit;
}

try {
    // Cek apakah promo exists dan masih aktif
    $promo_query = $db->prepare("
        SELECT * FROM promos 
        WHERE id = ? 
        AND is_active = 1 
        AND start_date <= NOW() 
        AND end_date >= NOW()
    ");
    $promo_query->execute([$promo_id]);
    $promo = $promo_query->fetch(PDO::FETCH_ASSOC);

    if (!$promo) {
        $_SESSION['error'] = "Promo tidak ditemukan atau sudah expired.";
        header("Location: promo.php");
        exit;
    }

    // Cek apakah sudah pernah klaim
    $claim_query = $db->prepare("SELECT * FROM promo_claims WHERE user_id = ? AND promo_id = ?");
    $claim_query->execute([$user_id, $promo_id]);

    if ($claim_query->rowCount() > 0) {
        $_SESSION['error'] = "Kamu sudah mengklaim promo ini!";
        header("Location: promo.php");
        exit;
    }

    // Cek usage limit
    if ($promo['usage_limit'] && $promo['used_count'] >= $promo['usage_limit']) {
        $_SESSION['error'] = "Promo sudah mencapai batas penggunaan.";
        header("Location: promo.php");
        exit;
    }

    // Insert klaim
    $db->beginTransaction();
    
    $insert_claim = $db->prepare("INSERT INTO promo_claims (user_id, promo_id) VALUES (?, ?)");
    $insert_claim->execute([$user_id, $promo_id]);
    
    // Update used count
    $update_promo = $db->prepare("UPDATE promos SET used_count = used_count + 1 WHERE id = ?");
    $update_promo->execute([$promo_id]);
    
    $db->commit();

    $_SESSION['success'] = "Promo berhasil diklaim! Gunakan kode <strong>" . $promo['promo_code'] . "</strong> saat checkout.";
    header("Location: promo.php");
    exit;

} catch (Exception $e) {
    $db->rollBack();
    $_SESSION['error'] = "Terjadi kesalahan sistem. Silakan coba lagi.";
    header("Location: promo.php");
    exit;
}
?>