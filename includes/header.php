
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Check Student Login */

$isLoggedIn = isset($_SESSION["student_id"]);

/* Generate CSRF Token */

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

/* Read Theme Preference From Cookie */

$theme = $_COOKIE["theme"] ?? "light";

if (!in_array($theme, ["light", "dark"], true)) {

    $theme = "light";

}

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl" data-bs-theme="<?= $theme ?>">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? "بوابة الطالب") ?>
    </title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark main-navbar"
     data-bs-theme="dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">

            <i class="bi bi-mortarboard-fill"></i>

            بوابة الطالب

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="فتح قائمة التنقل"
        >

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">

                    <a class="nav-link" href="index.php">

                        الرئيسية

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="courses.php">

                        المقررات الدراسية

                    </a>

                </li>

                <?php if ($isLoggedIn): ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="dashboard.php">

                            لوحة التحكم

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">

                <!-- Theme Toggle Button -->

                <button
                    type="button"
                    id="themeToggle"
                    class="btn btn-outline-light theme-toggle"
                    aria-label="<?= $theme === "dark"
                        ? "تفعيل الوضع النهاري"
                        : "تفعيل الوضع الليلي" ?>"
                    title="<?= $theme === "dark"
                        ? "تفعيل الوضع النهاري"
                        : "تفعيل الوضع الليلي" ?>"
                >

                    <i id="themeIcon"
                       class="bi <?= $theme === "dark"
                           ? "bi-sun-fill"
                           : "bi-moon-stars-fill" ?>">
                    </i>

                </button>

                <?php if ($isLoggedIn): ?>

                    <span class="text-white">

                        <i class="bi bi-person-circle"></i>

                        <?= htmlspecialchars(
                            $_SESSION["student_name"]
                        ) ?>

                    </span>

                    <form method="POST"
                          action="logout.php"
                          class="m-0">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION["csrf_token"]
                            ) ?>"
                        >

                        <button type="submit"
                                class="btn btn-outline-light">

                            <i class="bi bi-box-arrow-right"></i>

                            تسجيل الخروج

                        </button>

                    </form>

                <?php else: ?>

                    <a href="login.php"
                       class="btn btn-outline-light">

                        تسجيل الدخول

                    </a>

                    <a href="register.php"
                       class="btn btn-primary">

                        إنشاء حساب

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</nav>
