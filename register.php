
<?php
session_start();

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "db.php";

$pageTitle = "إنشاء حساب | بوابة الطالب";
$error = "";
$name = "";
$email = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fields = [
        "name",
        "email",
        "password",
        "confirm_password",
        "csrf_token"
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field]) &&
            !is_string($_POST[$field])) {

            http_response_code(400);
            exit("الطلب غير صالح.");
        }
    }
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = "الطلب غير صالح، يرجى المحاولة مجدداً.";

    } elseif ($name === "" || $email === "" || $password === "") {
        $error = "يرجى تعبئة جميع الحقول.";

    } elseif (mb_strlen($name) > 100 || strlen($email) > 100) {
        $error = "الاسم أو البريد الإلكتروني طويل جداً.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "يرجى إدخال بريد إلكتروني صحيح.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = "يجب أن تتكون كلمة المرور من 8 إلى 72 بايت.";

    } elseif ($password !== $confirmPassword) {
        $error = "كلمتا المرور غير متطابقتين.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id FROM students WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $error = "البريد الإلكتروني مسجل مسبقاً.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO students (name, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                header("Location: login.php?registered=1");
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = "تعذر إنشاء الحساب. تحقق من البيانات وحاول مجدداً.";
            }
        }
    }
}

require_once "includes/header.php";
?>

<section class="auth-section">

    <div class="auth-card">

        <div class="auth-icon">
            <i class="bi bi-person-plus-fill"></i>
        </div>

        <h2>إنشاء حساب جديد</h2>

        <p class="auth-subtitle">
            ابدأ رحلتك التعليمية مع بوابة الطالب
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="mb-3">
                <label class="form-label">الاسم الكامل</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="أدخل اسمك الكامل"
                       maxlength="100"
                       value="<?= htmlspecialchars($name) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="name@example.com"
                       maxlength="100"
                       value="<?= htmlspecialchars($email) ?>"
                       dir="ltr"
                       required>
            </div>



            <div class="mb-3">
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

<div class="mb-4">
    <label for="confirm_password" class="form-label">
        تأكيد كلمة المرور
    </label>

    <div class="password-wrapper">
        <input
            type="password"
            name="confirm_password"
            id="confirm_password"
            class="form-control"
            placeholder="أعد إدخال كلمة المرور"
            required
        >

        <button
            type="button"
            class="password-toggle"
            onclick="togglePassword('confirm_password', this)"
            aria-label="إظهار تأكيد كلمة المرور"
        >
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>

<button type="submit" class="btn btn-primary w-100">
    <i class="bi bi-person-plus"></i>
    إنشاء الحساب
</button>


        </form>

        <div class="auth-bottom">
            لديك حساب بالفعل؟
            <a href="login.php">تسجيل الدخول</a>
        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
