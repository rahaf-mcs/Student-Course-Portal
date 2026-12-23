
<?php

session_start();

require_once "db.php";

$pageTitle = "تسجيل الدخول | بوابة الطالب";

$error = "";
$email = "";

/* Check Student Session */

if (isset($_SESSION["student_id"])) {

    header("Location: dashboard.php");
    exit;

}

/* CSRF Protection */

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

/* Login Attempts */

if (!isset($_SESSION["login_attempts"])) {

    $_SESSION["login_attempts"] = 0;

}

if (!isset($_SESSION["login_locked_until"])) {

    $_SESSION["login_locked_until"] = 0;

}

/* Reset Expired Lock */

if (
    $_SESSION["login_locked_until"] > 0 &&
    time() >= $_SESSION["login_locked_until"]
) {

    $_SESSION["login_attempts"] = 0;
    $_SESSION["login_locked_until"] = 0;

}

/* Process Login Request */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* Validate Input Types */

    $fields = [
        "email",
        "password",
        "csrf_token"
    ];

    foreach ($fields as $field) {

        if (
            isset($_POST[$field]) &&
            !is_string($_POST[$field])
        ) {

            http_response_code(400);
            exit("الطلب غير صالح.");

        }

    }

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    /* Validate CSRF Token */

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {

        $error = "الطلب غير صالح، حاول مجدداً.";

    /* Check Temporary Login Lock */

    } elseif (time() < $_SESSION["login_locked_until"]) {

        $remainingTime = ceil(
            ($_SESSION["login_locked_until"] - time()) / 60
        );

        $error = "تم تجاوز عدد المحاولات المسموح بها. حاول بعد "
                 . $remainingTime . " دقيقة.";

    /* Validate Required Fields */

    } elseif ($email === "" || $password === "") {

        $error = "يرجى تعبئة جميع الحقول.";

    /* Validate Input Length */

    } elseif (
        strlen($email) > 100 ||
        strlen($password) > 72
    ) {

        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";

    /* Validate Email */

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "يرجى إدخال بريد إلكتروني صحيح.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id, name, email, password
                 FROM students
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->execute([$email]);

            $student = $stmt->fetch();

            /* Verify Password */

            if (
                $student &&
                password_verify(
                    $password,
                    $student["password"]
                )
            ) {

                session_regenerate_id(true);

                $_SESSION["student_id"] = (int) $student["id"];

                $_SESSION["student_name"] = $student["name"];

                $_SESSION["student_email"] = $student["email"];

                $_SESSION["csrf_token"] =
                    bin2hex(random_bytes(32));

                /* Reset Failed Attempts */

                unset(
                    $_SESSION["login_attempts"],
                    $_SESSION["login_locked_until"]
                );

                header("Location: dashboard.php");
                exit;

            } else {

                $_SESSION["login_attempts"]++;

                /* Temporary Lock After 5 Attempts */

                if ($_SESSION["login_attempts"] >= 5) {

                    $_SESSION["login_locked_until"] =
                        time() + 300;

                    $error = "تم تجاوز عدد المحاولات المسموح بها. حاول بعد 5 دقائق.";

                } else {

                    $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";

                }

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "حدث خطأ أثناء تسجيل الدخول. حاول مجدداً.";

        }

    }

}

require_once "includes/header.php";

?>

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-icon">

            <i class="bi bi-person-circle"></i>

        </div>

        <h2>تسجيل الدخول</h2>

        <p class="auth-subtitle">

            مرحباً بعودتك إلى بوابة الطالب

        </p>

        <?php if (
            isset($_GET["registered"]) &&
            $_GET["registered"] === "1"
        ): ?>

            <div class="alert alert-success">

                <i class="bi bi-check-circle"></i>

                تم إنشاء حسابك بنجاح، يمكنك تسجيل الدخول الآن.

            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert alert-danger">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
            >

            <div class="mb-3">

                <label for="email" class="form-label">

                    البريد الإلكتروني

                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="name@example.com"
                    value="<?= htmlspecialchars($email) ?>"
                    maxlength="100"
                    autocomplete="email"
                    dir="ltr"
                    required
                >

            </div>

            <div class="mb-4">

                <label for="password" class="form-label">

                    كلمة المرور

                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="أدخل كلمة المرور"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password', this)"
                        aria-label="إظهار كلمة المرور"
                    >

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
            >

                <i class="bi bi-box-arrow-in-right"></i>

                تسجيل الدخول

            </button>

        </form>

        <div class="auth-bottom">

            ليس لديك حساب؟

            <a href="register.php">

                إنشاء حساب جديد

            </a>

        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
