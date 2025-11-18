<?php
session_start();
include 'connect.php';

// Если пользователь не авторизован
if (!isset($_SESSION['user'])) {
    header('Location: ../php/index.php');
    exit();
}

// Получаем данные пользователя из сессии
$user = $_SESSION['user'];
$userId = $user['id'];

// --- ОБНОВЛЕНИЕ ПРОФИЛЯ ---

// Проверяем, была ли отправка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- 1️⃣ Загрузка фото ---
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileTmpPath = $_FILES['profile_photo']['tmp_name'];
        $fileName = $_FILES['profile_photo']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uploadDir = '../images/';

        // Создаём папку, если её нет
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Проверка расширения
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = uniqid() . '.' . $fileExtension;
            $uploadFile = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $uploadFile)) {
                // Сохраняем имя файла в базе
                $stmt = $conn->prepare("UPDATE users SET profile_photo = :profile_photo WHERE id = :user_id");
                $stmt->execute([
                    'profile_photo' => $newFileName,
                    'user_id' => $userId
                ]);

                // Обновляем сессию
                $_SESSION['user']['profile_photo'] = $newFileName;
                $_SESSION['profile_update_success'] = "Profile photo updated successfully.";
            } else {
                $_SESSION['profile_update_error'] = "Error uploading the file. Check folder permissions.";
            }
        } else {
            $_SESSION['profile_update_error'] = "Invalid file format. Allowed: jpg, jpeg, png, gif.";
        }
    }

    // --- 2️⃣ Обновление username ---
    if (!empty($_POST['username']) && $_POST['username'] !== $user['username']) {
        $stmt = $conn->prepare("UPDATE users SET username = :username WHERE id = :user_id");
        if ($stmt->execute(['username' => $_POST['username'], 'user_id' => $userId])) {
            $_SESSION['user']['username'] = $_POST['username'];
        }
    }

    // --- 3️⃣ Обновление email ---
    if (!empty($_POST['email']) && $_POST['email'] !== $user['email']) {
        $stmt = $conn->prepare("UPDATE users SET email = :email WHERE id = :user_id");
        if ($stmt->execute(['email' => $_POST['email'], 'user_id' => $userId])) {
            $_SESSION['user']['email'] = $_POST['email'];
        }
    }

    // --- 4️⃣ Обновление пароля ---
    if (!empty($_POST['password'])) {
        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :user_id");
        $stmt->execute([
            'password' => $hashedPassword,
            'user_id' => $userId
        ]);
        $_SESSION['user']['password'] = $hashedPassword;
    }

    // --- 5️⃣ Редирект обратно на профиль ---
    header('Location: ../php/profile.php');
    exit();
}
?>
