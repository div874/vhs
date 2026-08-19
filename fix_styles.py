import os
import re

files_to_fix = [
    "Other-Engineering-Services.php",
    "Deputation-Services.php",
    "structural-design-and-consultancy.php",
    "Steel-Detailing-Services.php",
    "Estimodelling-and-Pre-Bid-Services.php",
    "Connection-Design-Services.php",
    "bim-services.php"
]

kicker_regex_multiline = re.compile(
    r'\.premium-service \.ps-kicker\s*\{.*?\n\s*display: inline-flex;.*?\n\s*margin-bottom: 18px;\n\s*\}',
    re.MULTILINE | re.DOTALL
)

kicker_regex_singleline = re.compile(
    r'\.premium-service \.ps-kicker\s*\{.*?margin-bottom: 18px; \}'
)

h1_regex_multiline = re.compile(
    r'\.premium-service \.ps-hero h1\s*\{.*?\n\s*font-size: 44px;.*?\n\s*color: #fff;.*?\n\s*margin: 0 0 18px;\n\s*\}',
    re.MULTILINE | re.DOTALL
)

h1_regex_singleline = re.compile(
    r'\.premium-service \.ps-hero h1\s*\{\s*font-size: 44px;\s*line-height: 1\.15;\s*font-weight: 800;\s*color: #fff;\s*margin: 0 0 18px;\s*\}'
)

new_kicker = ".premium-service .ps-kicker { display: inline-flex; align-items: center; gap: 8px; background: #e8f2fd; border: 1px solid #d7e2ec; border-radius: 100px; padding: 7px 14px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #0b5394; margin-bottom: 18px; }"

new_h1 = ".premium-service .ps-hero h1 { font-size: 44px; line-height: 1.15; font-weight: 800; color: #0B1220; margin: 0 0 18px; }"

for f in files_to_fix:
    path = os.path.join(r"c:\Users\dvineunplugged\Desktop\1pageinfo\VHS", f)
    if not os.path.exists(path):
        continue
    
    with open(path, "r", encoding="utf-8") as file:
        content = file.read()
    
    original_content = content
    
    # Replace kicker
    content = kicker_regex_multiline.sub(new_kicker, content)
    content = kicker_regex_singleline.sub(new_kicker, content)
    
    # Replace h1
    content = h1_regex_multiline.sub(new_h1, content)
    content = h1_regex_singleline.sub(new_h1, content)
    
    if content != original_content:
        with open(path, "w", encoding="utf-8") as file:
            file.write(content)
        print(f"Fixed {f}")
    else:
        print(f"No changes needed or regex failed for {f}")
