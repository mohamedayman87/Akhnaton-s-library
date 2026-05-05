<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بحث - مكتبة أخناتون</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .search-container {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .search-title {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .search-options {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
        }

        .search-option {
            padding: 0.5rem 1rem;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .search-option.active {
            background-color: var(--secondary-color);
            color: white;
        }

        .search-form {
            display: none;
        }

        .search-form.active {
            display: block;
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

        /* Tables */
        .table-container {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: right;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        /* Action Links */
        .action-links {
            display: flex;
            gap: 0.5rem;
        }

        .action-links a {
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .edit-link {
            background-color: var(--secondary-color);
            color: white;
        }

        .edit-link:hover {
            background-color: #6c3483;
        }

        .delete-link {
            background-color: var(--accent-color);
            color: white;
        }

        .delete-link:hover {
            background-color: #c0392b;
        }

        /* Messages */
        .message {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: var(--border-radius);
            text-align: center;
        }

        .message-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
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
            
            .search-options {
                flex-direction: column;
            }
            
            th, td {
                padding: 0.5rem;
                font-size: 0.9rem;
            }
            
            .action-links {
                flex-direction: column;
                gap: 0.5rem;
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
                <li><a href="search.php" style="background-color: rgba(255,255,255,0.2);">بحث</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="search-container">
            <h2 class="search-title"><i class="fas fa-search"></i> بحث عن الطلبات</h2>
            
            <div class="search-options">
                <div class="search-option active" data-target="name-search">البحث بالإسم</div>
                <div class="search-option" data-target="book-search">البحث بالمذكرة</div>
            </div>
            
            <!-- نموذج البحث بالإسم -->
            <form method="POST" class="search-form active" id="name-search">
                <input type="hidden" name="search_type" value="name">
                <div class="form-group">
                    <label for="name_search_input">الإسم</label>
                    <input type="search" id="name_search_input" name="search" list="nameSuggestions" placeholder="اكتب اسم العميل للبحث..." autocomplete="off">
                    <datalist id="nameSuggestions">
                        <?php
                        include "db.php";
                        $suggestionQuery = "SELECT DISTINCT name FROM orders ORDER BY name";
                        $suggestionResult = mysqli_query($con, $suggestionQuery);
                        
                        if ($suggestionResult) {
                            while ($suggestionRow = mysqli_fetch_assoc($suggestionResult)) {
                                $safeName = htmlspecialchars($suggestionRow['name']);
                                echo "<option value='$safeName'>";
                            }
                        }
                        ?>
                    </datalist>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث بالإسم</button>
            </form>
            
            <!-- نموذج البحث بالمذكرة -->
            <form method="POST" class="search-form" id="book-search">
                <input type="hidden" name="search_type" value="book">
                <div class="form-group">
                    <label for="book_search_input">المذكرة</label>
                    <input type="search" id="book_search_input" name="search_book" list="bookSuggestions" placeholder="اكتب اسم المذكرة للبحث..." autocomplete="off">
                    <datalist id="bookSuggestions">
                        <?php
                        $bookSuggestionQuery = "SELECT DISTINCT book FROM orders ORDER BY book";
                        $bookSuggestionResult = mysqli_query($con, $bookSuggestionQuery);
                        
                        if ($bookSuggestionResult) {
                            while ($bookSuggestionRow = mysqli_fetch_assoc($bookSuggestionResult)) {
                                $safeBook = htmlspecialchars($bookSuggestionRow['book']);
                                echo "<option value='$safeBook'>";
                            }
                        }
                        ?>
                    </datalist>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث بالمذكرة</button>
            </form>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            include "db.php";

            $search_type = $_POST["search_type"];

            // البحث بالإسم
            if ($search_type == "name" && !empty($_POST["search"])) {
                $name = mysqli_real_escape_string($con, $_POST["search"]);
                $query = "SELECT * FROM orders WHERE name LIKE '%$name%'";
                $res = mysqli_query($con, $query);

                $count = mysqli_num_rows($res);

                if ($count > 0) {
                    echo "<div class='message message-info'>تم العثور على <strong>$count</strong> نتيجة بحث باسم: <em>\"$name\"</em></div>";
                ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>الإسم</th>
                                <th>المذكرة</th>
                                <th>السعر</th>
                                <th>الباقي</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['book']) ?></td>
                                <td><?= htmlspecialchars($row['salary']) ?></td>
                                <td><?= htmlspecialchars($row['rest']) ?></td>
                                <td>
                                    <div class='action-links'>
                                        <a href='delete.php?id=<?= $row['id'] ?>' class='delete-link'><i class='fas fa-trash'></i> حذف</a>
                                        <a href='edit.php?id=<?= $row['id'] ?>' class='edit-link'><i class='fas fa-edit'></i> تعديل</a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php
                } else {
                    echo "<div class='message message-info'>لا توجد نتائج للبحث عن الاسم: <em>\"$name\"</em></div>";
                }
            }

            // البحث بالمذكرة
            elseif ($search_type == "book" && !empty($_POST["search_book"])) {
                $book = mysqli_real_escape_string($con, $_POST["search_book"]);
                $query = "SELECT * FROM orders WHERE book LIKE '%$book%'";
                $res = mysqli_query($con, $query);

                $count = mysqli_num_rows($res);

                if ($count > 0) {
                    echo "<div class='message message-info'>تم العثور على <strong>$count</strong> نتيجة بحث بالمذكرة: <em>\"$book\"</em></div>";
                ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>الإسم</th>
                                <th>المذكرة</th>
                                <th>السعر</th>
                                <th>الباقي</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['book']) ?></td>
                                <td><?= htmlspecialchars($row['salary']) ?></td>
                                <td><?= htmlspecialchars($row['rest']) ?></td>
                                <td>
                                    <div class='action-links'>
                                        <a href='delete.php?id=<?= $row['id'] ?>' class='delete-link'><i class='fas fa-trash'></i> حذف</a>
                                        <a href='edit.php?id=<?= $row['id'] ?>' class='edit-link'><i class='fas fa-edit'></i> تعديل</a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php
                } else {
                    echo "<div class='message message-info'>لا توجد نتائج للبحث عن المذكرة: <em>\"$book\"</em></div>";
                }
            }
        }
        ?>
        
        <a href="index.php" class="btn btn-back"><i class="fas fa-arrow-right"></i> رجوع إلى الرئيسية</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchOptions = document.querySelectorAll('.search-option');
            const searchForms = document.querySelectorAll('.search-form');
            
            // تبديل بين نماذج البحث
            searchOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const target = this.getAttribute('data-target');
                    
                    searchOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                    
                    searchForms.forEach(form => form.classList.remove('active'));
                    document.getElementById(target).classList.add('active');
                });
            });
            
            // التركيز على حقل البحث
            const firstSearchInput = document.getElementById('name_search_input');
            if (firstSearchInput) {
                setTimeout(() => firstSearchInput.focus(), 300);
            }
            
            // تأثير تحميل عند إرسال النموذج
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري البحث...';
                        submitBtn.disabled = true;
                        setTimeout(() => submitBtn.disabled = false, 3000); // منع النقر المتكرر
                    }
                });
            });
        });
    </script>
</body>
</html>