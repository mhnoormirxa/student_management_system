<?php
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (strlen($password) < 5) {
        $error = "Password must be at least 5 characters long.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // No session - just redirect after successful login
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Student Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            height: 100vh;
            position: relative; /* ✅ Add this */
        }

        .left-image {
    flex: 1;
    background: url('uploads/login_img.jpg') no-repeat center center/cover;
    position: relative;
    display: none;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    height: 95vh; /* 👈 100vh se thoda kam to leave bottom space */
    margin-top: 8vh; /* 👈 optional, thoda extra space for gap */
      }


   .left-image::before {
    content: '';
    position: absolute;
    top: 0; left: 0; bottom: 0; right: 0;
    background-color: rgba(0, 0, 0, 0.5); /* 🌓 dark overlay */
    z-index: 1;
}
        .left-image-text {
    position: absolute;
    top: 2vh;
    left: 0;
    width: 50%;
    text-align: center;
    font-size: 2.2rem;
    font-weight: bold;
    color: black;
    z-index: 5;
}



        .right-form {
            flex: 1;
            background-color: #f7ededff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-heading h2 {
            font-weight: bold;
        }

        .form-control {
            height: 38px;
            font-size: 0.95rem;
        }

        .show-password-wrapper {
            margin-top: -10px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        @media (min-width: 768px) {
            .left-image {
                display: flex;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <!-- LEFT SIDE TEXT ABOVE IMAGE -->
<div class="left-image-text">Welcome Back!</div>

<!-- LEFT SIDE IMAGE -->
<div class="left-image"></div>

    

    <!-- RIGHT SIDE FORM -->
    <div class="right-form">
        
        <div class="form-box">
            
            <div class="form-heading">
                
                <h2>Student Management System</h2>
                <p class="text-muted"><strong>Login Page</strong></p>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label"><strong>Username</strong></label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label"><strong>Password</strong></label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="5">
                </div>

                <div class="form-check show-password-wrapper">
                    <input class="form-check-input" type="checkbox" id="showPassword">
                    <label class="form-check-label" for="showPassword">Show Password</label>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Sign in</button>
                </div>

                <p class="text-center">
                    Don’t have an account?
                    <a href="register.php">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</div>

<!-- JS for Show/Hide Password -->
<script>
    document.getElementById('showPassword').addEventListener('change', function () {
        const passField = document.getElementById('password');
        passField.type = this.checked ? 'text' : 'password';
    });
</script>
</body>
</html>
