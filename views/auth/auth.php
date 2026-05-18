<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header('Location: ../profile/edit.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../public/css/auth_style.css">
</head>
<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form id="registerForm" onsubmit="handleRegister(event)">
                <h1>Create Account</h1>
                <div class="social-icons">
                    
                </div>
                <span>or use your email for registration</span>
                
                <div id="register-error" style="color: #ef4444; font-size: 13px; font-weight: bold; margin: 5px 0;"></div>
                
                <input type="text" id="reg-name" placeholder="Name">
                <input type="email" id="reg-email" placeholder="Email">
                <input type="password" id="reg-pass" placeholder="Password">
                
                <div style="width: 100%; text-align: left; margin: 8px 0; font-size: 13px; color: #333;">
                    <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                        <input type="checkbox" id="reg-author" value="author" style="width: auto; margin: 0;"> Request Author Role Account
                    </label>
                </div>

                <button type="submit">Sign Up</button>
            </form>
        </div>

        <div class="form-container sign-in">
            <form id="loginForm" onsubmit="handleLogin(event)">
                <h1>Sign In</h1>
                <div class="social-icons">
                    
                </div>
                <span>or use your email password</span>
                
                <div id="login-error" style="color: #ef4444; font-size: 13px; font-weight: bold; margin: 5px 0;"></div>

                <input type="email" id="login-email" placeholder="Email">
                <input type="password" id="login-pass" placeholder="Password">
                
                <div style="width: 100%; text-align: left; margin: 8px 0; font-size: 13px; color: #333;">
                    <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                        <input type="checkbox" id="login-remember" value="1" style="width: auto; margin: 0;"> Remember me for 30 days
                    </label>
                </div>

                <a href="#">Forget Your Password?</a>
                <button type="submit">Sign In</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1> Welcome!</h1>
                    <p>Enter Your Personal Details To Use The Site</p>
                    <button class="hidden" id="loginBtn">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Visitors!</h1>
                    <p>Register With Your Personal Details To Use The Site</p>
                    <button class="hidden" id="registerBtn">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../../public/js/auth_script.js"></script>
</body>
</html>