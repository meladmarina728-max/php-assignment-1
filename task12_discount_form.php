
<?php
// ==========================================================
// مسألة 12: فورم حساب السعر الكلي والخصم (GET / POST)
// شغليه على XAMPP / Laragon أو أي local server بتاعتك
// ==========================================================

$totalBeforeDiscount = null;
$discountValue = null;
$totalAfterDiscount = null;
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // ---------- تحقق إن المدخلات أرقام ----------
    if (!is_numeric($price) || !is_numeric($quantity)) {
        $errorMessage = "لازم تدخل أرقام بس في الحقلين، مش حروف!";
    }
    // ---------- تحقق إن الأرقام مش سالبة ----------
    elseif ($price < 0 || $quantity < 0) {
        $errorMessage = "مينفعش تدخل أرقام سالبة!";
    } else {
        $price = floatval($price);
        $quantity = intval($quantity);

        $totalBeforeDiscount = $price * $quantity;

        // ---------- حساب نسبة الخصم ----------
        if ($totalBeforeDiscount < 1000) {
            $discountPercent = 0.10; // 10%
        } else {
            $discountPercent = 0.15; // 15%
        }

        $discountValue = $totalBeforeDiscount * $discountPercent;
        $totalAfterDiscount = $totalBeforeDiscount - $discountValue;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حاسبة الخصم</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .box { background: #fff; max-width: 400px; margin: auto; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        input[type=text] { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #2e86de; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; font-weight: bold; }
        .result { margin-top: 15px; background: #eafaf1; padding: 15px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>حاسبة السعر والخصم</h2>

        <form method="POST" action="">
            <label>سعر المنتج:</label>
            <input type="text" name="price" placeholder="مثال: 250">

            <label>عدد القطع:</label>
            <input type="text" name="quantity" placeholder="مثال: 3">

            <button type="submit">احسب</button>
        </form>

        <?php if ($errorMessage != ""): ?>
            <p class="error"><?php echo $errorMessage; ?></p>
        <?php endif; ?>

        <?php if ($totalBeforeDiscount !== null): ?>
            <div class="result">
                <p>السعر الكلي قبل الخصم: <?php echo $totalBeforeDiscount; ?> ج</p>
                <p>قيمة الخصم: <?php echo $discountValue; ?> ج</p>
                <p><strong>السعر الكلي بعد الخصم: <?php echo $totalAfterDiscount; ?> ج</strong></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>