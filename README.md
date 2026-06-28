# AC3 Generator 사용법

이 폴더에서 자주 만질 것은 3개뿐입니다.

```text
pages.csv          데이터 입력 파일
1_테스트생성.bat   API 없이 샘플 문장으로 즉시 생성
2_Gemini생성.bat   Gemini API로 실제 문장 생성
```

결과물은 항상 `results/html` 폴더에 만들어집니다.

## 폴더 구조

```text
ac3
├─ pages.csv
├─ 1_테스트생성.bat
├─ 2_Gemini생성.bat
├─ engine
└─ results
```

- `pages.csv`: 지역, 가게/출장, 주대, TC, 랜드마크, 상권특성 입력
- `engine`: 실행에 필요한 내부 코드와 프롬프트
- `results`: 생성된 HTML/JSON 결과물

## 바로 테스트

1. `pages.csv`를 열어서 샘플 2줄을 확인합니다.
2. `1_테스트생성.bat`을 더블클릭합니다.
3. `results/html` 안의 HTML 파일을 확인합니다.

## 실제 문장 생성

`2_Gemini생성.bat`을 더블클릭합니다.

API 키가 설정되어 있지 않으면 실행 창에서 직접 물어봅니다.

## 워드프레스에 넣는 것

1. `results/html/페이지명.html` 내용을 워드프레스 본문에 붙입니다.
2. WPCode에는 `C:\Users\smtp1\Documents\ac3\ac3-lite.php`를 넣습니다.
3. 디자인 CSS는 `ac3-lite.php` 안에 함께 포함되어 있습니다.

생성 HTML 안의 `[ac3_cta]`, `[ac3_link]`는 `ac3-lite.php`가 처리합니다.
