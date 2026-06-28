<?php
if (!defined('ABSPATH')) exit;



if (!function_exists('ac3_lite_inline_css')) {
    function ac3_lite_inline_css() {
        return <<<'CSS'
/* ac3 */
body.ac3-page,
body:has(.ac3-root){margin:0;padding:0;overflow-x:hidden;background:radial-gradient(circle at 15% 75%,rgba(232,75,181,.08),transparent 28%),linear-gradient(180deg,#070814 0%,#04050a 100%)}
body.ac3-page .entry-header,
body:has(.ac3-root) .entry-header,
body.ac3-page .entry-title,
body:has(.ac3-root) .entry-title,
body.ac3-page h1.entry-title,
body:has(.ac3-root) h1.entry-title,
body.ac3-page .ast-page-title,
body:has(.ac3-root) .ast-page-title,
body.ac3-page .page-title,
body:has(.ac3-root) .page-title{display:none}
body.ac3-page .entry-content,
body:has(.ac3-root) .entry-content,
body.ac3-page .post .entry-content,
body:has(.ac3-root) .post .entry-content{margin:0;padding:0}
body.ac3-page .entry-content>.wp-block-shortcode:has(>.ac3-root),
body:has(.ac3-root) .entry-content>.wp-block-shortcode:has(>.ac3-root),
body.ac3-page .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root),
body:has(.ac3-root) .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root){width:100vw;max-width:100vw;margin:0 calc(50% - 50vw);padding:0;overflow:visible;background:#04050a}
body.ac3-page .entry-content>.wp-block-shortcode:has(>.ac3-root)>*,
body:has(.ac3-root) .entry-content>.wp-block-shortcode:has(>.ac3-root)>*,
body.ac3-page .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root)>*,
body:has(.ac3-root) .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root)>*{max-width:none}
body.ac3-page .entry-content>.ac3-root,
body:has(.ac3-root) .entry-content>.ac3-root,
body.ac3-page .post .entry-content>.ac3-root,
body:has(.ac3-root) .post .entry-content>.ac3-root,
body.ac3-page .wp-block-post-content>.ac3-root,
body:has(.ac3-root) .wp-block-post-content>.ac3-root{width:100vw;max-width:100vw;margin:0 calc(50% - 50vw);background:#04050a}

.ac3-root{
  --ac3-card-bg:linear-gradient(145deg,rgba(20,22,43,.78),rgba(13,14,28,.93));
  --ac3-card-border:rgba(255,255,255,.065);
  --ac3-text:#fff;
  --ac3-muted:#b8c3df;
  --ac3-pink:#e84bb5;
  --ac3-blue:#5cc8f6;
  --ac3-purple:#7d63f0;
  --ac3-glow-pink:0 0 16px rgba(232,75,181,.20);
  --ac3-glow-blue:0 0 16px rgba(92,200,246,.20);
  position:relative;
  isolation:isolate;
  color:var(--ac3-text);
  background:#04050a;
  font-family:"Pretendard","Noto Sans KR",Arial,sans-serif;
  width:100%;
  max-width:none;
  margin-left:0;
  margin-right:0;
  min-height:100vh;
  overflow-x:clip;
  padding-bottom:40px;
}
.ac3-root-has-cta{padding-bottom:88px}
.ac3-root *{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
.ac3-root a{text-decoration:none}
.ac3-wrap{position:relative;z-index:1;padding-top:68px}
.ac3-container{width:min(1000px,calc(100% - 40px));margin:0 auto}
.ac3-topbar{position:fixed;top:0;left:0;right:0;z-index:99980;background:rgba(4,5,10,.94);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.055);overflow:hidden}
.ac3-topbar::before{content:"";position:absolute;left:-30%;bottom:0;width:42%;height:2px;border-radius:999px;background:linear-gradient(90deg,rgba(232,75,181,0),rgba(232,75,181,.58),rgba(92,200,246,.54),rgba(92,200,246,0));box-shadow:0 0 12px rgba(232,75,181,.16),0 0 12px rgba(92,200,246,.13);opacity:.46;animation:ac3TopbarSweep 4.8s ease-in-out infinite;pointer-events:none}
.admin-bar .ac3-topbar{top:32px}
.ac3-topbar-inner{display:flex;align-items:center;justify-content:space-between;height:68px;gap:18px;padding:0 76px 0 18px}
.ac3-brand{display:flex;align-items:center;gap:12px;min-width:0;height:100%}
.ac3-brand-badge{display:grid;place-items:center;width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,rgba(232,75,181,.14),rgba(92,200,246,.13));border:1px solid rgba(255,255,255,.09);color:#fff;font-size:18px;font-weight:900;line-height:1}
.ac3-icon-label{display:inline-flex;align-items:center;justify-content:center;gap:.36em;direction:ltr;unicode-bidi:isolate}
.ac3-ui-icon{display:inline-block;flex:0 0 auto;line-height:1;direction:ltr;unicode-bidi:isolate}
.ac3-icon-text{display:inline-block;min-width:0}
.ac3-brand-text{min-width:0}
.ac3-brand-title{font-weight:800;font-size:15px;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ac3-nav{display:flex;align-items:center;gap:20px;height:100%;overflow-x:auto;padding-bottom:0;scrollbar-width:none}
.ac3-nav::-webkit-scrollbar{display:none}
.ac3-nav-link{color:#a8adb7;font-size:14px;font-weight:600;white-space:nowrap;transition:color .18s ease}
.ac3-nav-link:hover{color:#eceff5}
.ac3-hero{position:relative;display:block;width:100vw;min-height:560px;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);padding:112px 0 128px;overflow:hidden;background:#04050a}
.ac3-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(5,6,18,.82),rgba(5,6,18,.54) 48%,rgba(5,6,18,.30)),var(--ac3-hero-bg);background-size:cover;background-position:center 18%;background-repeat:no-repeat;filter:brightness(.72) saturate(.82);-webkit-mask-image:linear-gradient(to bottom,#000 0%,#000 64%,rgba(0,0,0,.72) 80%,transparent 100%);mask-image:linear-gradient(to bottom,#000 0%,#000 64%,rgba(0,0,0,.72) 80%,transparent 100%)}
.ac3-hero::after{content:"";position:absolute;inset:0;background:linear-gradient(to bottom,rgba(4,5,10,.14) 0%,rgba(4,5,10,.10) 42%,rgba(4,5,10,.72) 84%,#04050a 100%),linear-gradient(90deg,rgba(4,5,10,.40),transparent 46%,rgba(4,5,10,.24));pointer-events:none}
.ac3-hero-media{position:relative;z-index:1;display:flex;width:min(1000px,calc(100% - 40px));min-height:360px;margin:0 auto;flex-direction:column;justify-content:space-between;padding:0;border:0;border-radius:0;background:none;overflow:visible;box-shadow:none}
.ac3-hero-content{position:relative;z-index:1;display:flex;max-width:720px;flex-direction:column;gap:18px}
.ac3-hero-badges{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.ac3-eyebrow{display:inline-flex;width:max-content;max-width:100%;padding:6px 12px;border-radius:20px;background:rgba(232,75,181,.045);border:1px solid rgba(232,75,181,.12);color:rgba(244,162,220,.78);font-size:12px;font-weight:650;line-height:1.3}
.ac3-hero-title{margin:0;color:#fff;font-size:clamp(32px,8vw,48px);font-weight:900;line-height:1.2;letter-spacing:0;word-break:keep-all}
.ac3-title-line{display:inline}
.ac3-accent{background:linear-gradient(90deg,#f4a2dc,#9fdaf7);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent}
.ac3-hero-desc{max-width:760px;margin:0;color:#dbe7ff;font-size:16px;line-height:1.7;text-shadow:0 2px 12px rgba(0,0,0,.74);word-break:keep-all}
.ac3-hero-points{position:relative;z-index:1;display:grid;width:min(1000px,calc(100% - 40px));grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin:34px auto 0}
.ac3-point-card{position:relative;overflow:hidden;padding:16px;border-radius:16px;background:rgba(255,255,255,.028);border:1px solid rgba(255,255,255,.045);animation:ac3GlassFloat 6.8s ease-in-out infinite}
.ac3-point-card:nth-child(2){background:linear-gradient(145deg,rgba(255,255,255,.048),rgba(255,255,255,.024));border-color:rgba(255,255,255,.075);box-shadow:0 10px 28px rgba(0,0,0,.32),inset 0 1px 0 rgba(255,255,255,.055);animation:none}
.ac3-point-card:nth-child(3){animation-delay:2.6s}
.ac3-point-card::after{content:"";position:absolute;inset:-35%;background:linear-gradient(115deg,transparent 30%,rgba(255,255,255,.1) 48%,rgba(255,255,255,.03) 56%,transparent 72%);transform:translateX(-55%) rotate(10deg);opacity:0;pointer-events:none;animation:ac3GlassShine 6.8s ease-in-out infinite}
.ac3-point-card:nth-child(2)::after{content:none}
.ac3-point-title{display:block;margin-bottom:6px;color:#fff;font-size:15px;line-height:1.35}
.ac3-point-title .ac3-icon-label{justify-content:flex-start}
.ac3-point-text{display:block;color:var(--ac3-muted);font-size:13px;line-height:1.45;word-break:keep-all}
.ac3-section{position:relative;padding:40px 0}
.ac3-generated-hero:not(.ac3-hero){position:relative;width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);padding:96px 0 104px;overflow:hidden;background:linear-gradient(135deg,#050612 0%,#0b0d1b 54%,#160915 100%)}
.ac3-generated-hero:not(.ac3-hero)::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(232,75,181,.14),transparent 38%,rgba(92,200,246,.10)),linear-gradient(to bottom,rgba(255,255,255,.05),transparent 52%,rgba(4,5,10,.88));pointer-events:none}
.ac3-generated-hero:not(.ac3-hero) .ac3-generated-hero-main{position:relative;z-index:1;display:flex;width:min(1000px,calc(100% - 40px));max-width:720px;margin:0 auto;flex-direction:column;gap:18px}
.ac3-generated-hero:not(.ac3-hero) .ac3-brand-badge{margin-bottom:2px}
.ac3-generated-hero:not(.ac3-hero) .ac3-chips{margin-top:2px}
.ac3-generated-hero:not(.ac3-hero) .ac3-chip{border-width:.5px;background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.20);box-shadow:0 8px 18px rgba(0,0,0,.18),inset 0 1px 0 rgba(255,255,255,.10);color:#fff;text-shadow:0 2px 10px rgba(0,0,0,.36);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)}
.ac3-generated-hero .ac3-hero-points{margin-top:34px}
.ac3-generated-root{padding:0 0 80px}
.ac3-generated-root .ac3-container{padding-top:0}
.ac3-generated-section{padding:34px 0}
.ac3-generated-section>.ac3-card{margin:0}
.ac3-generated-section .ac3-card h3:first-child{margin-top:0}
.ac3-section-aux{margin:16px 0;padding:34px 24px 42px;border-radius:28px;background:linear-gradient(180deg,rgba(255,255,255,.035),rgba(255,255,255,.014));border:1px solid rgba(255,255,255,.055)}
.ac3-section-head{position:relative;margin-bottom:24px}
.ac3-section-head::before{content:"SECTION";display:inline-flex;align-items:center;min-height:22px;margin-bottom:10px;padding:0 9px;border-radius:999px;background:rgba(92,200,246,.075);border:1px solid rgba(92,200,246,.16);color:#9bd8f3;font-size:10.5px;font-weight:850;line-height:1;letter-spacing:.08em}
.ac3-section-business .ac3-section-head::before{content:"SYSTEM"}
.ac3-section-route .ac3-section-head::before{content:"ROUTE"}
.ac3-generated-section-usecase .ac3-section-head::before{content:"CASE"}
.ac3-section-price .ac3-section-head::before{content:"PRICE"}
.ac3-section-aux .ac3-section-head::before{content:"CHECK"}
.ac3-section-checklist .ac3-section-head::before{content:"CHECK"}
.ac3-section-promise .ac3-section-head::before{content:"PROMISE"}
.ac3-section-first-guide .ac3-section-head::before{content:"GUIDE"}
.ac3-section-faq .ac3-section-head::before{content:"FAQ"}
.ac3-section-title{position:relative;margin:0 0 12px;padding-left:13px;color:#fff;font-size:clamp(24px,6vw,32px);font-weight:850;line-height:1.25;letter-spacing:0;word-break:keep-all}
.ac3-section-title::before{content:"";position:absolute;left:0;top:.2em;width:2px;height:1em;border-radius:999px;background:linear-gradient(180deg,rgba(232,75,181,.68),rgba(92,200,246,.58))}
.ac3-section-title::after{content:none}
.ac3-title-accent{display:inline;background:linear-gradient(90deg,#f4a2dc,#9fdaf7);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent}
.ac3-section-desc{margin:0;color:var(--ac3-muted);font-size:15px;line-height:1.65;word-break:keep-all}
.ac3-card{width:100%;padding:24px;border:1px solid var(--ac3-card-border);border-radius:18px;background:var(--ac3-card-bg);box-shadow:0 10px 26px rgba(0,0,0,.34);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px)}
.ac3-card-note,.ac3-region-strip{margin-top:16px}
.ac3-card p{margin:0;color:#c7d2ee;font-size:14px;line-height:1.8;word-break:keep-all}
.ac3-card p+p{margin-top:10px}
.ac3-card strong,.ac3-card b{color:#fff;font-weight:850}
.ac3-card-title,.ac3-mini-title{margin:0 0 14px;color:#fff;font-size:18px;font-weight:800;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-card-title:not(:first-child){margin-top:18px}
.ac3-common-card{position:relative;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:30px 64px;padding:28px 36px 38px;border-radius:24px;background:linear-gradient(145deg,rgba(20,22,43,.82),rgba(11,12,24,.95))}
.ac3-common-card-featured{border-color:rgba(232,75,181,.12);background:radial-gradient(circle at 12% 0,rgba(232,75,181,.10),transparent 38%),radial-gradient(circle at 100% 100%,rgba(92,200,246,.07),transparent 42%),linear-gradient(145deg,rgba(22,21,42,.88),rgba(9,11,23,.97));box-shadow:0 18px 42px rgba(0,0,0,.38),0 0 18px rgba(232,75,181,.055),inset 0 1px 0 rgba(255,255,255,.055)}
.ac3-common-card-featured::after{content:"";position:absolute;inset:0;border-radius:inherit;padding:1px;background:linear-gradient(135deg,rgba(232,75,181,.24),rgba(92,200,246,.18));-webkit-mask:linear-gradient(#fff 0 0) content-box,linear-gradient(#fff 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none;opacity:.55}
.ac3-common-count-0{display:block}
.ac3-common-count-0 .ac3-common-head{max-width:780px;margin:0;text-align:left;transform:none}
.ac3-common-summary{margin:14px 0 0;color:#c7d2ee;font-size:15px;line-height:1.75;word-break:keep-all}
.ac3-common-count-1::before,.ac3-common-count-3::before{content:"";position:absolute;left:50%;top:50%;width:1px;height:min(58%,220px);transform:translate(-50%,-50%);background:linear-gradient(180deg,transparent,rgba(255,255,255,.30),transparent);pointer-events:none}
.ac3-common-count-3{row-gap:46px}
.ac3-common-head{margin:0 0 30px;transform:translateY(-16px)}
.ac3-common-head::after{display:none}
.ac3-common-badge{display:inline-flex;align-items:center;min-height:24px;margin:0 0 18px;padding:0 10px;border-radius:999px;background:rgba(92,200,246,.075);border:1px solid rgba(92,200,246,.16);color:#9bd8f3;font-size:11px;font-weight:850;line-height:1;letter-spacing:.08em}
.ac3-common-section-title{margin:0;color:#fff;font-size:19px;font-weight:850;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-card .ac3-common-desc{margin:10px 0 0;color:#c7d2ee;font-size:15px;line-height:1.75;word-break:keep-all}
.ac3-common-grid{display:contents}
.ac3-common-block{position:relative;min-width:0}
.ac3-common-count-2 .ac3-common-head{grid-column:1 / -1;width:calc((100% - 64px) / 2)}
.ac3-common-count-2 .ac3-common-block{align-self:center}
.ac3-common-count-2 .ac3-common-block:nth-child(even)::before{content:"";position:absolute;left:-32px;top:50%;width:1px;height:min(118%,180px);transform:translateY(-50%);background:linear-gradient(180deg,transparent,rgba(255,255,255,.30),transparent);pointer-events:none}
.ac3-common-count-1 .ac3-common-block:first-child,.ac3-common-count-3 .ac3-common-block:first-child{padding-top:18px}
.ac3-common-title{margin:0 0 10px;color:#fff;font-size:18px;font-weight:800;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-common-block p{margin:0;color:#c7d2ee;font-size:15px;line-height:1.75;word-break:keep-all}
.ac3-grid-2{display:grid;grid-template-columns:1fr;gap:22px}
.ac3-business-grid{align-items:stretch}
.ac3-section-business .ac3-grid-2 .ac3-card{min-height:210px;padding:30px 40px;border:1px solid rgba(255,255,255,.075);border-radius:26px;background:linear-gradient(145deg,rgba(20,22,43,.82),rgba(11,12,24,.95));box-shadow:0 16px 40px rgba(0,0,0,.34),inset 0 1px 0 rgba(255,255,255,.045);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.ac3-section-business .ac3-grid-2 .ac3-card:nth-child(2){background:radial-gradient(circle at 0 0,rgba(92,200,246,.075),transparent 34%),linear-gradient(145deg,rgba(20,22,43,.82),rgba(11,12,24,.95))}
.ac3-section-business .ac3-grid-2 .ac3-card .ac3-card-title{display:flex;align-items:center;gap:12px;margin-bottom:20px;font-size:21px}
.ac3-card-icon{display:inline-flex;align-items:center;justify-content:center;line-height:1}
.ac3-business-card .ac3-list{gap:14px}
.ac3-business-card .ac3-list li{padding-left:24px;color:#d7deef;font-size:17px;line-height:1.6}
.ac3-business-card .ac3-list li::before{top:.65em;width:8px;height:8px;background:#44c8ff;box-shadow:0 0 16px rgba(68,200,255,.34)}
.ac3-section-business .ac3-grid-2 .ac3-card:nth-child(2) .ac3-list li::before{background:#44c8ff}
.ac3-list,.ac3-steps{display:flex;flex-direction:column;gap:12px;margin:0;padding:0;list-style:none}
.ac3-list li,.ac3-steps li{position:relative;margin:0;color:#e2e8f0;font-size:15px;line-height:1.55;word-break:keep-all}
.ac3-list li{padding-left:16px}
.ac3-list li::before{content:"";position:absolute;left:0;top:.72em;width:5px;height:5px;border-radius:50%;background:rgba(92,200,246,.82);box-shadow:none}
.ac3-steps{counter-reset:ac3-step}
.ac3-steps li{counter-increment:ac3-step;min-height:48px;padding:12px 14px 12px 54px;border-radius:999px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06)}
.ac3-steps li::before{content:counter(ac3-step,decimal-leading-zero);position:absolute;left:12px;top:50%;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:999px;transform:translateY(-50%);background:linear-gradient(135deg,rgba(232,75,181,.86),rgba(92,200,246,.86));color:#fff;font-size:12px;font-weight:900}
.ac3-card-featured{margin-bottom:16px}
.ac3-card-featured{position:relative;border-color:rgba(232,75,181,.15);box-shadow:0 12px 30px rgba(0,0,0,.40),0 0 18px rgba(232,75,181,.055),0 0 18px rgba(92,200,246,.05)}
.ac3-card-featured::after{content:"";position:absolute;inset:0;border-radius:inherit;padding:1px;background:linear-gradient(135deg,rgba(232,75,181,.32),rgba(92,200,246,.28));-webkit-mask:linear-gradient(#fff 0 0) content-box,linear-gradient(#fff 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none;opacity:.55}
.ac3-image-carousel{position:relative;margin-top:46px;perspective:1000px;perspective-origin:50% 45%}
.ac3-carousel-track{--ac3-cube-depth:500px;--ac3-cube-depth-negative:-500px;position:relative;display:block;min-height:220px;aspect-ratio:16/9;transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(0deg);transform-style:preserve-3d;transition:transform 1.8s cubic-bezier(.45,0,.55,1);will-change:transform}
.ac3-carousel-track.ac3-cube-resetting{transition:none}
.ac3-carousel-track.ac3-cube-animate-next{transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(-90deg)}
.ac3-carousel-track.ac3-cube-animate-prev{transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(90deg)}
.ac3-inline-image.ac3-carousel-slide{position:absolute;inset:0;margin:0;opacity:0;pointer-events:none;backface-visibility:hidden;transform-style:preserve-3d;transition:opacity .24s ease,filter 1.8s ease}
.ac3-inline-image.ac3-carousel-slide.ac3-cube-front,.ac3-inline-image.ac3-carousel-slide.ac3-cube-side-next,.ac3-inline-image.ac3-carousel-slide.ac3-cube-side-prev{opacity:1;pointer-events:auto}
.ac3-image-carousel:not([data-ac3-carousel-ready="1"]) .ac3-carousel-slide:first-child{opacity:1;pointer-events:auto;transform:rotateY(0deg) translateZ(var(--ac3-cube-depth))}
.ac3-inline-image.ac3-carousel-slide.ac3-cube-front{filter:brightness(1.02) saturate(1.04);transform:rotateY(0deg) translateZ(var(--ac3-cube-depth))}
.ac3-inline-image.ac3-carousel-slide.ac3-cube-side-next{filter:brightness(.68) saturate(.88);transform:rotateY(90deg) translateZ(var(--ac3-cube-depth))}
.ac3-inline-image.ac3-carousel-slide.ac3-cube-side-prev{filter:brightness(.76) saturate(.92);transform:rotateY(-90deg) translateZ(var(--ac3-cube-depth))}
.ac3-carousel-controls{position:absolute;inset:0;z-index:4;opacity:0;pointer-events:none;transition:opacity .2s ease}
.ac3-inline-image.ac3-carousel-slide.ac3-cube-front .ac3-carousel-controls{opacity:1}
.ac3-image-carousel:not([data-ac3-carousel-ready="1"]) .ac3-carousel-slide:first-child .ac3-carousel-controls{opacity:1}
.ac3-carousel-arrow{position:absolute;top:50%;z-index:3;display:grid;place-items:center;width:42px;height:72px;border:0;border-radius:10px;transform:translateY(-50%);background:transparent;color:rgba(255,255,255,.82);font-size:54px;font-weight:260;line-height:1;cursor:pointer;text-shadow:0 3px 16px rgba(0,0,0,.78);box-shadow:none;outline:0;transition:color .18s ease,opacity .18s ease,transform .18s ease}
.ac3-carousel-arrow:hover,.ac3-carousel-arrow:focus,.ac3-carousel-arrow:active{background:transparent;color:#fff;transform:translateY(-50%) scale(1.03)}
.ac3-carousel-arrow-prev{left:18px}
.ac3-carousel-arrow-next{right:18px}
.ac3-carousel-controls .ac3-carousel-arrow{pointer-events:auto}
.ac3-inline-image{position:relative;display:block;min-height:220px;margin:18px 0 0;border:1px solid rgba(255,255,255,.075);border-radius:18px;background:linear-gradient(145deg,rgba(18,20,40,.82),rgba(10,11,22,.94));overflow:hidden;box-shadow:0 18px 44px rgba(0,0,0,.44),inset 0 1px 0 rgba(255,255,255,.06)}
.ac3-single-image{margin-top:46px}
.ac3-inline-image img{position:relative;z-index:0;display:block;width:100%;height:100%;min-height:220px;object-fit:cover}
.ac3-inline-image::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(135deg,rgba(255,255,255,.11),transparent 22%,transparent 72%,rgba(0,0,0,.22));pointer-events:none}
.ac3-inline-image::after{content:"";position:absolute;inset:0;z-index:2;border-radius:inherit;border:1px solid rgba(255,255,255,.11);background:linear-gradient(90deg,rgba(255,255,255,.075),transparent 18%,transparent 78%,rgba(0,0,0,.22));box-shadow:inset 18px 0 28px rgba(255,255,255,.04),inset -26px 0 36px rgba(0,0,0,.22);pointer-events:none}
.ac3-inline-image.ac3-cube-side-next::after{background:linear-gradient(90deg,rgba(0,0,0,.44),rgba(0,0,0,.16) 40%,rgba(255,255,255,.08));box-shadow:inset 0 0 0 2px rgba(0,0,0,.34),inset -34px 0 42px rgba(0,0,0,.38)}
.ac3-inline-image.ac3-cube-side-prev::after{background:linear-gradient(90deg,rgba(255,255,255,.08),rgba(0,0,0,.14) 56%,rgba(0,0,0,.38));box-shadow:inset 0 0 0 2px rgba(0,0,0,.30),inset 34px 0 42px rgba(0,0,0,.34)}
.ac3-section-first-guide,.ac3-section-checklist{margin:40px 0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
.ac3-section-first-guide .ac3-section-head,.ac3-section-checklist .ac3-section-head{margin-bottom:26px}
.ac3-section-first-guide .ac3-section-title,.ac3-section-checklist .ac3-section-title{padding-left:13px}
.ac3-section-first-guide .ac3-section-title::before,.ac3-section-checklist .ac3-section-title::before{content:"";position:absolute;left:0;top:.2em;width:2px;height:1em;border-radius:999px;background:linear-gradient(180deg,rgba(232,75,181,.68),rgba(92,200,246,.58))}
.ac3-guide-timeline{display:flex;width:min(880px,100%);flex-direction:column;gap:0;margin:22px auto 0;padding:14px 42px 24px;border-top:0;perspective:1200px}
.ac3-guide-item{--guide-accent:#36c8ff;position:relative;z-index:1;width:min(760px,calc(100% - 84px));min-width:0;min-height:136px;padding:25px 34px 28px;border:1px solid rgba(255,255,255,.09);border-radius:30px;background:radial-gradient(circle at 18% 0,rgba(92,200,246,.12),transparent 34%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));box-shadow:0 24px 44px rgba(0,0,0,.34),0 8px 0 rgba(3,4,12,.62),inset 0 1px 0 rgba(255,255,255,.10);overflow:hidden;cursor:pointer;outline:0;transform:perspective(900px) rotateX(5deg) rotateY(-5deg) translateY(0) scale(.985);transform-origin:center top;transition:transform .28s cubic-bezier(.2,.8,.2,1),border-color .22s ease,box-shadow .22s ease,background .22s ease}
.ac3-guide-item+.ac3-guide-item{margin-top:-8px}
.ac3-guide-item:nth-child(1){z-index:4}
.ac3-guide-item:nth-child(2){--guide-accent:#ff43c7;z-index:3;margin-left:42px;background:radial-gradient(circle at 18% 0,rgba(232,75,181,.13),transparent 34%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));transform:perspective(900px) rotateX(5deg) rotateY(-2deg) translateY(0) scale(.985)}
.ac3-guide-item:nth-child(3){--guide-accent:#9b65ff;z-index:2;margin-left:84px;background:radial-gradient(circle at 18% 0,rgba(145,76,255,.13),transparent 34%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));transform:perspective(900px) rotateX(5deg) rotateY(1deg) translateY(0) scale(.985)}
.ac3-guide-item:nth-child(4){--guide-accent:#9fdaf7;z-index:1;margin-left:126px;transform:perspective(900px) rotateX(5deg) rotateY(4deg) translateY(0) scale(.985)}
.ac3-guide-item::before{content:"";position:absolute;left:32px;right:32px;top:0;height:1px;background:linear-gradient(90deg,transparent,var(--guide-accent),transparent);opacity:.75}
.ac3-guide-item::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 18%,rgba(255,255,255,.10) 48%,transparent 72%);opacity:.18;pointer-events:none}
.ac3-guide-item:hover,.ac3-guide-item:focus-visible{border-color:rgba(255,255,255,.15);transform:perspective(900px) rotateX(1deg) rotateY(0) translateY(-8px) scale(1);box-shadow:0 30px 52px rgba(0,0,0,.40),0 10px 0 rgba(3,4,12,.58),0 0 22px rgba(92,200,246,.08),inset 0 1px 0 rgba(255,255,255,.13)}
.ac3-guide-item:focus-visible{box-shadow:0 30px 52px rgba(0,0,0,.40),0 10px 0 rgba(3,4,12,.58),0 0 0 3px rgba(92,200,246,.24),inset 0 1px 0 rgba(255,255,255,.13)}
.ac3-guide-item.is-active,.ac3-guide-item:nth-child(2).is-active,.ac3-guide-item:nth-child(3).is-active,.ac3-guide-item:nth-child(4).is-active{z-index:20;border-color:rgba(255,255,255,.18);transform:perspective(900px) translateZ(24px) rotateX(0) rotateY(0) translateY(-14px) scale(1.015);box-shadow:0 36px 64px rgba(0,0,0,.46),0 16px 44px rgba(232,75,181,.13),0 0 28px rgba(92,200,246,.10),inset 0 1px 0 rgba(255,255,255,.16)}
.ac3-guide-title{display:block;margin:0 0 14px;color:var(--guide-accent);font-size:18px;font-weight:760;line-height:1.35;word-break:keep-all}
.ac3-guide-item p{margin:0;color:#c8d2ea;font-size:16px;line-height:1.7;word-break:keep-all}
.ac3-check-item{display:grid;grid-template-columns:auto 1fr;align-items:center;gap:18px}
.ac3-guide-no{display:inline-flex;align-items:center;justify-content:center;width:50px;height:50px;border-radius:999px;background:linear-gradient(135deg,#78d0ff,var(--guide-accent));box-shadow:0 0 24px rgba(232,75,181,.28),0 10px 24px rgba(0,0,0,.22);color:#fff;font-size:14px;font-weight:900;line-height:1}
.ac3-section-route{margin:40px 0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
.ac3-section-route .ac3-section-head{margin-bottom:26px}
.ac3-route-tabs{width:100%;margin:0 auto;padding:6px 0 24px;border:0;border-radius:0;background:transparent;box-shadow:none;perspective:1200px}
.ac3-route-tablist{position:sticky;top:76px;z-index:20;display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:flex-start;gap:8px;width:100%;margin:0 0 5px;padding:4px 0 0 24px;background:transparent}
.admin-bar .ac3-route-tablist{top:108px}
.ac3-route-tab{position:relative;z-index:1;display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:0 17px;border:1px solid rgba(92,200,246,.20);border-radius:17px;background:linear-gradient(145deg,rgba(34,43,73,.94),rgba(18,24,45,.96));box-shadow:0 8px 18px rgba(0,0,0,.20),inset 0 1px 0 rgba(255,255,255,.12);color:#e2efff;font-size:14px;font-weight:760;line-height:1;cursor:pointer;transform:translateY(0);transition:background .18s ease,border-color .18s ease,color .18s ease,transform .2s ease,box-shadow .2s ease}
.ac3-route-tab:hover{z-index:2;transform:translateY(-2px);border-color:rgba(92,200,246,.36);background:linear-gradient(145deg,rgba(40,50,84,.96),rgba(21,28,52,.98));color:#fff}
.ac3-route-tab.is-active{z-index:3;border-color:rgba(232,75,181,.42);background:linear-gradient(145deg,rgba(64,36,76,.96),rgba(30,24,52,.98));color:#fff;transform:translateY(-2px);box-shadow:0 10px 20px rgba(0,0,0,.24),0 0 18px rgba(232,75,181,.15),inset 0 1px 0 rgba(255,255,255,.14)}
.ac3-route-panel{position:relative;width:100%;min-height:210px;margin:0 auto;padding:38px 38px 32px;border:1px solid rgba(255,255,255,.09);border-radius:30px;background:radial-gradient(circle at 16% 0,rgba(92,200,246,.11),transparent 34%),radial-gradient(circle at 92% 14%,rgba(232,75,181,.08),transparent 38%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));box-shadow:0 28px 52px rgba(0,0,0,.36),0 10px 0 rgba(3,4,12,.58),inset 0 1px 0 rgba(255,255,255,.10);overflow:hidden;transform:perspective(1000px) rotateX(3deg) rotateY(-2deg) scale(.99);transform-origin:center top;transition:transform .24s ease,border-color .2s ease,box-shadow .2s ease}
.ac3-route-panel::before{content:"";position:absolute;left:34px;right:34px;top:0;height:1px;background:linear-gradient(90deg,transparent,rgba(92,200,246,.68),rgba(232,75,181,.42),transparent);opacity:.74}
.ac3-route-panel::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 18%,rgba(255,255,255,.09) 48%,transparent 72%);opacity:.15;pointer-events:none}
.ac3-route-panel:hover,.ac3-route-panel.is-switching{transform:perspective(1000px) rotateX(1deg) rotateY(0) translateY(-3px) scale(1);border-color:rgba(255,255,255,.13);box-shadow:0 34px 58px rgba(0,0,0,.40),0 12px 0 rgba(3,4,12,.54),0 0 24px rgba(92,200,246,.08),inset 0 1px 0 rgba(255,255,255,.12)}
.ac3-route-panel[hidden]{display:none}
.ac3-route-title{position:relative;z-index:1;margin:0 0 12px;color:#fff;font-size:20px;font-weight:900;line-height:1.35;word-break:keep-all}
.ac3-route-panel p{position:relative;z-index:1;margin:0;color:#c7d2ee;font-size:16px;line-height:1.75;word-break:keep-all}
.ac3-region-strip{position:relative;z-index:1;margin-top:20px;padding:16px 18px;border:1px solid rgba(255,255,255,.06);border-radius:22px;background:rgba(255,255,255,.035);overflow:hidden}
.ac3-region-title{position:relative;display:block;margin-bottom:12px;color:rgba(241,245,249,.9);font-size:14px;font-weight:900;line-height:1.3}
.ac3-region-list{display:flex;flex-wrap:wrap;gap:8px;overflow:visible;scrollbar-width:none}
.ac3-region-list::-webkit-scrollbar{display:none}
.ac3-region-chip,.ac3-chip{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;min-height:30px;padding:0 12px;border-radius:999px;border:1px solid rgba(92,200,246,.18);background:rgba(92,200,246,.075);color:#eff6ff;font-size:12px;font-weight:650;line-height:1;white-space:nowrap}
.ac3-region-chip:nth-child(n+4){background:transparent}
.ac3-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
.ac3-price-card{grid-column:1 / -1}
.ac3-section-business .ac3-grid-2 .ac3-price-card{background:radial-gradient(circle at 0 0,rgba(232,75,181,.07),transparent 34%),radial-gradient(circle at 100% 0,rgba(92,200,246,.08),transparent 38%),linear-gradient(145deg,rgba(18,20,38,.86),rgba(9,10,22,.96))}
.ac3-price-table{width:100%;margin-top:26px;border:0;border-collapse:collapse;border-spacing:0;table-layout:fixed;background:transparent}
.ac3-root .ac3-price-table,.ac3-root .ac3-price-table tbody,.ac3-root .ac3-price-table tr{border:0;background:transparent}
.ac3-root .ac3-price-table th,.ac3-root .ac3-price-table td{border:0;border-bottom:1px solid rgba(255,255,255,.075);background:transparent}
.ac3-price-table th,.ac3-price-table td{padding:18px 0;font-size:17px;line-height:1.45;word-break:keep-all}
.ac3-price-table th{width:30%;color:#b8c3df;font-weight:800;text-align:left}
.ac3-price-table td{color:#fff;font-weight:850;text-align:left}
.ac3-price-table .ac3-price-note-cell{width:40%;color:#aeb9d2;font-size:14px;font-weight:600;line-height:1.55}
.ac3-price-mobile-note{display:none}
.ac3-price-table tr:last-child th,.ac3-price-table tr:last-child td{border-bottom:0}
.ac3-promise-quotes{margin-top:16px}
.ac3-promise-quotes .ac3-card{position:relative;overflow:hidden;background:linear-gradient(145deg,rgba(255,255,255,.06),rgba(255,255,255,.025))}
.ac3-promise-quotes .ac3-card::before{content:"";position:absolute;right:18px;top:12px;width:34px;height:24px;border-left:3px solid rgba(232,75,181,.13);border-right:3px solid rgba(92,200,246,.11);transform:skewX(-10deg);pointer-events:none}
.ac3-quote-text{position:relative;color:#fff;font-size:15px;line-height:1.8;font-weight:800}
.ac3-section-faq .ac3-section-head{width:100%;margin-right:auto;margin-left:auto}
.ac3-faq-card{width:100%;max-width:100%;background:transparent;border:0;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none;padding:0}
.ac3-faq-list{display:flex;flex-direction:column;width:100%;margin:10px auto 0;padding-bottom:8px}
.ac3-faq-item{position:relative;z-index:1;width:100%;max-width:100%;margin:-10px auto 0;border:1px solid rgba(255,255,255,.06);border-radius:18px;background:linear-gradient(145deg,rgba(18,20,38,.78),rgba(10,11,22,.9));box-shadow:0 6px 16px rgba(0,0,0,.16);overflow:hidden;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease,background .22s ease}
.ac3-faq-item:first-child{margin-top:0}
.ac3-faq-item:hover{z-index:2;border-color:rgba(255,255,255,.1);box-shadow:0 10px 22px rgba(0,0,0,.2)}
.ac3-faq-item[open]{z-index:4;transform:translateY(-8px);margin-bottom:12px;border-color:rgba(232,75,181,.11);box-shadow:0 14px 28px rgba(0,0,0,.24);background:linear-gradient(145deg,rgba(20,22,42,.86),rgba(11,12,24,.95))}
.ac3-faq-q{position:relative;display:flex;align-items:center;min-height:76px;padding:18px 52px 18px 20px;color:#fff;font-size:15px;font-weight:800;line-height:1.45;list-style:none;cursor:pointer;word-break:keep-all}
.ac3-faq-q::-webkit-details-marker{display:none}
.ac3-faq-q::after{content:"+";position:absolute;top:50%;right:16px;display:grid;place-items:center;width:24px;height:24px;border-radius:999px;transform:translateY(-50%);background:rgba(255,255,255,.05);color:#fff;font-size:18px;font-weight:500;transition:transform .18s ease,background-color .18s ease}
.ac3-faq-item[open] .ac3-faq-q::after{transform:translateY(-50%) rotate(45deg);background:rgba(232,75,181,.10)}
.ac3-faq-a{padding:0 20px 18px}
.ac3-faq-a p{margin:0;color:var(--ac3-muted);font-size:13px;line-height:1.65;word-break:keep-all}
.ac3-final-card{position:relative;overflow:hidden;padding:24px 0 12px;text-align:center;border:0;background:transparent;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none}
.ac3-final-card::before{content:none}
.ac3-final-quote{position:relative;width:min(100%,780px);margin:0 auto;padding:22px 34px 18px;color:#fff}
.ac3-final-quote::before,.ac3-final-quote::after{position:absolute;color:rgba(232,75,181,.34);font-family:Georgia,serif;font-size:64px;font-weight:700;line-height:1;pointer-events:none}
.ac3-final-quote::before{content:"\201C";left:4px;top:-4px}
.ac3-final-quote::after{content:"\201D";right:8px;bottom:-12px}
.ac3-final-quote p{position:relative;z-index:1;margin:0;color:#fff;font-size:clamp(16px,2.4vw,21px);font-weight:650;line-height:1.6;word-break:keep-all}
.ac3-final-inline-cta{display:flex;justify-content:center;margin-top:12px}
.ac3-inline-cta{display:flex;justify-content:center}
.ac3-final-divider{width:100%;height:1px;margin:28px 0 22px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.12),transparent)}
.ac3-link-card{width:100%;text-align:center}
.ac3-link-list{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.ac3-link-chip{position:relative;display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 14px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:#e5e7eb;font-size:12px;font-weight:650;line-height:1;overflow:hidden;transition:transform .18s ease,background .18s ease,border-color .18s ease}
.ac3-link-chip:hover{transform:translateY(-1px);background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff}
.ac3-link-chip-parent{background:rgba(92,200,246,.11);border-color:rgba(92,200,246,.22);color:#f4fbff}
.ac3-empty-text{margin:0;color:var(--ac3-muted);font-size:14px;line-height:1.6}
.ac3-cta-related{width:100%;margin-top:0;padding-top:0;text-align:center}
.ac3-cta-related-title{margin-bottom:12px;color:#fff;font-size:14px;font-weight:700;line-height:1.35;text-align:center}
.ac3-cta-links{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.ac3-cta-main{display:inline-flex;align-items:center;justify-content:center;min-width:220px;min-height:52px;margin:22px auto 0;padding:0 28px;border-radius:999px;background:linear-gradient(135deg,#e84bb5,#c23a97);box-shadow:0 0 18px rgba(232,75,181,.24),0 12px 30px rgba(0,0,0,.26);color:#fff;font-size:16px;font-weight:850;line-height:1;animation:ac3CtaPulse 2.1s ease-in-out infinite;transition:transform .1s ease,filter .18s ease}
.ac3-cta-main:hover{filter:brightness(1.06);color:#fff}
.ac3-cta-main:active{transform:scale(.96)}
.ac3-cta-main-disabled{background:rgba(255,255,255,.08);box-shadow:none;color:rgba(255,255,255,.72);animation:none}
.ac3-floating-cta{position:fixed;right:22px;bottom:22px;z-index:99980;display:flex;flex-direction:column;gap:8px;padding:0;background:transparent;border:0;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none;transition:opacity .2s ease,transform .2s ease,visibility .2s ease}
.ac3-floating-cta.is-hidden{opacity:0;visibility:hidden;transform:translateY(18px)}
.ac3-floating-link{display:flex;align-items:center;justify-content:center;min-width:142px;min-height:46px;padding:0 18px;border-radius:999px;font-size:14px;font-weight:840;line-height:1;color:#fff;box-shadow:0 12px 28px rgba(0,0,0,.38);transition:transform .1s ease,filter .18s ease}
.ac3-floating-link:active{transform:scale(.96)}
.ac3-floating-link-sub{background:rgba(30,32,48,.92);border:1px solid rgba(255,255,255,.14);color:rgba(255,255,255,.86)}
.ac3-floating-link-main{background:linear-gradient(135deg,#d95a9c,#8f2d75);border:1px solid rgba(255,255,255,.12);box-shadow:0 0 16px rgba(217,90,156,.20),0 12px 28px rgba(0,0,0,.42);animation:ac3CallGlow 1.9s ease-in-out infinite}
.ac3-floating-link-main:hover{filter:brightness(1.06);color:#fff}

@keyframes ac3TopbarSweep{0%{transform:translateX(0);opacity:.14}18%{opacity:.56}50%{transform:translateX(250%);opacity:.68}82%{opacity:.34}100%{transform:translateX(420%);opacity:.08}}
@keyframes ac3CtaPulse{0%,100%{filter:brightness(1);box-shadow:0 0 18px rgba(232,75,181,.24),0 12px 30px rgba(0,0,0,.26)}50%{filter:brightness(1.08);box-shadow:0 0 28px rgba(232,75,181,.40),0 16px 36px rgba(0,0,0,.30)}}
@keyframes ac3GlassFloat{0%,100%{transform:translateY(0);box-shadow:0 10px 30px rgba(0,0,0,.5);border-color:rgba(255,255,255,.08)}50%{transform:translateY(-3px);box-shadow:0 14px 36px rgba(0,0,0,.56);border-color:rgba(255,255,255,.14)}}
@keyframes ac3GlassShine{0%,15%{transform:translateX(-62%) rotate(10deg);opacity:0}28%{opacity:.55}45%,100%{transform:translateX(62%) rotate(10deg);opacity:0}}
@keyframes ac3CallGlow{0%,100%{filter:brightness(1);box-shadow:0 0 16px rgba(232,75,181,.22)}50%{filter:brightness(1.08);box-shadow:0 0 22px rgba(232,75,181,.34)}}

@media (min-width:768px){
  .ac3-grid-2{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:767px){
  .ac3-root-has-cta{padding-bottom:78px}
  .ac3-wrap{padding-top:70px}
  .ac3-container{width:min(100% - 32px,1000px)}
  .ac3-topbar{top:0;left:0;right:0}
  .admin-bar .ac3-topbar{top:46px}
  .ac3-topbar-inner{align-items:flex-start;justify-content:center;flex-direction:column;gap:7px;height:70px;padding:8px 14px}
  .ac3-brand{gap:8px;height:auto}
  .ac3-brand-badge{width:28px;height:28px;border-radius:9px;font-size:16px}
  .ac3-brand-title{font-size:13px}
  .ac3-nav{gap:12px;height:auto;padding-bottom:0}
  .ac3-nav-link{font-size:12px}
  .ac3-hero{min-height:520px;padding:92px 0 112px}
  .ac3-hero-media{min-height:350px;padding:0}
  .ac3-generated-hero:not(.ac3-hero){padding:76px 0 84px}
  .ac3-section{padding:28px 0}
  .ac3-section-aux{padding:26px 18px 30px;border-radius:22px}
  .ac3-card{padding:18px;border-radius:16px}
  .ac3-common-card{display:block;padding:26px 20px 30px;border-radius:22px}
  .ac3-common-card::before,.ac3-common-card::after{display:none}
  .ac3-common-head{margin-bottom:24px;transform:none}
  .ac3-common-head::after{content:"";display:block;width:min(180px,56%);height:1px;margin:24px auto 0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent)}
  .ac3-common-badge{margin-bottom:14px}
  .ac3-common-grid{display:grid;grid-template-columns:1fr;gap:20px}
  .ac3-common-count-2 .ac3-common-head{width:auto}
  .ac3-common-count-1 .ac3-common-block:first-child,.ac3-common-count-3 .ac3-common-block:first-child{padding-top:0}
  .ac3-common-block::before{display:none}
  .ac3-common-block:not(:last-child)::after{content:"";display:block;width:min(180px,56%);height:1px;margin:24px auto 0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent)}
  .ac3-common-section-title{font-size:19px}
  .ac3-region-list{flex-wrap:nowrap;overflow-x:auto;overscroll-behavior-x:contain;padding-right:32px;-webkit-mask-image:linear-gradient(90deg,#000 0,#000 calc(100% - 30px),transparent);mask-image:linear-gradient(90deg,#000 0,#000 calc(100% - 30px),transparent)}
  .ac3-guide-timeline{width:100%;margin-top:18px;padding:0 0 16px}
  .ac3-guide-item{width:100%;min-height:auto;margin-left:0;padding:20px 22px 22px;border-radius:26px;transform:perspective(820px) rotateX(4deg) translateY(0) scale(.985)}
  .ac3-guide-item:nth-child(2),.ac3-guide-item:nth-child(3),.ac3-guide-item:nth-child(4){margin-left:0;transform:perspective(820px) rotateX(4deg) translateY(0) scale(.985)}
  .ac3-guide-item+.ac3-guide-item{margin-top:-8px}
  .ac3-guide-item.is-active,.ac3-guide-item:nth-child(2).is-active,.ac3-guide-item:nth-child(3).is-active,.ac3-guide-item:nth-child(4).is-active{transform:perspective(820px) translateZ(18px) rotateX(0) translateY(-10px) scale(1.01)}
  .ac3-route-tabs{width:100%;padding:4px 0 18px}
  .ac3-route-tablist{top:78px;justify-content:flex-start;flex-wrap:nowrap;width:100%;margin:0 0 5px;padding:4px 0 0 8px;gap:6px;overflow-x:auto;overscroll-behavior-x:contain;scrollbar-width:none}
  .ac3-route-tablist::-webkit-scrollbar{display:none}
  .admin-bar .ac3-route-tablist{top:124px}
  .ac3-route-panel{width:100%;min-height:auto;padding:24px 22px 22px;border-radius:26px;transform:perspective(860px) rotateX(3deg) rotateY(-1deg) translateY(0) scale(.99)}
  .ac3-route-panel:hover,.ac3-route-panel.is-switching{transform:perspective(860px) rotateX(1deg) translateY(-2px) scale(1)}
  .ac3-business-card .ac3-list li{font-size:15px}
  .ac3-section-business .ac3-grid-2 .ac3-card{min-height:auto;padding:20px}
  .ac3-price-table{margin-top:20px}
  .ac3-price-table th,.ac3-price-table td{padding:14px 0;font-size:15px}
  .ac3-price-table th{width:42%}
  .ac3-price-table .ac3-price-note-cell{display:none}
  .ac3-price-table td{position:relative;display:flex;align-items:center;justify-content:space-between;gap:8px}
  .ac3-price-value{min-width:0}
  .ac3-price-mobile-note{position:relative;z-index:4;display:block;margin:0}
  .ac3-price-mobile-note summary{display:inline-grid;place-items:center;width:24px;height:24px;border:1px solid rgba(232,75,181,.24);border-radius:999px;background:rgba(232,75,181,.09);color:#f4a2dc;font-size:12px;font-weight:850;line-height:1;list-style:none;cursor:pointer}
  .ac3-price-mobile-note summary::-webkit-details-marker{display:none}
  .ac3-price-mobile-note[open]{z-index:8}
  .ac3-price-mobile-note p{position:absolute;right:0;top:calc(100% + 8px);width:min(220px,calc(100vw - 72px));margin:0;padding:10px 12px;border:1px solid rgba(255,255,255,.07);border-radius:14px;background:rgba(24,25,41,.98);box-shadow:0 12px 26px rgba(0,0,0,.30);color:#b8c3df;font-size:13px;font-weight:550;line-height:1.55}
  .ac3-floating-cta{left:0;right:0;bottom:0;display:grid;grid-template-columns:3fr 7fr;gap:10px;padding:9px 14px;background:rgba(10,11,22,.92);border-top:1px solid rgba(255,255,255,.10);box-shadow:0 -10px 36px rgba(0,0,0,.46);backdrop-filter:blur(15px);-webkit-backdrop-filter:blur(15px)}
  .ac3-floating-cta.is-hidden{transform:translateY(110%)}
  .ac3-floating-link{min-width:0;min-height:46px;padding:0 14px;border-radius:14px;font-size:14px}
}
@media (max-width:480px){
  .ac3-container{width:min(100% - 24px,1000px)}
  .ac3-wrap{padding-top:70px}
  .ac3-topbar{top:0}
  .admin-bar .ac3-topbar{top:46px}
  .ac3-hero-content{transform:translateY(-10px)}
  .ac3-hero-title{font-size:30px;line-height:1.22}
  .ac3-hero-title .ac3-title-line{display:block}
  .ac3-hero-desc{font-size:15px}
  .ac3-hero-points{grid-template-columns:1fr}
  .ac3-section{padding:24px 0}
  .ac3-section-title{font-size:24px}
  .ac3-section-desc{font-size:14px}
  .ac3-card{padding:16px}
  .ac3-section-business .ac3-grid-2 .ac3-card{padding:18px}
  .ac3-hero-media{min-height:380px;padding:0;border-radius:0}
  .ac3-hero::before{background-position:center top}
  .ac3-guide-timeline{padding-top:0}
  .ac3-guide-title{font-size:18px}
  .ac3-route-title{font-size:18px}
  .ac3-route-tab{flex:0 0 auto;min-height:38px;padding:0 12px;border-radius:15px;font-size:13px}
  .ac3-guide-no{width:42px;height:42px;font-size:12px}
  .ac3-faq-list{width:100%}
  .ac3-faq-card{padding:0}
  .ac3-faq-q{min-height:66px;padding:16px 48px 16px 18px;font-size:14px}
  .ac3-faq-a{padding:0 18px 16px}
  .ac3-final-card{padding:22px 0 8px}
  .ac3-final-quote{padding:20px 18px 16px}
  .ac3-final-card .ac3-link-card{width:100%;margin-left:0;margin-right:0}
  .ac3-link-list,.ac3-cta-links{flex-wrap:nowrap;gap:5px}
  .ac3-link-chip{flex:0 1 auto;min-width:clamp(42px,13vw,54px);min-height:36px;padding:0 clamp(7px,2.4vw,10px);font-size:clamp(10.5px,3vw,12px);white-space:nowrap}
  .ac3-cta-main{width:100%;min-width:0}
  .ac3-floating-cta{grid-template-columns:1fr 1.6fr}
}
CSS;
    }
}

if (!function_exists('ac3_lite_css_tag_once')) {
    function ac3_lite_css_tag_once() {
        static $printed = false;
        if ($printed) return '';
        $printed = true;

        return '<style id="new-ac3-css">' . "\n" . ac3_lite_inline_css() . "\n" . '</style>' . "\n"
            . '<script id="new-ac3-js">' . "\n" . ac3_lite_inline_js() . "\n" . '</script>' . "\n";
    }
}

if (!function_exists('ac3_lite_inline_js')) {
    function ac3_lite_inline_js() {
        return <<<'JS'
document.addEventListener('click', function(event) {
  var tab = event.target.closest('[data-ac3-tab]');
  if (!tab) return;
  var root = tab.closest('[data-ac3-tabs]');
  if (!root) return;
  var key = tab.getAttribute('data-ac3-tab');
  root.querySelectorAll('[data-ac3-tab]').forEach(function(item) {
    var active = item === tab;
    item.classList.toggle('is-active', active);
    item.setAttribute('aria-selected', active ? 'true' : 'false');
  });
  var activePanel = null;
  root.querySelectorAll('[data-ac3-panel]').forEach(function(panel) {
    var active = panel.getAttribute('data-ac3-panel') === key;
    panel.hidden = !active;
    panel.classList.remove('is-switching');
    if (active) activePanel = panel;
  });
  if (activePanel) {
    activePanel.offsetWidth;
    activePanel.classList.add('is-switching');
    window.setTimeout(function() {
      activePanel.classList.remove('is-switching');
    }, 420);
  }
});
function ac3ToggleGuideItem(item) {
  var list = item.closest('.ac3-guide-timeline');
  if (!list) return;
  var willOpen = !item.classList.contains('is-active');
  list.querySelectorAll('.ac3-guide-item.is-active').forEach(function(other) {
    other.classList.remove('is-active');
  });
  if (willOpen) item.classList.add('is-active');
}
document.addEventListener('click', function(event) {
  var item = event.target.closest('.ac3-guide-item');
  if (!item) return;
  ac3ToggleGuideItem(item);
});
document.addEventListener('keydown', function(event) {
  if (event.key !== 'Enter' && event.key !== ' ') return;
  var item = event.target.closest('.ac3-guide-item');
  if (!item) return;
  event.preventDefault();
  ac3ToggleGuideItem(item);
});
document.addEventListener('toggle', function(event) {
  var item = event.target.closest('details.ac3-faq-item');
  if (!item || !item.open) return;
  var list = item.closest('.ac3-faq-list');
  if (!list) return;
  list.querySelectorAll('details.ac3-faq-item[open]').forEach(function(other) {
    if (other !== item) other.open = false;
  });
}, true);
document.addEventListener('toggle', function(event) {
  var item = event.target.closest('details.ac3-price-mobile-note');
  if (!item || !item.open) return;
  var table = item.closest('.ac3-price-table');
  if (!table) return;
  table.querySelectorAll('details.ac3-price-mobile-note[open]').forEach(function(other) {
    if (other !== item) other.open = false;
  });
}, true);
function ac3InitCarousels(scope) {
  (scope || document).querySelectorAll('[data-ac3-carousel]').forEach(function(carousel) {
    if (carousel.dataset.ac3CarouselReady === '1') return;
    var track = carousel.querySelector('.ac3-carousel-track');
    var slides = Array.prototype.slice.call(carousel.querySelectorAll('.ac3-carousel-slide'));
    if (!track || slides.length < 2) return;
    carousel.dataset.ac3CarouselReady = '1';
    var index = 0;
    var timer = null;
    var animating = false;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var setSlideControls = function(slide, active) {
      if (active) {
        slide.removeAttribute('aria-hidden');
      } else {
        slide.setAttribute('aria-hidden', 'true');
      }
      slide.querySelectorAll('[data-ac3-carousel-prev],[data-ac3-carousel-next]').forEach(function(button) {
        button.tabIndex = active ? 0 : -1;
      });
    };
    var clearSlideState = function() {
      slides.forEach(function(slide) {
        slide.classList.remove('ac3-cube-front', 'ac3-cube-side-next', 'ac3-cube-side-prev');
        setSlideControls(slide, false);
      });
    };
    var setDepth = function() {
      var depth = Math.max(1, Math.round(track.clientWidth / 2));
      track.style.setProperty('--ac3-cube-depth', depth + 'px');
      track.style.setProperty('--ac3-cube-depth-negative', '-' + depth + 'px');
    };
    var setFront = function(nextIndex, instant) {
      if (instant) track.classList.add('ac3-cube-resetting');
      track.classList.remove('ac3-cube-animate-next', 'ac3-cube-animate-prev');
      clearSlideState();
      index = (nextIndex + slides.length) % slides.length;
      slides[index].classList.add('ac3-cube-front');
      setSlideControls(slides[index], true);
      if (instant) {
        void track.offsetWidth;
        track.classList.remove('ac3-cube-resetting');
      }
    };
    setDepth();
    setFront(0);
    var goTo = function(nextIndex) {
      if (animating) return;
      var targetIndex = (nextIndex + slides.length) % slides.length;
      if (targetIndex === index) return;
      var direction = targetIndex === (index - 1 + slides.length) % slides.length ? -1 : 1;
      var currentSlide = slides[index];
      var targetSlide = slides[targetIndex];
      setDepth();
      clearSlideState();
      currentSlide.classList.add('ac3-cube-front');
      targetSlide.classList.add(direction > 0 ? 'ac3-cube-side-next' : 'ac3-cube-side-prev');
      setSlideControls(currentSlide, true);
      if (reduceMotion) {
        setFront(targetIndex, true);
        return;
      }
      animating = true;
      track.classList.remove('ac3-cube-animate-next', 'ac3-cube-animate-prev');
      void track.offsetWidth;
      track.classList.add(direction > 0 ? 'ac3-cube-animate-next' : 'ac3-cube-animate-prev');
      var finished = false;
      var finishTimer = null;
      var finish = function() {
        if (finished) return;
        finished = true;
        if (finishTimer) window.clearTimeout(finishTimer);
        animating = false;
        setFront(targetIndex, true);
      };
      var onTransitionEnd = function(event) {
        if (event.target !== track) return;
        track.removeEventListener('transitionend', onTransitionEnd);
        finish();
      };
      track.addEventListener('transitionend', onTransitionEnd);
      finishTimer = window.setTimeout(function() {
        track.removeEventListener('transitionend', onTransitionEnd);
        finish();
      }, 2050);
    };
    var stop = function() {
      if (timer) window.clearInterval(timer);
      timer = null;
    };
    var start = function() {
      stop();
      timer = window.setInterval(function() {
        goTo(index + 1);
      }, 9500);
    };
    carousel.addEventListener('click', function(event) {
      var prev = event.target.closest('[data-ac3-carousel-prev]');
      var next = event.target.closest('[data-ac3-carousel-next]');
      if (!prev && !next) return;
      event.preventDefault();
      if (prev && carousel.contains(prev)) goTo(index - 1);
      if (next && carousel.contains(next)) goTo(index + 1);
      start();
    });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', start);
    window.addEventListener('resize', function() {
      setDepth();
      setFront(index, true);
    });
    start();
  });
}
function ac3InitFloatingCta(scope) {
  var root = scope || document;
  var cta = root.querySelector('.ac3-floating-cta');
  var finalSection = root.querySelector('#ac3-cta');
  if (!cta || !finalSection || cta.dataset.ac3HideReady === '1') return;
  cta.dataset.ac3HideReady = '1';
  var setHidden = function(hidden) {
    cta.classList.toggle('is-hidden', !!hidden);
  };
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        setHidden(entry.isIntersecting);
      });
    }, { threshold: 0.01, rootMargin: '0px 0px -20% 0px' });
    observer.observe(finalSection);
    return;
  }
  var check = function() {
    var rect = finalSection.getBoundingClientRect();
    setHidden(rect.top < window.innerHeight * .82);
  };
  window.addEventListener('scroll', check, { passive: true });
  window.addEventListener('resize', check);
  check();
}
document.addEventListener('DOMContentLoaded', function() {
  ac3InitCarousels(document);
  ac3InitFloatingCta(document);
});
window.addEventListener('load', function() {
  ac3InitCarousels(document);
  ac3InitFloatingCta(document);
});
JS;
    }
}

if (!function_exists('ac3_lite_current_post_id')) {
    function ac3_lite_current_post_id() {
        $pid = 0;
        if (function_exists('get_queried_object_id')) $pid = (int)get_queried_object_id();
        if (!$pid) {
            global $post;
            if ($post && !empty($post->ID)) $pid = (int)$post->ID;
        }
        if (!$pid && function_exists('get_the_ID')) $pid = (int)get_the_ID();
        if (!$pid && isset($_GET['post'])) $pid = (int)$_GET['post'];
        if (!$pid && isset($_GET['elementor-preview'])) $pid = (int)$_GET['elementor-preview'];
        return $pid;
    }
}

if (!function_exists('ac3_lite_get_field')) {
    function ac3_lite_get_field($key, $post_id = 0) {
        $post_id = $post_id ? (int)$post_id : ac3_lite_current_post_id();
        if (!$post_id) return '';

        if (function_exists('get_field')) {
            $value = get_field($key, $post_id);
            if ($value !== null && $value !== false && $value !== '') return $value;
        }

        return get_post_meta($post_id, $key, true);
    }
}

if (!function_exists('ac3_lite_first_card')) {
    function ac3_lite_first_card($post_id) {
        $raw = ac3_lite_get_field('ac3_card', $post_id);
        if (is_array($raw)) {
            $raw = implode("\n", array_map(function($value) {
                return is_scalar($value) ? trim((string)$value) : '';
            }, $raw));
        }

        $raw = str_replace(['<br />', '<br>', '<br/>'], "\n", trim((string)$raw));
        $raw = strip_tags($raw);
        foreach ((array)preg_split('/\r?\n/u', $raw) as $line) {
            $line = trim((string)$line);
            if ($line === '') continue;

            $raw_parts = array_map('trim', explode('|', $line));
            $mode = preg_replace('/\s+/u', '', (string)($raw_parts[0] ?? ''));
            if (in_array($mode, ['가게', '출장'], true)) {
                if (count($raw_parts) === 7) array_splice($raw_parts, 6, 0, '');
                if (count($raw_parts) > 8) {
                    $raw_parts = array_merge(array_slice($raw_parts, 0, 7), [implode('|', array_slice($raw_parts, 7))]);
                }
                $parts = array_pad(array_slice($raw_parts, 0, 8), 8, '');
            } else {
                $parts = array_merge([''], array_map('trim', explode('|', $line, 7)));
                $parts = array_pad(array_slice($parts, 0, 8), 8, '');
            }

            return [
                'mode'    => trim((string)($parts[0] ?? '')),
                'price'   => trim((string)($parts[1] ?? '')),
                'tc'      => trim((string)($parts[2] ?? '')),
                'name'    => trim((string)($parts[3] ?? '')),
                'phone'   => preg_replace('/[^0-9+]/', '', (string)($parts[4] ?? '')),
                'addr'    => trim((string)($parts[5] ?? '')),
                'hours'   => trim((string)($parts[6] ?? '')),
                'feature' => trim((string)($parts[7] ?? '')),
            ];
        }

        return [];
    }
}

if (!function_exists('ac3_lite_format_phone')) {
    function ac3_lite_format_phone($phone) {
        $phone = preg_replace('/[^0-9]/', '', (string)$phone);
        if (preg_match('/^(010)(\d{4})(\d{4})$/', $phone, $match)) return $match[1] . '-' . $match[2] . '-' . $match[3];
        if (preg_match('/^(0\d{1,2})(\d{3,4})(\d{4})$/', $phone, $match)) return $match[1] . '-' . $match[2] . '-' . $match[3];
        return $phone;
    }
}

if (!function_exists('ac3_lite_pick_area')) {
    function ac3_lite_pick_area($post_id) {
        $title = trim(wp_strip_all_tags((string)get_the_title((int)$post_id)));
        $title = preg_replace('/\s*[–—-]\s*Elementor\s*$/u', '', $title);
        if (preg_match('/^\s*(.+?)\s*호빠/u', $title, $match)) {
            $title = trim((string)$match[1]);
        }
        $title = preg_replace('/\s*호빠\s*$/u', '', $title);
        $title = preg_replace('/\s+/u', ' ', trim($title));
        return $title;
    }
}

if (!function_exists('ac3_lite_normalize_area_label')) {
    function ac3_lite_normalize_area_label($area) {
        $area = preg_replace('/\s+/u', '', trim((string)$area));
        $aliases = [
            '서울특별시' => '서울',
            '경기도' => '경기',
            '인천광역시' => '인천',
            '강원도' => '강원',
            '강원특별자치도' => '강원',
            '충청북도' => '충북',
            '충청남도' => '충남',
            '대전광역시' => '대전',
            '세종특별자치시' => '세종',
            '부산광역시' => '부산',
            '대구광역시' => '대구',
            '울산광역시' => '울산',
            '광주광역시' => '광주',
            '전라북도' => '전북',
            '전북특별자치도' => '전북',
            '전라남도' => '전남',
            '제주특별자치도' => '제주',
        ];
        return $aliases[$area] ?? $area;
    }
}

if (!function_exists('ac3_lite_parent_area')) {
    function ac3_lite_parent_area($post_id) {
        $parent_id = (int)wp_get_post_parent_id($post_id);
        if ($parent_id <= 0) return '';
        $title = wp_strip_all_tags((string)get_the_title($parent_id));
        $title = preg_replace('/\s*[–—-]\s*Elementor\s*$/u', '', $title);
        $title = preg_replace('/\s*호빠.*$/u', '', $title);
        return ac3_lite_normalize_area_label($title);
    }
}

if (!function_exists('ac3_lite_openchat_url')) {
    function ac3_lite_openchat_url($post_id) {
        $area = ac3_lite_parent_area($post_id);
        $map = [
            '수도권' => ['areas' => ['서울', '경기', '인천'], 'url' => 'https://open.kakao.com/o/gyT3e2li'],
            '강원권' => ['areas' => ['강원'], 'url' => 'https://open.kakao.com/o/gC9Yf2li'],
            '충청권' => ['areas' => ['충북', '충남', '대전', '세종'], 'url' => 'https://open.kakao.com/o/gTctg2li'],
            '경상권' => ['areas' => ['경북', '경남', '대구', '부산', '울산'], 'url' => 'https://open.kakao.com/o/g76Qg2li'],
            '전라권' => ['areas' => ['전북', '전남', '광주'], 'url' => 'https://open.kakao.com/o/gNWah2li'],
            '제주권' => ['areas' => ['제주'], 'url' => 'https://open.kakao.com/o/g75ph2li'],
        ];
        foreach ($map as $config) {
            if (in_array($area, (array)$config['areas'], true)) return (string)$config['url'];
        }
        return '';
    }
}

if (!function_exists('ac3_lite_cta_data')) {
    function ac3_lite_cta_data($post_id) {
        $card = ac3_lite_first_card($post_id);
        $phone = preg_replace('/[^0-9+]/', '', (string)($card['phone'] ?? ''));
        if ($phone !== '') {
            return [
                'href' => 'tel:' . $phone,
                'label' => ac3_lite_format_phone($phone),
                'kind' => 'phone',
            ];
        }

        $kakao = ac3_lite_openchat_url($post_id);
        if ($kakao !== '') {
            return [
                'href' => $kakao,
                'label' => '카톡 문의하기',
                'kind' => 'kakao',
            ];
        }

        return ['href' => '', 'label' => '문의 준비 중', 'kind' => 'none'];
    }
}

if (!function_exists('ac3_lite_clean_link_label')) {
    function ac3_lite_clean_link_label($text) {
        $text = wp_strip_all_tags((string)$text);
        $text = preg_replace('/\s*[–—-]\s*Elementor\s*$/u', '', $text);
        $text = preg_replace('/호빠\s*$/u', '', $text);
        return preg_replace('/\s+/u', ' ', trim($text));
    }
}

if (!function_exists('ac3_lite_internal_links')) {
    function ac3_lite_internal_links($post_id, $limit = 4) {
        $post_id = (int)$post_id;
        $limit = max(1, (int)$limit);
        $items = [];
        $seen = [$post_id => true];
        $parent_id = (int)wp_get_post_parent_id($post_id);

        if ($parent_id > 0) {
            $seen[$parent_id] = true;
            $siblings = get_posts([
                'post_type' => 'page',
                'post_parent' => $parent_id,
                'post_status' => 'publish',
                'posts_per_page' => 32,
                'orderby' => 'menu_order title',
                'order' => 'ASC',
                'no_found_rows' => true,
            ]);
            $count = count($siblings);
            if ($count > 1) {
                $offset = $post_id % $count;
                $siblings = array_merge(array_slice($siblings, $offset), array_slice($siblings, 0, $offset));
            }
            foreach ($siblings as $sibling) {
                $sid = (int)($sibling->ID ?? 0);
                if ($sid <= 0 || isset($seen[$sid])) continue;
                $label = ac3_lite_clean_link_label(get_the_title($sid));
                if ($label === '') continue;
                $items[] = ['id' => $sid, 'url' => get_permalink($sid), 'label' => $label];
                $seen[$sid] = true;
                if (count($items) >= $limit) return $items;
            }
        }

        $fallbacks = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => 48,
            'orderby' => 'menu_order title',
            'order' => 'ASC',
            'post__not_in' => array_keys($seen),
            'meta_query' => [
                ['key' => 'ac3_card', 'value' => '', 'compare' => '!='],
            ],
            'no_found_rows' => true,
        ]);
        foreach ($fallbacks as $page) {
            $pid = (int)($page->ID ?? 0);
            if ($pid <= 0 || isset($seen[$pid])) continue;
            $label = ac3_lite_clean_link_label(get_the_title($pid));
            if ($label === '') continue;
            $items[] = ['id' => $pid, 'url' => get_permalink($pid), 'label' => $label];
            $seen[$pid] = true;
            if (count($items) >= $limit) break;
        }

        return $items;
    }
}

if (!function_exists('ac3_lite_render_icon_label')) {
    function ac3_lite_render_icon_label($text) {
        $text = preg_replace('/\s+/u', ' ', trim((string)$text));
        if ($text === '') return '';

        if (preg_match('/^(\S+)\s+(.+)$/u', $text, $match)
            && preg_match('/[\x{2300}-\x{27BF}\x{1F000}-\x{1FAFF}]/u', (string)$match[1])) {
            return '<span class="ac3-icon-label"><span class="ac3-ui-icon" dir="ltr" aria-hidden="true">'
                . esc_html($match[1])
                . '</span><span class="ac3-icon-text">'
                . esc_html($match[2])
                . '</span></span>';
        }

        return esc_html($text);
    }
}

if (!function_exists('ac3_lite_page_has_shortcode')) {
    function ac3_lite_page_has_shortcode($post_id = 0) {
        $post_id = $post_id ? (int)$post_id : ac3_lite_current_post_id();
        if (!$post_id) return false;
        $post = get_post($post_id);
        if (!$post) return false;
        $content = (string)($post->post_content ?? '');
        $shortcodes = ['ac3_css', 'ac3_cta', 'ac3_link'];
        if ($content !== '') {
            foreach ($shortcodes as $shortcode) {
                if (has_shortcode($content, $shortcode)) return true;
            }
        }
        $elementor = (string)get_post_meta($post_id, '_elementor_data', true);
        return $elementor !== '' && preg_match('/\[(?:ac3_css|ac3_cta|ac3_link)(?:\s|\]|\/)/', $elementor);
    }
}

if (!function_exists('ac3_lite_print_styles')) {
    function ac3_lite_print_styles() {
        if (!is_singular() || !ac3_lite_page_has_shortcode((int)get_queried_object_id())) return;
        echo ac3_lite_css_tag_once();
    }
}
add_action('wp_head', 'ac3_lite_print_styles', 20);

if (!function_exists('ac3_lite_body_class')) {
    function ac3_lite_body_class($classes) {
        if (ac3_lite_page_has_shortcode()) $classes[] = 'ac3-page';
        return $classes;
    }
}
add_filter('body_class', 'ac3_lite_body_class', 20);

if (!function_exists('ac3_lite_css_shortcode')) {
    function ac3_lite_css_shortcode($atts = []) {
        return ac3_lite_css_tag_once();
    }
}

if (!function_exists('ac3_lite_cta_shortcode')) {
    function ac3_lite_cta_shortcode($atts = []) {
        static $floating_printed = false;
        $atts = shortcode_atts(['inline' => '0'], is_array($atts) ? $atts : [], 'ac3_cta');
        $show_inline = in_array(strtolower((string)($atts['inline'] ?? '0')), ['1', 'true', 'yes', 'on'], true);
        $post_id = ac3_lite_current_post_id();
        if (!$post_id) return '';

        $cta = ac3_lite_cta_data($post_id);
        $cta_href = trim((string)($cta['href'] ?? ''));
        if ($cta_href === '') return '';

        $kind = (string)($cta['kind'] ?? '');
        $cta_attrs = $kind === 'kakao' ? ' target="_blank" rel="noopener nofollow"' : '';
        $phone = $kind === 'phone' ? preg_replace('/[^0-9+]/', '', str_replace('tel:', '', $cta_href)) : '';
        $sms_href = $phone !== '' ? ('sms:' . $phone) : $cta_href;
        ob_start();
        echo ac3_lite_css_tag_once();
        ?>
        <?php if ($show_inline): ?>
        <div class="ac3-inline-cta">
          <a class="ac3-cta-main" href="<?php echo esc_url($cta_href); ?>"<?php echo $cta_attrs; ?>>실시간 예약하기</a>
        </div>
        <?php return trim(ob_get_clean()); endif; ?>
        <?php if (!$floating_printed): $floating_printed = true; ?>
        <div class="ac3-floating-cta" aria-label="고정 문의 버튼">
          <?php if ($phone !== ''): ?>
          <a class="ac3-floating-link ac3-floating-link-sub" href="<?php echo esc_url($sms_href); ?>"><?php echo ac3_lite_render_icon_label('💬 문자하기'); ?></a>
          <a class="ac3-floating-link ac3-floating-link-main" href="<?php echo esc_url($cta_href); ?>"><?php echo ac3_lite_render_icon_label('📞 전화연결'); ?></a>
          <?php else: ?>
          <a class="ac3-floating-link ac3-floating-link-main" href="<?php echo esc_url($cta_href); ?>"<?php echo $cta_attrs; ?>><?php echo ac3_lite_render_icon_label('💬 상담연결'); ?></a>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_link_shortcode')) {
    function ac3_lite_link_shortcode($atts = []) {
        $atts = shortcode_atts(['limit' => 4], is_array($atts) ? $atts : [], 'ac3_link');
        $post_id = ac3_lite_current_post_id();
        if (!$post_id) return '';

        $links = ac3_lite_internal_links($post_id, max(1, (int)$atts['limit']));
        $parent_link = null;
        $parent_id = (int)wp_get_post_parent_id($post_id);
        if ($parent_id > 0) {
            $parent_label = ac3_lite_clean_link_label(get_the_title($parent_id));
            if ($parent_label !== '') {
                $parent_link = [
                    'url' => get_permalink($parent_id),
                    'label' => $parent_label . ' 전체',
                ];
            }
        }
        if (empty($links) && !is_array($parent_link)) return '';

        ob_start();
        echo ac3_lite_css_tag_once();
        ?>
        <div class="ac3-cta-related" aria-label="관련 내부링크">
          <div class="ac3-cta-related-title"><?php echo ac3_lite_render_icon_label('📍 다른 지역도 찾으시나요?'); ?></div>
          <div class="ac3-cta-links">
            <?php if (is_array($parent_link) && !empty($parent_link['url']) && !empty($parent_link['label'])): ?>
            <a class="ac3-link-chip ac3-link-chip-parent" href="<?php echo esc_url($parent_link['url']); ?>"><?php echo esc_html($parent_link['label']); ?></a>
            <?php endif; ?>
            <?php foreach ($links as $link): ?>
            <a class="ac3-link-chip" href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php
        return trim(ob_get_clean());
    }
}

add_shortcode('ac3_css', 'ac3_lite_css_shortcode');
add_shortcode('ac3_cta', 'ac3_lite_cta_shortcode');
add_shortcode('ac3_link', 'ac3_lite_link_shortcode');
