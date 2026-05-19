from PIL import Image
import os

img_path = r"C:\Users\VIJAYALAXMI PEERAPUR\Downloads\ChatGPT Image May 18, 2026, 06_34_33 PM.png"
out_dir = r"C:\Users\VIJAYALAXMI PEERAPUR\.gemini\antigravity\scratch\blockchain_voting_system\assets"

if not os.path.exists(out_dir):
    os.makedirs(out_dir)

try:
    img = Image.open(img_path)
    width, height = img.size
    
    # ChatGPT typical grid is 2x2
    half_w = width // 2
    half_h = height // 2
    
    # 4 Quadrants
    boxes = [
        (0, 0, half_w, half_h),          # Top-Left
        (half_w, 0, width, half_h),      # Top-Right
        (0, half_h, half_w, height),     # Bottom-Left
        (half_w, half_h, width, height)  # Bottom-Right
    ]
    
    for i, box in enumerate(boxes):
        cropped = img.crop(box)
        cropped.save(os.path.join(out_dir, f"cand{i+1}.png"))
        print(f"Saved cand{i+1}.png")
        
except Exception as e:
    print(f"Error: {e}")
