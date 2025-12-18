<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Apex Academy - Admin Login</title>
</head>

<style>
    /* ... (Your existing CSS remains exactly the same) ... */
    :root {
        --primary-color: #242c46; 
        --accent-color: #f7a900; 
        --gradient-start: #f0f4f8; 
        --gradient-end: #e2e8f0;   
    }

    body {
        background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
        min-height: 100vh;
        display: flex; 
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Poppins', sans-serif; 
    }

    .container { max-width: 420px; padding: 0 15px; }
    .login-card {
        padding: 35px;
        border-radius: 15px;
        background: white;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        border: none;
    }
    .name { font-size: 2.0rem; font-weight: 700; color: var(--primary-color); }
    .form-control { border-radius: 8px; padding: 10px 15px; }
    .btn-primary {
        width: 100%;
        padding: 10px;
        font-weight: 600;
        border-radius: 10px;
        background: linear-gradient(90deg, var(--primary-color), #404c77);
    }
</style>

<body>
    <div class="container">
        <div class="login-card">
            <div class="header text-center">
                <div class="logo">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s" width="100">
                </div>
                <div class="name">Apex Academy</div>
            </div>

            <form action="function.php" method="POST">
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-2 text-center" style="font-size: 0.85rem; border-radius: 8px; border: none; background-color: #fee2e2; color: #b91c1c;">
                        <?php 
                            echo $_SESSION['error']; 
                            unset($_SESSION['error']); 
                        ?>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email address">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary" name="login">Sign In</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>