<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Database connection
function getDB() {
    $host = "localhost";
    $db = "slimphpsubjectdb"; // updated DB name
    $user = "root";
    $pass = "";
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}

/* ---------------- AUTH ROUTES ---------------- */

// Register
$app->post('/api/register', function (Request $request, Response $response) {
    $data = $request->getParsedBody();
    $db = getDB();

    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$data['username'], $hashedPassword]);

    $response->getBody()->write(json_encode(["message" => "User registered successfully"]));
    return $response->withHeader('Content-Type', 'application/json');
});

// Login
$app->post('/api/login', function (Request $request, Response $response) {
    $data = $request->getParsedBody();
    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$data['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($data['password'], $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $response->getBody()->write(json_encode(["message" => "Login successful"]));
    } else {
        $response->getBody()->write(json_encode(["message" => "Invalid credentials"]));
    }
    return $response->withHeader('Content-Type', 'application/json');
});

// Logout
$app->post('/api/logout', function (Request $request, Response $response) {
    session_destroy();
    $response->getBody()->write(json_encode(["message" => "Logged out successfully"]));
    return $response->withHeader('Content-Type', 'application/json');
});

/* ---------------- SUBJECT CRUD ---------------- */

// Add Subject
$app->post('/api/subject', function (Request $request, Response $response) {
    $data = $request->getParsedBody();
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO subjects (section_code, description, units) VALUES (?, ?, ?)");
    $stmt->execute([$data['section_code'], $data['description'], $data['units']]);
    $response->getBody()->write(json_encode(["message" => "Subject added"]));
    return $response->withHeader('Content-Type', 'application/json');
});

// Get All Subjects
$app->get('/api/subject', function (Request $request, Response $response) {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM subjects");
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $response->getBody()->write(json_encode($subjects));
    return $response->withHeader('Content-Type', 'application/json');
});

// Get Subject by ID
$app->get('/api/subject/{id}', function (Request $request, Response $response, $args) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM subjects WHERE id = ?");
    $stmt->execute([$args['id']]);
    $subject = $stmt->fetch(PDO::FETCH_ASSOC);
    $response->getBody()->write(json_encode($subject));
    return $response->withHeader('Content-Type', 'application/json');
});

// Update Subject
$app->put('/api/subject/{id}', function (Request $request, Response $response, $args) {
    $data = $request->getParsedBody();
    $db = getDB();
    $stmt = $db->prepare("UPDATE subjects SET section_code=?, description=?, units=? WHERE id=?");
    $stmt->execute([$data['section_code'], $data['description'], $data['units'], $args['id']]);
    $response->getBody()->write(json_encode(["message" => "Subject updated"]));
    return $response->withHeader('Content-Type', 'application/json');
});

// Delete Subject
$app->delete('/api/subject/{id}', function (Request $request, Response $response, $args) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM subjects WHERE id=?");
    $stmt->execute([$args['id']]);
    $response->getBody()->write(json_encode(["message" => "Subject deleted"]));
    return $response->withHeader('Content-Type', 'application/json');
});
