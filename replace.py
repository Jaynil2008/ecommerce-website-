import os
import glob

directory = r"c:\xampp\htdocs\ecommerce_website"
extensions = ("*.php", "*.html")

for ext in extensions:
    for filepath in glob.glob(os.path.join(directory, "**", ext), recursive=True):
        if filepath.endswith("login-register.php"):
            continue # Don't replace inside the original file itself if it still exists
        try:
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            if 'login-register.php' in content:
                new_content = content.replace('login-register.php', 'login.php')
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(new_content)
                print(f"Updated {filepath}")
        except Exception as e:
            print(f"Failed to process {filepath}: {e}")
