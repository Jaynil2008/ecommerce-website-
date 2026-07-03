import os
import re

path = r"c:\xampp\htdocs\ecommerce_website\login-register.php"
with open(path, 'r', encoding='utf-8') as f:
    html = f.read()

# Replace the title
login_html = html.replace("<title>E-Commerce Login & Register</title>", "<title>E-Commerce Login</title>")
register_html = html.replace("<title>E-Commerce Login & Register</title>", "<title>E-Commerce Register</title>")

# Find auth-container inner content using simpler regex or just replace the big chunk.
# It starts from `<div class="auth-container">` and ends before `</section>` (actually `</div>\n\n</section>`)

# Since we know the exact line numbers (338-384), pulling the container is easy.
container_start = html.find('<div class="auth-container">')
container_end = html.find('</section>\n<!-- AUTH SECTION END -->', container_start)

# For login
login_new_container = """<div class="auth-container" style="width: 450px; flex-direction: column;">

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
"""

# For register
register_new_container = """<div class="auth-container" style="width: 450px; flex-direction: column;">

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
"""

login_html = login_html[:container_start] + login_new_container + login_html[container_end:]
register_html = register_html[:container_start] + register_new_container + register_html[container_end:]

# Update the login-register.php dropdown link inside BOTH navbar
login_html = login_html.replace('href="login-register.php">Login / Registration', 'href="login.php">Login / Registration')
register_html = register_html.replace('href="login-register.php">Login / Registration', 'href="login.php">Login / Registration')

with open(r"c:\xampp\htdocs\ecommerce_website\login.php", "w", encoding='utf-8') as f:
    f.write(login_html)

with open(r"c:\xampp\htdocs\ecommerce_website\register.php", "w", encoding='utf-8') as f:
    f.write(register_html)
