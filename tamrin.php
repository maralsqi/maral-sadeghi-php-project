<?php
// ===== گرفتن نام صفحه از آدرس (مثلاً tamrin.php?page=numeric) =====
$page = $_GET['page'] ?? 'home';

// ===== ۱) آرایه عددی: لیست دروس =====
$courses = ["مباحث ویژه ۱", "معماری کامپیوتر", "مدارهای الکتریکی ۱", "پایگاه داده"];

// ===== ۲) آرایه انجمنی: نام دانشجو => کد دانشجویی =====
$codes = [
    "آناهیتا سجادی" => "4031001",
    "زهرا محسنی"    => "4031002"
];

// ===== ۳) آرایه چندبعدی: اطلاعات کامل دانشجوها =====
$students = [
    ["name" => "آناهیتا سجادی", "code" => "4031001", "grade" => 18.5],
    ["name" => "زهرا محسنی",    "code" => "4031002", "grade" => 18]
];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>سایت دانشجویان</title>
<style>
body {
    font-family: Tahoma;
    margin: 0;
    background-color: #f3efe6;
}
.container {
    width: 85%;
    margin: 25px auto;
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px #bbb;
}
header {
    background-color: #3d6b4f;
    color: white;
    text-align: center;
    padding: 18px;
}
nav {
    background-color: #5a8a6c;
    padding: 10px 15px;
}

/* ===== منوی کشویی ===== */
.menu {
    position: relative;
    display: inline-block;
}
.menu button {
    background-color: #3d6b4f;
    color: white;
    border: none;
    padding: 10px 22px;
    border-radius: 6px;
    cursor: pointer;
    font-family: Tahoma;
}
.dropdown {
    display: none;
    position: absolute;
    background-color: white;
    min-width: 190px;
    box-shadow: 0 4px 8px gray;
    z-index: 1;
}
.dropdown a {
    display: block;
    color: black;
    padding: 10px;
    text-decoration: none;
    border-bottom: 1px solid #eee;
}
.dropdown a:hover {
    background-color: #e6dcc4;
}
.menu:hover .dropdown {
    display: block;
}

main {
    padding: 30px;
    text-align: center;
    min-height: 250px;
}
h2 {
    color: #3d6b4f;
}

/* ===== جدول ===== */
table {
    margin: auto;
    width: 70%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #999;
    padding: 10px;
}
th {
    background-color: #3d6b4f;
    color: white;
}
footer {
    background-color: #2b2b2b;
    color: white;
    text-align: center;
    padding: 12px;
}
</style>
</head>
<body>

<div class="container">

<header>
    <h1>سایت دانشجویان</h1>
</header>

<nav>
    <div class="menu">
        <button>منو ▼</button>
        <div class="dropdown">
            <a href="?page=home">صفحه اصلی</a>
            <a href="?page=numeric">آرایه عددی: لیست دروس</a>
            <a href="?page=assoc">آرایه انجمنی: کد دانشجویی</a>
            <a href="?page=multi">آرایه چندبعدی: اطلاعات دانشجویان</a>
        </div>
    </div>
</nav>

<main>
<?php
if ($page == 'numeric') {

    echo "<h2>لیست دروس (آرایه عددی)</h2>";
    echo "<table><tr><th>ردیف</th><th>نام درس</th></tr>";
    for ($i = 0; $i < count($courses); $i++) {
        echo "<tr><td>" . ($i + 1) . "</td><td>" . $courses[$i] . "</td></tr>";
    }
    echo "</table>";

} elseif ($page == 'assoc') {

    echo "<h2>کد دانشجویی (آرایه انجمنی)</h2>";
    echo "<table><tr><th>نام و نام خانوادگی</th><th>کد دانشجویی</th></tr>";
    foreach ($codes as $name => $code) {
        echo "<tr><td>$name</td><td>$code</td></tr>";
    }
    echo "</table>";

} elseif ($page == 'multi') {

    echo "<h2>اطلاعات دانشجویان (آرایه چندبعدی)</h2>";
    echo "<table><tr><th>ردیف</th><th>نام و نام خانوادگی</th><th>کد دانشجویی</th><th>نمره</th></tr>";
    foreach ($students as $index => $student) {
        echo "<tr>";
        echo "<td>" . ($index + 1) . "</td>";
        echo "<td>" . $student['name'] . "</td>";
        echo "<td>" . $student['code'] . "</td>";
        echo "<td>" . $student['grade'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

} else {

    echo "<h2>به سایت دانشجویان خوش آمدید</h2>";
    echo "<p>برای دیدن اطلاعات، از منوی بالا یکی از گزینه‌ها را انتخاب کنید.</p>";

}
?>
</main>

<footer>
    <p>طراحی: مارال صادقی | درس مباحث ویژه ۱</p>
</footer>

</div>

</body>
</html>
