<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Me - Nguyễn Tấn Anh</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="https://i.ibb.co/KcpwjMTx/Screenshot-2025-12-05-005415-removebg-preview.png" type="image/x-icon">
    
    <style>
        /* ===== DESIGN SYSTEM ===== */
        :root {
            --primary: #0f172a;
            --secondary: #1e293b;
            --tertiary: #334155;
            --accent: #06b6d4;
            --accent-hover: #0891b2;
            --text-light: #e2e8f0;
            --text-muted: #94a3b8;
            --border: #334155;
            --success: #10b981;
            --error: #ef4444;
        }

        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            background: var(--primary);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* ===== LIGHT MODE ===== */
        body.light {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #0f172a;
        }

        body.light .contact-container {
            background: white;
            border-color: #e2e8f0;
        }

        body.light .contact-form input,
        body.light .contact-form textarea {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light .contact-form input::placeholder,
        body.light .contact-form textarea::placeholder {
            color: #94a3b8;
        }

        body.light .contact-form input:focus,
        body.light .contact-form textarea:focus {
            border-color: #06b6d4;
            background: white;
        }

        body.light .submit-btn {
            background: #06b6d4;
        }

        body.light .submit-btn:hover {
            background: #0891b2;
        }

        body.light .back-btn {
            color: #0891b2;
        }

        body.light .back-btn:hover {
            color: #06b6d4;
        }

        body.light .theme-toggle {
            background: #e2e8f0;
            color: #0f172a;
        }

        body.light .theme-toggle:hover {
            background: #cbd5e1;
        }

        /* ===== CONTAINER ===== */
        .contact-container {
            background: var(--secondary);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 60px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.15);
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .contact-header h1 {
            font-size: 42px;
            font-weight: 800;
            color: var(--text-light);
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .contact-header p {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .contact-header .accent-line {
            width: 80px;
            height: 3px;
            background: var(--accent);
            margin: 20px auto 0;
            border-radius: 2px;
        }

        /* ===== FORM ===== */
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-form input,
        .contact-form textarea {
            background: var(--tertiary);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 14px 18px;
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .contact-form input::placeholder,
        .contact-form textarea::placeholder {
            color: var(--text-muted);
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--accent);
            background: rgba(6, 182, 212, 0.05);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 140px;
        }

        .submit-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 12px;
        }

        .submit-btn:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* ===== MESSAGES ===== */
        .success-message {
            background: rgba(16, 185, 129, 0.15);
            border: 2px solid var(--success);
            color: #86efac;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideDown 0.4s ease-out;
        }

        .success-message i {
            font-size: 20px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.15);
            border: 2px solid var(--error);
            color: #fca5a5;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: shake 0.4s ease-out;
        }

        .error-message i {
            font-size: 20px;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* ===== BUTTONS ===== */
        .controls {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            color: var(--accent-hover);
            transform: translateX(-4px);
        }

        .theme-toggle {
            background: var(--tertiary);
            border: 1px solid var(--border);
            color: var(--text-light);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            transform: scale(1.1);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .contact-container {
                padding: 40px 24px;
            }

            .contact-header h1 {
                font-size: 32px;
            }

            .contact-header p {
                font-size: 14px;
            }

            .contact-form {
                gap: 18px;
            }

            .controls {
                margin-top: 24px;
                padding-top: 20px;
            }
        }

        @media (max-width: 480px) {
            .contact-container {
                padding: 30px 20px;
                border-radius: 16px;
            }

            .contact-header h1 {
                font-size: 28px;
            }

            .contact-header p {
                font-size: 13px;
            }

            .contact-form input,
            .contact-form textarea {
                padding: 12px 14px;
                font-size: 14px;
            }

            .submit-btn {
                padding: 14px 24px;
                font-size: 14px;
            }

            .back-btn {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>


<?php
// ================== CẤU HÌNH DATABASE ==================
$host = "sql102.infinityfree.com";
$user = "if0_40553548";
$pass = "0975372230Soai";
$db   = "if0_40553548_tananh";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<div class='error-message'><i class='fas fa-times-circle'></i>Lỗi kết nối: " . mysqli_connect_error() . "</div>");
}

// ================== XỬ LÝ GỬI FORM ==================
$sent = false;
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name  = trim($_POST["user"] ?? "");
    $msg   = trim($_POST["message"] ?? "");

    if($name !== "" && $msg !== ""){
        // Sử dụng Prepared Statement để bảo mật
        $sql = "INSERT INTO message (message, user, trangthai) VALUES (?, ?, 1)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $msg, $name);
        
        if(mysqli_stmt_execute($stmt)) {
            $sent = true;
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại!";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Vui lòng nhập đầy đủ thông tin trước khi gửi!";
    }
}
mysqli_close($conn);
?>

    <div class="contact-container">
        <div class="contact-header">
            <h1>Let's Connect</h1>
            <p>Send me a message and I'll get back to you as soon as possible.</p>
            <div class="accent-line"></div>
        </div>

        <?php if ($sent): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <span>Message sent successfully! I'll contact you soon.</span>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <div class="form-group">
                <label for="user">Your Name</label>
                <input 
                    type="text" 
                    id="user" 
                    name="user" 
                    placeholder="John Doe" 
                    required
                    autocomplete="name"
                >
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea 
                    id="message" 
                    name="message" 
                    placeholder="Share your thoughts, questions, or proposal..." 
                    required
                    autocomplete="off"
                ></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>

        <div class="controls">
            <a href="index.html" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Portfolio
            </a>
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>

    <script>
        // Dark/Light Mode
        const htmlElement = document.documentElement;
        const savedTheme = localStorage.getItem('contact-theme') || 'dark';
        document.body.classList.add(savedTheme);

        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const currentTheme = document.body.classList.contains('dark') ? 'dark' : 'light';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                document.body.classList.remove(currentTheme);
                document.body.classList.add(newTheme);
                localStorage.setItem('contact-theme', newTheme);
                
                const icon = themeToggle.querySelector('i');
                if (icon) {
                    icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                }
            });

            // Update icon on load
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        }

        // Keyboard shortcut: Ctrl+T for theme toggle
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 't') {
                e.preventDefault();
                themeToggle.click();
            }
        });

        // Show success message for 5 seconds then hide
        const successMsg = document.querySelector('.success-message');
        if (successMsg) {
            setTimeout(() => {
                successMsg.style.transition = 'opacity 0.3s ease';
                successMsg.style.opacity = '0';
                setTimeout(() => {
                    successMsg.style.display = 'none';
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>
