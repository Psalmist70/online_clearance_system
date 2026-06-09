<?php
session_start();
include("../config/database.php");

if(!isset($_POST['action'])){
    die("Invalid request");
}

$action = $_POST['action'];


// =============================
// STUDENT REGISTRATION
// =============================
if ($action == "register_student") {

    $full_name = $_POST['full_name'];
    $matric_number = $_POST['matric_number'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $faculty = $_POST['faculty'];
    $session = $_POST['session'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO students 
        (full_name, matric_number, email, phone, department, faculty, session, password)
        VALUES (?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "ssssssss",
        $full_name,
        $matric_number,
        $email,
        $phone,
        $department,
        $faculty,
        $session,
        $password
    );

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        echo "Registration failed";
    }
}


// =============================
// LOGIN SYSTEM
// =============================
if ($action == "login_user") {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // =====================
    // STUDENT LOGIN
    // =====================
    if ($role == "student") {

        $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = "student";

            session_regenerate_id(true);

            header("Location: ../student/dashboard.php");
            exit();

        } else {
            echo "Invalid login";
        }
    }


    // =====================
    // OFFICER LOGIN
    // =====================
    if ($role == "officer") {

        $stmt = $conn->prepare("SELECT * FROM officers WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = "officer";

            session_regenerate_id(true);

            header("Location: ../officer/dashboard.php");
            exit();

        } else {
            echo "Invalid login";
        }
    }


    // =====================
    // ADMIN LOGIN
    // =====================
    if ($role == "admin") {

        $stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = "admin";

            session_regenerate_id(true);

            header("Location: ../admin/dashboard.php");
            exit();

        } else {
            echo "Invalid login";
        }
    }

    function formatMatric($matric){

        // remove spaces
        $matric = strtoupper(str_replace(' ', '', $matric));

        // if already formatted
        if (preg_match('/^[A-Z]+\/\d{4}\/\d+$/', $matric)) {
        return $matric;
        }

        // extract letters + numbers
        preg_match('/([A-Z]+)(\d{4})(\d+)/', $matric, $matches);

        if(count($matches) == 4){
            return $matches[1] . "/" . $matches[2] . "/" . $matches[3];
        }

        return $matric; // fallback
    }   
}
?>