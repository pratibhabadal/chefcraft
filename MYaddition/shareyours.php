<?php
include 'db.php';
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM recipes WHERE id=$id");
}

$saved = false;

if (isset($_POST['submit'])) {
    $recipe_name  = $_POST['recipe_name'];
    $description  = $_POST['description'];
    $category     = $_POST['category'];
    $ingredients  = implode(", ", $_POST['ingredients']);
    $instructions = $_POST['instructions'];
    $cook_time    = $_POST['cook_time'];
    $author_name  = $_POST['author_name'];

    $sql = "INSERT INTO recipes (author_name, recipe_name, description, category, ingredients, instructions, cook_time) 
            VALUES ('$author_name', '$recipe_name', '$description', '$category', '$ingredients', '$instructions', '$cook_time')";

    if (mysqli_query($conn, $sql)) {
        $saved = true;
    }
}

$select = "SELECT * FROM recipes ORDER BY id DESC";
$result = mysqli_query($conn, $select);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Your Family Favorite • recipe submission</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #1e3a3a;
            line-height: 1.6;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .navbar {
            background-color: #9f2a3a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            width: 100%;
            box-sizing: border-box;
            border-radius: 12px;
        }
        .navbar h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-family: 'Inter', sans-serif;
        }
        .navbar nav {
            display: flex;
            gap: 20px;
        }
        .navbar nav a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        .navbar nav a:hover {
            color: #fbd3d7;
        }
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .share-panel {
            background: #cb8277;
            border-radius: 40px;
            padding: 48px 40px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 48px;
            align-items: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .share-left {
            background: linear-gradient(rgba(159, 42, 58, 0.9), rgba(183, 42, 42, 0.957));
            padding: 36px;
            border-radius: 30px;
            color: white;
        }
        .share-left h3 {
            font-family: 'Source Serif 4', serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .share-left p {
            font-size: 1.2rem;
            color: #f8f9fa;
            margin-bottom: 32px;
            max-width: 450px;
        }
        .feature-list {
            list-style: none;
        }
        .feature-list li {
            margin-bottom: 20px;
              font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.1rem;
        }
        .feature-list i {
            color: #fbd3d7;
            font-size: 1.4rem;
            width: 32px;
            text-align: center;
        }
        .share-form {
            background: white;
            padding: 40px;
            border-radius: 36px;
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.08);
        }
        .share-form h3 {
            font-family: 'Source Serif 4', serif;
            font-size: 2rem;
            color: #1e3a3a;
            margin-bottom: 8px;
        }
        .form-subtitle {
            color: #608080;
            margin-bottom: 28px;
            font-size: 1rem;
        }
        .form-group {
            margin-bottom: 22px;
        }
        .form-group label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: #1a3a3a;
            font-size: 0.95rem;
        }
        .form-group label i {
            color: #e07f5a;
            margin-right: 8px;
            width: 20px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #f0e3da;
            border-radius: 30px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            background: #fefcf9;
            transition: all 0.2s;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e07f5a;
            background: white;
        }
        .form-group textarea {
            border-radius: 24px;
            resize: vertical;
            min-height: 80px;
        }
        .ingredient-section {
            margin-bottom: 22px;
        }
        .ingredient-section label {
            font-weight: 600;
            display: block;
            margin-bottom: 12px;
            color: #1a3a3a;
        }
        .ingredient-section label i {
            color: #e07f5a;
            margin-right: 8px;
        }
        #ingredientContainer {
            margin-bottom: 10px;
        }
        .ingredient-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }
        .ingredient-row input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid #f0e3da;
            border-radius: 30px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            background: #fefcf9;
        }
        .ingredient-row input:focus {
            outline: none;
            border-color: #e07f5a;
        }
        .add-btn {
            background: #e07f5a;
            color: white;
            border: none;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            font-size: 1.3rem;
            cursor: pointer;
            flex-shrink:0;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .add-btn:hover {
            background: #c95f38;
        }
        .remove-btn {
            background: #e2d6cb;
            color: #4a3f38;
            border: none;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            font-size: 1.3rem;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .remove-btn:hover {
            background: #cbb7a6;
            color: #1a1a1a;
        }
        .btn-primary {
            background: #1e4848;
            color: white;
            border: none;
            padding: 16px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-primary:hover {
            background: #153636;
        }
        .success-message {
            background: #e6f2ef;
            border-radius: 30px;
            padding: 15px 25px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1e4848;
            font-weight: 500;
        }
        .success-message i {
            color: #2e8b6c;
            font-size: 1.4rem;
        }
        .saved-section {
            margin-top: 40px;
            background: white;
            padding: 36px;
            border-radius: 36px;
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.08);
        }
        .saved-section h3 {
            font-family: 'Source Serif 4', serif;
            font-size: 1.8rem;
            color: #9f2a3a;
            margin-bottom: 20px;
        }
        .recipe-card {
            border-bottom: 1px solid #f0e3da;
            padding: 18px 0;
        }
        .recipe-card:last-child {
            border-bottom: none;
        }
        .recipe-card h4 {
            font-size: 1.25rem;
            color: #1e3a3a;
            margin-bottom: 6px;
        }
        .recipe-meta {
            color: #608080;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        @media (max-width: 900px) {
            .share-panel {
                grid-template-columns: 1fr;
                gap: 32px;
                padding: 36px 28px;
            }
            .share-left h3 {
                font-size: 2.2rem;
            }
        }
        @media (max-width: 500px) {
            body {
                padding: 20px 10px;
            }
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding: 15px 20px;
            }
            .share-panel {
                padding: 28px 20px;
            }
            .share-form, .saved-section {
                padding: 28px 20px;
            }
            .ingredient-row {
                flex-wrap: wrap;
            }
            .add-btn, .remove-btn {
                width: 48px;
                height: 48px;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>chefcraft</h1>
        <nav>
            <a href="../pages/home.html">Home</a>
            <a href="../pages/menu.html">Menu</a>
            <a href="shareyours.php">Share yours</a>
        </nav>
    </header>

    <div class="container">
        <div class="share-panel">
            <div class="share-left">
                <h3>share your family favorite</h3>
                <p>join thousands of home cooks – submit your trusted recipe and inspire others</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> get featured on our site</li>
                    <li><i class="fa-regular fa-clock"></i> 2-minute submission</li>
                    <li><i class="fa-solid fa-bowl-food"></i> become part of our community</li>
                    <li><i class="fa-regular fa-heart"></i> share your family legacy</li>
                </ul>
            </div>

            <div class="share-form">
                <h3>add your recipe</h3>
                <div class="form-subtitle">we'd love to feature your cooking</div>

                <form action="shareyours.php" method="POST">
                    <div class="form-group">
                        <label><i class="fa-regular fa-pen-to-square"></i> recipe title *</label>
                        <input type="text" name="recipe_name" placeholder="e.g. simple and easy pancake" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-regular fa-note-sticky"></i> short description</label>
                        <textarea name="description" rows="2" placeholder="what makes this recipe special?"></textarea>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-tag"></i> category</label>
                        <input type="text" name="category" placeholder="what kind of food you want to share?">
                    </div>

                    <div class="ingredient-section">
                        <label><i class="fa-solid fa-carrot"></i> ingredients *</label>
                        <div id="ingredientContainer">
                            <div class="ingredient-row">
                                <input type="text" name="ingredients[]" class="ingredientInput" placeholder="e.g. 2 cups flour" required>
                                <button type="button" class="add-btn" id="addIngredientBtn">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                              </div>
                        <small style="color: #608080; margin-left: 5px;">click + to add more ingredients</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-list-check"></i> instructions</label>
                        <textarea name="instructions" rows="4" placeholder="step by step..."></textarea>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-regular fa-clock"></i> prep & cook time</label>
                        <input type="text" name="cook_time" placeholder="e.g. 30 minutes">
                    </div>

                    <div class="form-group">
                        <label><i class="fa-regular fa-user"></i> your name *</label>
                        <input type="text" name="author_name" placeholder="e.g. Nicole M." required>
                    </div>

                    <button type="submit" name="submit" class="btn-primary">
                        <i class="fa-regular fa-share-from-square"></i> share recipe
                    </button>

                    <?php if ($saved): ?>
                        <div class="success-message">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>thank you! your recipe has been shared with our community</span>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="saved-section">
            <h3>community recipes</h3>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='recipe-card'>";
                    echo "<h4>" . $row['recipe_name'] . "</h4>";
                    echo "<p class='recipe-meta'><b>By:</b> " . $row['author_name'] . " | <b>Category:</b> " . $row['category'] . " | <b>Time:</b> " . $row['cook_time'] . "</p>";
                    if ($row['description'] != "") {
                        echo "<p><i>" . $row['description'] . "</i></p>";
                    }
                    echo "<p><b>Ingredients:</b> " . $row['ingredients'] . "</p>";
                    echo "<p><b>Instructions:</b> " . $row['instructions'] . "</p>";
                    echo "<a href ='shareyours.php?delete=" . $row['id'] ." 'style='color: red; font-size: 14px;'>Delete</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>No recipes shared yet.</p>";
            }
            ?>
        </div>
    </div>

    <script>
        const ingredientContainer = document.getElementById('ingredientContainer');
        const addBtn = document.getElementById('addIngredientBtn');

        function addIngredientRow() {
            const row = document.createElement('div');
            row.className = 'ingredient-row';
            row.innerHTML = `
                <input type="text" name="ingredients[]" class="ingredientInput" placeholder="another ingredient">
                <button type="button" class="remove-btn">
                 <i class="fa-solid fa-minus"></i>
                </button>
            `;
            row.querySelector('.remove-btn').addEventListener('click', function() {
                row.remove();
            });
            ingredientContainer.appendChild(row);
        }

        addBtn.addEventListener('click', function(e) {
            e.preventDefault();
            addIngredientRow();
        });

        ingredientContainer.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && e.target.classList.contains('ingredientInput')) {
                e.preventDefault();
                addIngredientRow();
            }
        });
    </script>

</body>
</html>