<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتبة أخناتون - النظام الإداري</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Styles */
        header {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow);
            text-align: center;
            margin-bottom: 2rem;
            width: 100%;
            backdrop-filter: blur(10px);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-left: 10px;
        }

        .logo-text {
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--primary-color);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .subtitle {
            color: var(--secondary-color);
            font-size: 1.2rem;
            margin-top: 0.5rem;
        }

        /* Main Content */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            width: 100%;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
        }

        .card-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .card-desc {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--secondary-color);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s ease;
            border: 2px solid var(--secondary-color);
            box-shadow: 0 4px 10px rgba(142, 68, 173, 0.3);
        }

        .btn:hover {
            background: transparent;
            color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(142, 68, 173, 0.4);
        }

        .btn-add {
            background: var(--success-color);
            border-color: var(--success-color);
            box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);
        }

        .btn-add:hover {
            color: var(--success-color);
            box-shadow: 0 6px 15px rgba(39, 174, 96, 0.4);
        }

        /* Footer */
        footer {
            margin-top: 3rem;
            text-align: center;
            color: white;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .card {
                padding: 1.5rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.6s ease-out;
        }

        .card:nth-child(2) {
            animation-delay: 0.2s;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-book-open logo-icon"></i>
                <h1 class="logo-text">مكتبة أخناتون</h1>
            </div>
            <p class="subtitle">النظام الإداري المتكامل لإدارة الطلبات والمبيعات</p>
        </header>

        <div class="dashboard">
            <div class="card">
                <i class="fas fa-plus-circle card-icon"></i>
                <h2 class="card-title">إضافة حجز جديد</h2>
                <p class="card-desc">أضف طلبات جديدة إلى النظام وسجل كافة التفاصيل والمعلومات المطلوبة</p>
                <a href="add.php" class="btn btn-add">إضافة حجز <i class="fas fa-arrow-left"></i></a>
            </div>

            <div class="card">
                <i class="fas fa-search card-icon"></i>
                <h2 class="card-title">بحث متقدم</h2>
                <p class="card-desc">ابحث في قاعدة البيانات عن الطلبات والعملاء </p>
                <a href="search.php" class="btn">بحث <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>

        <footer>
            <p>© 2023 مكتبة أخناتون - جميع الحقوق محفوظة</p>
            <p>تم التطوير بواسطة MO AYMAN</p>
        </footer>
    </div>

    <script>
        // تأثيرات تفاعلية بسيطة
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.querySelector('.card-icon').style.transform = 'scale(1.1)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.querySelector('.card-icon').style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>