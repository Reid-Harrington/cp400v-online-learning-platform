<?php

header("Content-Type: application/json");

// db connection settings
$host = getenv("DB_HOST") ?: "database";
$dbname = getenv("DB_NAME") ?: "db";
$username = getenv("DB_USER") ?: "admin";
$password = getenv("DB_PASSWORD") ?: "password";

// connect to the database
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    http_response_code(503);
    echo json_encode(["error" => "Database unavailable"]);
    exit;
}

//http req method
$method = $_SERVER["REQUEST_METHOD"];
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// === ROUTES ===

// GET all /api/courses
if ($method === "GET" && $path === "/api/courses") {

    $stmt = $pdo->query(
        "SELECT * FROM courses ORDER BY course_id"
    );

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// GET by id /api/courses/{id}
if ($method === "GET" &&
    preg_match("#^/api/courses/(\d+)$#", $path, $matches)) {

    $id = (int) $matches[1];

    $stmt = $pdo->prepare(
        "SELECT * FROM courses WHERE course_id = ?"
    );

    $stmt->execute([$id]);

    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        http_response_code(404);
        echo json_encode(["error" => "Course not found"]);
        exit;
    }

    echo json_encode($course);
    exit;
}

// GET enrollments by id /api/students/{id}/enrollments
if ($method === "GET" &&
    preg_match("#^/api/students/(\d+)/enrollments$#", $path, $matches)) {

    $id = (int) $matches[1];

    $stmt = $pdo->prepare(
        "SELECT
            e.enrollment_id,
            e.enrollment_date,
            c.course_id,
            c.course_name,
            c.instructor
         FROM enrollments e
         JOIN courses c ON e.course_id = c.course_id
         WHERE e.student_id = ?"
    );

    $stmt->execute([$id]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
// POST enrollments /api/enrollments
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/api/enrollments') {
    $data = json_decode(file_get_contents('php://input'), true);

    $stmt = $pdo->prepare(
        "INSERT INTO enrollments (student_id, course_id)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $data['studentId'],
        $data['courseId']
    ]);

    echo json_encode(["success" => true]);
    exit;
}

?>