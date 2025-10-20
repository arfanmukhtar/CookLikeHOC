<?php
// includes/database.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cookwithhoc1';
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=$charset", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function getCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY title");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRecipesByCategory($categoryId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE category_id = ? ORDER BY title");
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRecipe($recipeId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, c.title as category_name FROM recipes r LEFT JOIN categories c ON r.category_id = c.id WHERE r.id = ?");
    $stmt->execute([$recipeId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getCategoryBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// Get the latest 3 blogs with their category
function getBlogsLatest() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT b.*, c.title AS category_name
        FROM blogs b
        LEFT JOIN categories c ON b.category_id = c.id
        ORDER BY b.id DESC
        LIMIT 3
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all blogs with their category
function getBlogs() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT b.*, c.title AS category_name
        FROM blogs b
        LEFT JOIN categories c ON b.category_id = c.id
        ORDER BY b.id DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get a single blog by slug with category
function getBlogBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT b.*, c.title AS category_name
        FROM blogs b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.slug = ?
        LIMIT 1
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getBlogsFiltered($search = '', $category = '', $limit = 6, $offset = 0) {
    global $pdo;
    
    $query = "SELECT b.*, c.title AS category_name 
              FROM blogs b 
              LEFT JOIN categories c ON b.category_id = c.id 
              WHERE 1";
              
    $params = [];

    if (!empty($search)) {
        $query .= " AND b.title LIKE :search";
        $params[':search'] = "%$search%";
    }

    if (!empty($category)) {
        $query .= " AND b.category_id = :category";
        $params[':category'] = $category;
    }

    $query .= " ORDER BY b.id DESC LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Get related blogs
function getRelatedBlogs($currentId, $categoryId, $limit = 6) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT b.*, c.title AS category_name
        FROM blogs b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.category_id = :cat AND b.id != :id
        ORDER BY b.id DESC
        LIMIT :limit
    ");
    $stmt->bindValue(':cat', $categoryId, PDO::PARAM_INT);
    $stmt->bindValue(':id', $currentId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Get total count for pagination
function getBlogsCount($search = '', $category = '') {
    global $pdo;
    
    $query = "SELECT COUNT(*) as total 
              FROM blogs b 
              WHERE 1";
              
    $params = [];

    if (!empty($search)) {
        $query .= " AND b.title LIKE :search";
        $params[':search'] = "%$search%";
    }

    if (!empty($category)) {
        $query .= " AND b.category_id = :category";
        $params[':category'] = $category;
    }

    $stmt = $pdo->prepare($query);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}



function getRecipeBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, c.title as category_name FROM recipes r LEFT JOIN categories c ON r.category_id = c.id WHERE r.slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createSlug($text) {
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($text));
    $slug = trim($slug, '-');
    return $slug;
}
?>