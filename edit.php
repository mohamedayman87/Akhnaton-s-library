<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل - مكتبة أخناتون</title>
    <link rel="icon" href="photo_2025-09-02_01-59-53.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #8e44ad;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
            --text-color: #333;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --border-radius: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        /* Navigation Bar */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            padding: 0.5rem 2rem;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            gap: 15px;
        }

        .logo-img {
            height: 50px;
            width: auto;
            border-radius: 5px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-title {
            font-size: 1.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .logo-subtitle {
            font-size: 0.8rem;
            opacity: 0.9;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .nav-links a:hover {
            background-color: rgba(255,255,255,0.1);
        }

        /* Main Content */
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .edit-container {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .edit-title {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: var(--dark-color);
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--secondary-color);
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .btn-back {
            background-color: var(--primary-color);
            color: white;
            margin-top: 1rem;
        }

        .btn-back:hover {
            background-color: #1a252f;
        }

        /* Messages */
        .message {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: var(--border-radius);
            text-align: center;
        }

        .message-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem 0;
            }
            
            .logo-container {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-links {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .container {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo-container">
                <!-- استبدل src بمسار صورتك الفعلي -->
                <img src="photo_2025-09-02_01-59-53.jpg" alt="شعار الحياة" class="logo-img">
                <div class="logo-text">
                   <div class="logo-title">مكتبة أخناتون</div>
                </div>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">الصفحة الرئيسية</a></li>
                <li><a href="add.php">إضافة حجز</a></li>
                <li><a href="search.php">بحث</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="edit-container">
            <h2 class="edit-title"><i class="fas fa-edit"></i> تعديل الطلب</h2>
            
            <?php
            include "db.php";
            $id = $_GET["id"];
            $query = "SELECT * FROM orders where id=$id";
            $res = mysqli_query($con, $query);
            $dta = mysqli_fetch_assoc($res);

            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $name = mysqli_real_escape_string($con, $_POST["name"]);
                $book = mysqli_real_escape_string($con, $_POST["book"]);
                $salary = mysqli_real_escape_string($con, $_POST["salary"]);
                $rest = mysqli_real_escape_string($con, $_POST["rest"]);
                
                $sql = "UPDATE orders SET name='$name', book='$book', salary='$salary', rest='$rest' WHERE id=$id";
                
                if(mysqli_query($con, $sql)){
                    echo "<div class='message message-success'>تم التعديل بنجاح</div>";
                    // Refresh data after update
                    $query = "SELECT * FROM orders where id=$id";
                    $res = mysqli_query($con, $query);
                    $dta = mysqli_fetch_assoc($res);
                } else {
                    echo "<div class='message message-error'>حدث خطأ: " . mysqli_error($con) . "</div>";
                }
            }
            ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="name">الإسم</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($dta['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="book">المذكرة</label>
                    <input type="text" id="book" name="book" value="<?php echo htmlspecialchars($dta['book']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="salary">السعر</label>
                    <input type="number" id="salary" name="salary" value="<?php echo htmlspecialchars($dta['salary']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="rest">الباقي</label>
                    <input type="number" id="rest" name="rest" value="<?php echo htmlspecialchars($dta['rest']); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
            </form>
        </div>
        
        <a href="search.php" class="btn btn-back"><i class="fas fa-arrow-right"></i> رجوع إلى البحث</a>
    </div>

    <script>
        // تأثيرات تفاعلية بسيطة
        document.addEventListener('DOMContentLoaded', function() {
            // التركيز على أول حقل إدخال عند تحميل الصفحة
            const firstInput = document.querySelector('input');
            if (firstInput) {
                setTimeout(function() {
                    firstInput.focus();
                }, 300);
            }
            
            // إضافة تأثير عند إرسال النموذج
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
                        submitBtn.disabled = true;
                    }
                });
            }
        });
    </script>
</body>
</html>