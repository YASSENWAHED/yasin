<?php
session_start();

// بيانات الدخول الافتراضية (يمكنك تغييرها)
$correct_username = "admin";
$correct_password = "123";

// معالجة طلب تسجيل الدخول
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $correct_username && $pass === $correct_password) {
        $_SESSION['is_admin'] = true;
        header("Location: admin.php"); // إعادة توجيه لمنع إعادة إرسال النموذج
        exit;
    } else {
        $login_error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}

// معالجة طلب تسجيل الخروج
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// معالجة إضافة الكتاب (هنا تضع كود الإدخال لقاعدة البيانات)
if (isset($_POST['add_book']) && isset($_SESSION['is_admin'])) {
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $grade = $_POST['grade'];
    $term = $_POST['term'];
    
    // محاكاة لنجاح العملية
    $success_message = "تمت إضافة كتاب ($title) لمادة ($subject) بنجاح!";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | مكتبة الآفاق</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        
        :root {
            --bg-dark: #0a0f1a;
            --card-bg: #111827;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --danger: #ef4444;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 500px;
            margin: 50px auto;
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.5);
            border: 1px solid #1f2937;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #374151;
            background-color: #1f2937;
            color: var(--text-main);
            font-family: 'Cairo', sans-serif;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            font-family: 'Cairo', sans-serif;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-danger {
            background-color: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
            margin-top: 20px;
        }

        .btn-danger:hover {
            background-color: var(--danger);
            color: white;
        }

        .alert {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        .alert-error {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid var(--danger);
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid #10b981;
        }

        .footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php if (!isset($_SESSION['is_admin'])): ?>
            <h2>تسجيل الدخول للإدارة</h2>
            
            <?php if (isset($login_error)) echo "<div class='alert alert-error'>$login_error</div>"; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" class="form-control" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">دخول</button>
            </form>

        <?php else: ?>
            <h2>إضافة كتاب جديد</h2>

            <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>اسم الكتاب</label>
                    <input type="text" name="title" class="form-control" placeholder="مثال: كتاب الأضواء" required>
                </div>

                <div class="form-group">
                    <label>المادة (اكتب اسم المادة)</label>
                    <input type="text" name="subject" class="form-control" placeholder="مثال: عربي، إنجليزي، فيزياء..." required>
                </div>

                <div class="form-group">
                    <label>الصف الدراسي</label>
                    <select name="grade" class="form-control" required>
                        <option value="">-- اختر الصف --</option>
                        <option value="1_prep">الأول الإعدادي</option>
                        <option value="2_prep">الثاني الإعدادي</option>
                        <option value="3_prep">الثالث الإعدادي</option>
                        <option value="1_sec">الأول الثانوي</option>
                        <option value="2_sec">الثاني الثانوي</option>
                        <option value="3_sec">الثالث الثانوي</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>الفصل الدراسي</label>
                    <select name="term" class="form-control" required>
                        <option value="term_1">الفصل الدراسي الأول</option>
                        <option value="term_2">الفصل الدراسي الثاني</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>رابط التحميل (ملف الـ PDF)</label>
                    <input type="url" name="download_url" class="form-control" placeholder="https://..." required>
                </div>

                <button type="submit" name="add_book" class="btn btn-primary">إضافة الكتاب الآن</button>
            </form>

            <form method="GET" action="">
                <button type="submit" name="logout" value="1" class="btn btn-danger">تسجيل الخروج</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> مكتبة الآفاق - تطوير: Yassen Wahed
    </div>

</body>
</html>
