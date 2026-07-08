
<?php
// ==========================================================
// Assignment (1) - Solutions 1 to 11
// شغّليه من التيرمنال بالأمر: php solutions_1_to_11.php
// أو حطيه في XAMPP/Laragon وافتحيه من المتصفح
// ==========================================================


// -------------------- مسألة 1: if / else --------------------
echo "===== مسألة 1: if/else (Age Check) =====\n";

function checkAge($age) {
    if ($age >= 18) {
        echo "تم قبول تسجيل الدخول ✅\n";
    } else {
        echo "عذرًا، غير مسموح لك بتسجيل الدخول ❌\n";
    }
}

checkAge(20); // تجربة
checkAge(15); // تجربة


// -------------------- مسألة 2: function (2 parameters) --------------------
echo "\n===== مسألة 2: Function بترجع ضرب وفرق وقسمة =====\n";

function calcNumbers($a, $b) {
    $multiply = $a * $b;
    $difference = $a - $b;
    $division = $b != 0 ? $a / $b : "غير معرّف (قسمة على صفر)";

    echo "الضرب: $multiply\n";
    echo "الفرق: $difference\n";
    echo "القسمة: $division\n";
}

calcNumbers(10, 5);


// -------------------- مسألة 3: function with array --------------------
echo "\n===== مسألة 3: Function بترجع مجموع الأرراي =====\n";

function sumArray($arr) {
    $sum = 0;
    foreach ($arr as $num) {
        $sum += $num;
    }
    return $sum;
}

$numbers = [1, 2, 3, 4, 5];
echo "المجموع: " . sumArray($numbers) . "\n";


// -------------------- مسألة 4: search (زي السيشن) --------------------
echo "\n===== مسألة 4: Search عن فيلم =====\n";

function searchFilm($films, $keyword) {
    $found = "no";
    foreach ($films as $film) {
        if ($film == $keyword) {
            $found = "yes";
            break; // اخرج من اللوب أول ما تلاقيه
        }
    }
    return $found;
}

$films = ["Fast", "Predestination", "Persuit", "Prestige"];
$keyword = "avatar";
echo searchFilm($films, $keyword) . "\n"; // no


// -------------------- مسألة 5: Bubble Sort --------------------
echo "\n===== مسألة 5: RouteBubble (Bubble Sort) =====\n";

function RouteBubble($arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                // swap
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

$toSort = [6, 4, 9, 3, 12, 8, 7];
$sorted = RouteBubble($toSort);
echo implode(" ", $sorted) . "\n";


// -------------------- مسألة 6: max --------------------
echo "\n===== مسألة 6: أكبر رقم في الأرراي =====\n";

function getMax($arr) {
    $max = $arr[0];
    foreach ($arr as $num) {
        if ($num > $max) {
            $max = $num;
        }
    }
    return $max;
}

$tests = [5, 4, 9, 3, 1, 7, 5, 8, 6];
echo "أكبر رقم: " . getMax($tests) . "\n"; // 9


// -------------------- مسألة 7: counting --------------------
echo "\n===== مسألة 7: عدد تكرار الفيلم =====\n";

function countFilm($films, $keyword) {
    $count = 0;
    foreach ($films as $film) {
        if ($film == $keyword) {
            $count++;
        }
    }
    return $count;
}

$films2 = ["avatar", "Prestige", "avatar", "Prestige"];
echo countFilm($films2, "avatar") . "\n"; // 2


// -------------------- مسألة 8: Random Password --------------------
echo "\n===== مسألة 8: RouteRandomPass =====\n";

function RouteRandomPass($length) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $randomString = '';
    $charLength = strlen($characters);
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charLength - 1)];
    }
    return $randomString;
}

echo RouteRandomPass(8) . "\n";


// -------------------- مسألة 9: Boolean check --------------------
echo "\n===== مسألة 9: Boolean check (for) =====\n";

$tests9 = [1, "tariq", 1.5, true, 7, 's', false];

// الطريقة الأولى: for
for ($i = 0; $i < count($tests9); $i++) {
    echo is_bool($tests9[$i]) ? "Yes\n" : "No\n";
}

echo "\n===== مسألة 9: Boolean check (while) =====\n";

// الطريقة التانية: while
$j = 0;
while ($j < count($tests9)) {
    echo is_bool($tests9[$j]) ? "Yes\n" : "No\n";
    $j++;
}


// -------------------- مسألة 10: sorting --------------------
echo "\n===== مسألة 10: Sorting =====\n";

$tests10 = [6, 4, 9, 3, 12, 8, 7];
sort($tests10); // بترتب تصاعدي وتعدل الأرراي نفسه
echo implode(" ", $tests10) . "\n"; // 3 4 6 7 8 9 12


// -------------------- مسألة 11: same values --------------------
echo "\n===== مسألة 11: القيم المشتركة بين ارايين =====\n";

$arr1 = ['a', 'b', 'c', 'd'];
$arr2 = ['c', 'd', 'e', 'f'];

$common = array_intersect($arr1, $arr2);
echo implode(" - ", $common) . "\n"; // c - d

?>