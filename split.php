<?php
$path = "c:\\xampp\\htdocs\\ecommerce_website\\login-register.php";
$html = file_get_contents($path);

// Check if file could be read
if ($html === false) {
    die("Error reading login-register.php\n");
}

// Replace the title
$login_html = str_replace("<title>E-Commerce Login & Register</title>", "<title>E-Commerce Login</title>", $html);
$register_html = str_replace("<title>E-Commerce Login & Register</title>", "<title>E-Commerce Register</title>", $html);

// Find auth-container inner content using simpler regex or just replace the big chunk.
// It starts from `<div class="auth-container">` and ends before `</section>` (actually `</div>\n\n</section>`)

$start_tag = '<div class="auth-container">';
$end_tag = "</section>\n<!-- AUTH SECTION END -->";
$container_start = strpos($html, $start_tag);
$container_end = strpos($html, $end_tag, $container_start);

if ($container_start === false || $container_end === false) {
    die("Error finding auth-container\n");
}

$login_new_container = '<div class="auth-container" style="width: 450px; flex-direction: column;">

<!-- LOGIN SECTION -->
<div class="auth-box">

<h2>User Login</h2>

<form action="user_auth.php" method="POST">

<input type="email" name="email" placeholder="Enter Email Address" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

<br><br>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <a href="change_password.php">Forgot Password?</a>
    <a href="register.php">Create an Account</a>
</div>

</form>

</div>

</div>
';

$register_new_container = '<div class="auth-container" style="width: 450px; flex-direction: column;">

<!-- REGISTER SECTION -->
<div class="auth-box">

<h2>Create New Account</h2>

<form action="user_auth.php" method="POST">

<input type="text" name="full_name" placeholder="Enter Full Name" required>

<input type="email" name="email" placeholder="Enter Email Address" required>

<input type="text" name="address" placeholder="Enter Address" required>

<input type="password" name="password" placeholder="Create Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit" name="register">Register</button>

<br><br>
<div style="text-align: center;">
    <a href="login.php">Already have an account? Login</a>
</div>

</form>

</div>

</div>
';

$login_html = substr_replace($login_html, $login_new_container, $container_start, $container_end - $container_start);
$register_html = substr_replace($register_html, $register_new_container, $container_start, $container_end - $container_start);

// Update dropdown link
$login_html = str_replace('href="login-register.php">Login / Registration', 'href="login.php">Login / Registration', $login_html);
$register_html = str_replace('href="login-register.php">Login / Registration', 'href="login.php">Login / Registration', $register_html);

file_put_contents("c:\\xampp\\htdocs\\ecommerce_website\\login.php", $login_html);
file_put_contents("c:\\xampp\\htdocs\\ecommerce_website\\register.php", $register_html);
echo "Split completed.\n";

// Replace links in all files
$directory = "c:\\xampp\\htdocs\\ecommerce_website";
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

foreach ($iterator as $file) {
    if ($file->isFile()) {
        $ext = $file->getExtension();
        if ($ext === 'php' || $ext === 'html') {
            $filepath = $file->getPathname();
            // skip the old file
            if (basename($filepath) === 'login-register.php') continue;
            
            $content = file_get_contents($filepath);
            if (strpos($content, 'login-register.php') !== false) {
                $content = str_replace('login-register.php', 'login.php', $content);
                file_put_contents($filepath, $content);
                echo "Updated $filepath\n";
            }
        }
    }
}
?>
