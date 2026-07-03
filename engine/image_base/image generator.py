import os
import random
from PIL import Image, ImageDraw, ImageFont, ImageEnhance, ImageFilter

# ==========================================
# 1. 설정 및 변수
# ==========================================
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
BG_DIR = os.path.join(BASE_DIR, 'backgrounds')
FONT_DIR = os.path.join(BASE_DIR, 'fonts')
OUTPUT_DIR = BASE_DIR
FONT_EXTENSIONS = ('.ttf', '.otf', '.ttc')

COLOR_SETS = [
    ((130, 150, 255), (8, 8, 14), (4, 28, 140), (0, 0, 0, 170)),       # 블루/네이비
    ((222, 166, 62), (30, 17, 8), (112, 62, 14), (0, 0, 0, 170), (150, 88, 22)),  # 골드/짙은갈색
    ((245, 145, 205), (24, 8, 22), (120, 0, 82), (0, 0, 0, 170)),      # 로즈/와인
    ((135, 235, 205), (6, 26, 22), (0, 92, 78), (0, 0, 0, 170)),       # 민트/딥그린
    ((220, 232, 255), (8, 10, 18), (0, 55, 155), (0, 0, 0, 170)),      # 실버/네이비
]

# ==========================================
# [추가됨] l3.php 기반 문장 풀 (Pool)
# ==========================================
TEXT_POOLS = {
    "출장": {
        "line1": [
            "{keyword} 1등 박스",
            "{keyword} 1등박스",
            "{keyword}호빠 만족도 200%",
            "{keyword}호빠 만족도 1위",
            "{keyword} 최대규모 박스",
            "{keyword} 찾아가는 서비스",
            "{keyword} 출장전문",
        ],
        "line2": [
            "출장호빠 빠른 매칭",
            "출장 프라이빗 매칭",
            "전 지역 총알 출장",
            "출장 1:1 맞춤 케어",
            "에이스 선수 라인업",
            "내상 제로 출장",
            "계신 곳으로 직접 찾아갑니다",
            "이동 없이 편안한 초이스",
            "출장비 없음! 투명한 정찰제",
            "24시간 대기 없는 즉시 출발",
            "검증된 에이스 실시간 배차",
            "은밀하고 안전한 프라이빗 만남"
        ]
    },
    "업소": {
        "line1": [
            "{keyword}호빠 24시간 예약",
            "{keyword}호빠 투명한 정찰제",
            "{keyword}호빠 실시간 문의",
            "{keyword}호빠 빠른문의 가능",
            "{keyword}호빠 독보적 핫플",
            "{keyword}호빠 추천 리스트"
        ],
        "line2": [
            "대기 없는 프리패스 예약 안내",
            "바가지 없는 투명한 주대",
            "전 지역 픽업 차량 즉시 지원",
            "내상 제로 에이스 맞춤 매칭",
            "재방문율 1위 VIP 밀착 케어",
            "확실한 사이즈와 무한 초이스",
            "프라이빗 VIP룸 바로 입장 가능",
            "주대·TC 투명한 정찰제"
        ]
    }
}

def ensure_dir(directory):
    if not os.path.exists(directory):
        os.makedirs(directory)

def add_micro_noise(img):
    """미세 노이즈 추가 (픽셀 값을 아주 미세하게 틀어줌)"""
    width, height = img.size
    noise = Image.effect_noise((width, height), random.randint(3, 8)).convert('RGB')
    mask = Image.new('L', (width, height), int(255 * random.uniform(0.01, 0.03)))
    img.paste(noise, (0, 0), mask)
    return img

def sanitize_filename(text):
    invalid_chars = '<>:"/\\|?*'
    safe_text = ''.join('_' if ch in invalid_chars or ord(ch) < 32 else ch for ch in text)
    safe_text = '_'.join(safe_text.split())
    return safe_text[:80] or 'thumbnail'

def clean_input_text(text):
    command_markers = [
        r'C:\Users\smtp1\AppData\Local\Programs\Python',
        r'C:/Users/smtp1/AppData/Local/Programs/Python',
        r'c:/Users/smtp1/Documents/이미지생성/이미지생성.py',
        r'C:\Users\smtp1\Documents\이미지생성\이미지생성.py',
    ]
    cleaned = text.strip()
    lower_cleaned = cleaned.lower()

    for marker in command_markers:
        marker_index = lower_cleaned.find(marker.lower())
        if marker_index != -1:
            cleaned = cleaned[:marker_index].strip()
            lower_cleaned = cleaned.lower()

    return cleaned

def lighten_color(color, amount=0.72):
    return tuple(int(c + (255 - c) * amount) for c in color)

def get_gradient_colors(base_color, stroke_color):
    if base_color[0] > 180 and base_color[1] > 100 and base_color[2] < 80:
        return (166, 92, 12), (255, 226, 118)
    if sum(base_color) > 700:
        return stroke_color, base_color
    return base_color, lighten_color(base_color)

def draw_gradient_text(layer, position, text, font, start_color, end_color):
    width, height = layer.size
    gradient_line = []

    for x in range(width):
        ratio = x / max(1, width - 1)
        gradient_line.append(tuple(
            int(start_color[i] + (end_color[i] - start_color[i]) * ratio)
            for i in range(3)
        ) + (255,))

    gradient = Image.new('RGBA', (width, 1))
    gradient.putdata(gradient_line)
    gradient = gradient.resize((width, height))

    mask = Image.new('L', layer.size, 0)
    mask_draw = ImageDraw.Draw(mask)
    mask_draw.text(position, text, font=font, fill=255)
    layer.paste(gradient, (0, 0), mask)

def fit_text_layout(draw, font_path, text1, text2, base_font_size1, base_font_size2, target_size):
    max_text_width = int(target_size[0] * 0.92)
    max_text_height = int(target_size[1] * 0.58)
    min_font_size1 = 54
    min_font_size2 = 46
    font_size1 = base_font_size1
    font_size2 = base_font_size2

    for _ in range(80):
        font1 = ImageFont.truetype(font_path, font_size1)
        font2 = ImageFont.truetype(font_path, font_size2)
        stroke_width = max(4, int(max(font_size1, font_size2) * 0.052))
        gap = max(16, int(font_size2 * 0.18))

        bbox1 = draw.textbbox((0, 0), text1, font=font1, stroke_width=stroke_width)
        bbox2 = draw.textbbox((0, 0), text2, font=font2, stroke_width=stroke_width)
        w1, h1 = bbox1[2] - bbox1[0], bbox1[3] - bbox1[1]
        w2, h2 = bbox2[2] - bbox2[0], bbox2[3] - bbox2[1]
        total_h = h1 + gap + h2

        too_wide1 = w1 > max_text_width
        too_wide2 = w2 > max_text_width
        too_tall = total_h > max_text_height
        if not too_wide1 and not too_wide2 and not too_tall:
            return font1, font2, stroke_width, gap, bbox1, bbox2, w1, h1, w2, h2

        if (too_wide1 or too_tall) and font_size1 > min_font_size1:
            font_size1 -= 3
        if (too_wide2 or too_tall) and font_size2 > min_font_size2:
            font_size2 -= 3

    return font1, font2, stroke_width, gap, bbox1, bbox2, w1, h1, w2, h2

def normalize_mode(mode):
    mode = clean_input_text(str(mode or ''))
    if mode in ('1', '출장'):
        return '출장'
    if mode in ('2', '업소'):
        return '업소'
    if mode in ('3', '직접'):
        return '직접'
    return mode

def build_image_texts(mode, keyword='', text1='', text2=''):
    mode = normalize_mode(mode)
    keyword = clean_input_text(str(keyword or ''))
    text1 = clean_input_text(str(text1 or ''))
    text2 = clean_input_text(str(text2 or ''))

    if text1 and text2:
        return text1, text2

    if mode not in TEXT_POOLS:
        raise ValueError('자동 문구를 쓰려면 mode를 출장 또는 업소로 입력하세요.')
    if not keyword:
        raise ValueError('자동 문구를 쓰려면 keyword가 필요합니다.')

    if not text1:
        text1 = random.choice(TEXT_POOLS[mode]["line1"]).replace("{keyword}", keyword)
    if not text2:
        text2 = random.choice(TEXT_POOLS[mode]["line2"]).replace("{keyword}", keyword)

    return text1, text2

def get_image_files(bg_dir=BG_DIR, font_dir=FONT_DIR):
    if not os.path.isdir(bg_dir):
        raise RuntimeError(f"[{bg_dir}] 폴더에 배경 이미지를 넣어주세요!")

    bg_files = [f for f in os.listdir(bg_dir) if f.lower().endswith(('.png', '.jpg', '.jpeg', '.webp'))]
    if not bg_files:
        raise RuntimeError(f"[{bg_dir}] 폴더에 사용 가능한 배경 이미지를 넣어주세요!")

    if not os.path.isdir(font_dir):
        raise RuntimeError(f"[{font_dir}] 폴더에 폰트 파일을 넣어주세요!")

    font_files = [
        f for f in os.listdir(font_dir)
        if f.lower().endswith(FONT_EXTENSIONS) and not f.startswith('._')
    ]
    if not font_files:
        raise RuntimeError(f"[{font_dir}] 폴더에 사용 가능한 폰트 파일을 넣어주세요!")

    return bg_files, font_files

def generate_image(text1, text2, output_dir=OUTPUT_DIR, bg_dir=BG_DIR, font_dir=FONT_DIR):
    ensure_dir(output_dir)
    text1 = clean_input_text(str(text1 or ''))
    text2 = clean_input_text(str(text2 or ''))
    if not text1 or not text2:
        raise ValueError('텍스트가 비어있습니다.')

    bg_files, font_files = get_image_files(bg_dir, font_dir)

    bg_path = os.path.join(bg_dir, random.choice(bg_files))
    
    img = Image.open(bg_path).convert('RGBA')
    
    bg_angle = random.uniform(-1.5, 1.5)
    img = img.rotate(bg_angle, resample=Image.BICUBIC, expand=False)
    
    zoom = random.uniform(1.02, 1.05)
    w, h = img.size
    new_w, new_h = int(w / zoom), int(h / zoom)
    left = (w - new_w) / 2
    top = (h - new_h) / 2
    img = img.crop((left, top, left + new_w, top + new_h))
    
    target_size = (1200, 630)
    img = img.resize(target_size, Image.LANCZOS)
    
    enhancer = ImageEnhance.Color(img)
    img = enhancer.enhance(random.uniform(0.9, 1.1))

    overlay_alpha = int(255 * random.uniform(0.4, 0.65))
    overlay = Image.new('RGBA', target_size, (0, 0, 0, overlay_alpha))
    img = Image.alpha_composite(img, overlay)

    # ==========================================
    # 4. 텍스트 레이어 생성 및 합성
    # ==========================================
    txt_layer = Image.new('RGBA', target_size, (255, 255, 255, 0))
    draw = ImageDraw.Draw(txt_layer)
    
    base_font_size1 = int(110 * random.uniform(0.95, 1.05))
    base_font_size2 = int(90 * random.uniform(0.95, 1.05))
    
    try:
        font_path = os.path.join(font_dir, random.choice(font_files))
        font1, font2, stroke_width, gap, bbox1, bbox2, w1, h1, w2, h2 = fit_text_layout(
            draw, font_path, text1, text2, base_font_size1, base_font_size2, target_size
        )
    except OSError:
        raise RuntimeError(f"[{font_path}] 폰트 파일을 찾을 수 없습니다! 경로를 확인하세요.")

    c_set = random.choice(COLOR_SETS)
    color1, color2, stroke_color, shadow_color, *extra_colors = c_set
    line2_stroke_color = extra_colors[0] if extra_colors else stroke_color
    
    total_h = h1 + gap + h2
    start_y = (target_size[1] - total_h) / 2
    x1 = (target_size[0] - w1) / 2 - bbox1[0]
    y1 = start_y - bbox1[1]
    x2 = (target_size[0] - w2) / 2 - bbox2[0]
    y2 = start_y + h1 + gap - bbox2[1]
    shadow_offset = max(3, stroke_width // 2)
    shadow_stroke_width = stroke_width + 1
    gradient_start, gradient_end = get_gradient_colors(color1, stroke_color)
    
    draw.text((x1 + shadow_offset, y1 + shadow_offset), text1, font=font1, fill=shadow_color, stroke_width=shadow_stroke_width, stroke_fill=shadow_color)
    draw.text((x2 + shadow_offset, y2 + shadow_offset), text2, font=font2, fill=shadow_color, stroke_width=shadow_stroke_width, stroke_fill=shadow_color)
    draw.text((x1, y1), text1, font=font1, fill=stroke_color, stroke_width=stroke_width, stroke_fill=stroke_color)
    draw_gradient_text(txt_layer, (x1, y1), text1, font1, gradient_start, gradient_end)
    draw.text((x2, y2), text2, font=font2, fill=color2, stroke_width=stroke_width, stroke_fill=line2_stroke_color)
    
    txt_angle = random.uniform(-1.5, 1.5)
    txt_layer = txt_layer.rotate(txt_angle, resample=Image.BICUBIC, expand=False)
    
    img = Image.alpha_composite(img, txt_layer)

    # ==========================================
    # 5. 마무리 (노이즈 및 WebP 변환)
    # ==========================================
    final_img = img.convert('RGB')
    final_img = add_micro_noise(final_img)

    safe_name = sanitize_filename(text1)
    filename = f"{safe_name}_{random.randint(1000, 9999)}.webp"
    save_path = os.path.join(output_dir, filename)
    
    quality = random.randint(82, 92)
    final_img.save(save_path, 'webp', quality=quality)

    return save_path, quality

def main():
    # ==========================================
    # 2. 메뉴 선택 및 텍스트 조합 로직
    # ==========================================
    print("=== SEO 동적 썸네일 생성기 ===")
    print("1. 출장 (자동 문장 조합)")
    print("2. 업소 (자동 문장 조합)")
    print("3. 직접 입력")
    
    choice = clean_input_text(input("원하는 모드의 번호를 입력하세요 (1/2/3): "))
    
    if choice in ['1', '2']:
        mode = "출장" if choice == '1' else "업소"
        keyword = clean_input_text(input(f"[{mode} 모드] 지역/키워드를 입력하세요 (예: 강남, 인천): "))
        if not keyword:
            print("키워드를 입력해야 합니다.")
            return
        text1, text2 = build_image_texts(mode, keyword)
        print(f"\n[자동 생성 완료]\n-> 1줄: {text1}\n-> 2줄: {text2}\n")
    elif choice == '3':
        text1 = clean_input_text(input("첫째 줄 텍스트를 입력하세요: "))
        text2 = clean_input_text(input("둘째 줄 텍스트를 입력하세요: "))
    else:
        print("잘못된 입력입니다. 1, 2, 3 중에서 선택하세요.")
        return
    
    try:
        save_path, quality = generate_image(text1, text2)
    except (RuntimeError, ValueError) as exc:
        print(exc)
        return

    print("성공적으로 이미지가 생성되었습니다!")
    print(f"파일: {save_path} (품질: {quality}%)")

if __name__ == '__main__':
    main()
