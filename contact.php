<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(to right, #98a5b3ff, #8cbcc4ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .contact-box {
            background-color: #f7ededff;
            padding: 30px;
            margin-top: 60px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .form-label {
            font-weight: 600;
        }

        .btn-submit {
            background-color: #0f2b30ff;
            color: white;
            font-weight: bold;
        }

        .btn-submit:hover {
            background-color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 contact-box">
            <h3 class="text-center mb-4"><strong>Contact Us For Help</strong></h3>

            <form action="contact_process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label"><strong>Name</strong></label>
                    <input type="text" name="name" class="form-control" required placeholder="Your Name">
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Email</strong></label>
                    <input type="email" name="email" class="form-control" required placeholder="Enter Your Email">
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Message</strong></label>
                    <textarea name="message" rows="5" class="form-control" required placeholder="Enter Your Message Here"></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" name="submit" class="btn btn-submit">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
</body>
</html>
