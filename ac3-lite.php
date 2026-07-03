<?php
if (!defined('ABSPATH')) exit;



if (!function_exists('ac3_lite_inline_css')) {
    function ac3_lite_inline_css() {
        return <<<'CSS'
/* ac3 */
body.ac3-page,
body:has(.ac3-root){--ac3-page-bg:#04050a;margin:0;padding:0;overflow-x:hidden;background:var(--ac3-page-bg)}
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
body:has(.ac3-root) .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root){width:100vw;max-width:100vw;margin:0 calc(50% - 50vw);padding:0;overflow:visible;background:var(--ac3-page-bg)}
body.ac3-page .entry-content>.wp-block-shortcode:has(>.ac3-root)>*,
body:has(.ac3-root) .entry-content>.wp-block-shortcode:has(>.ac3-root)>*,
body.ac3-page .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root)>*,
body:has(.ac3-root) .wp-block-post-content>.wp-block-shortcode:has(>.ac3-root)>*{max-width:none}
body.ac3-page .entry-content>.ac3-root,
body:has(.ac3-root) .entry-content>.ac3-root,
body.ac3-page .post .entry-content>.ac3-root,
body:has(.ac3-root) .post .entry-content>.ac3-root,
body.ac3-page .wp-block-post-content>.ac3-root,
body:has(.ac3-root) .wp-block-post-content>.ac3-root{width:100vw;max-width:100vw;margin:0 calc(50% - 50vw);background:var(--ac3-page-bg)}

.ac3-root{
  --ac3-content-width:1080px;
  --ac3-body-width:780px;
  --ac3-system-width:780px;
  --ac3-card-bg:linear-gradient(145deg,rgba(20,22,43,.78),rgba(13,14,28,.93));
  --ac3-card-border:rgba(255,255,255,.065);
  --ac3-text:#fff;
  --ac3-muted:rgba(184,195,223,.84);
  --ac3-pink:#e84bb5;
  --ac3-blue:#5cc8f6;
  --ac3-purple:#7d63f0;
  --ac3-glow-pink:0 0 16px rgba(232,75,181,.20);
  --ac3-glow-blue:0 0 16px rgba(92,200,246,.20);
  position:relative;
  isolation:isolate;
  color:var(--ac3-text);
  background:var(--ac3-page-bg);
  font-family:"Apple SD Gothic Neo","Noto Sans KR","Malgun Gothic","맑은 고딕",system-ui,sans-serif;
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
.ac3-wrap>p:empty,.ac3-container>p:empty{display:none;margin:0;padding:0}
.ac3-container{width:min(var(--ac3-content-width),calc(100% - 40px));margin:0 auto}
.ac3-topbar{position:fixed;top:0;left:0;right:0;z-index:99980;background:rgba(4,5,10,.94);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.055);overflow:hidden}
.ac3-topbar::before{content:"";position:absolute;left:-30%;bottom:0;width:42%;height:2px;border-radius:999px;background:linear-gradient(90deg,rgba(232,75,181,0),rgba(232,75,181,.58),rgba(92,200,246,.54),rgba(92,200,246,0));box-shadow:0 0 12px rgba(232,75,181,.16),0 0 12px rgba(92,200,246,.13);opacity:.46;animation:ac3TopbarSweep 4.8s ease-in-out infinite;pointer-events:none}
.admin-bar .ac3-topbar{top:32px}
.ac3-topbar-inner{display:flex;align-items:center;justify-content:space-between;height:68px;gap:18px;padding:0}
.ac3-brand{display:flex;align-items:center;gap:12px;min-width:0;height:100%}
.ac3-brand-badge{display:grid;place-items:center;width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,rgba(232,75,181,.14),rgba(92,200,246,.13));border:1px solid rgba(255,255,255,.09);color:#fff;font-size:18px;font-weight:900;line-height:1}
.ac3-icon-label{display:inline-flex;align-items:center;justify-content:center;gap:.36em;direction:ltr;unicode-bidi:isolate}
.ac3-ui-icon{display:inline-block;flex:0 0 auto;line-height:1;direction:ltr;unicode-bidi:isolate}
.ac3-icon-text{display:inline-block;min-width:0}
.ac3-brand-text{display:flex;align-items:center;min-width:0;height:36px}
.ac3-brand-title{display:flex;align-items:center;min-height:36px;padding-top:2px;font-weight:800;font-size:15px;line-height:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ac3-nav{display:flex;align-items:center;gap:20px;height:100%;margin-left:auto;overflow-x:auto;padding-bottom:0;scrollbar-width:none}
.ac3-nav::-webkit-scrollbar{display:none}
.ac3-nav-link{color:#a8adb7;font-size:14px;font-weight:600;white-space:nowrap;transition:color .18s ease}
.ac3-nav-link:hover{color:#eceff5}
.ac3-hero{position:relative;display:block;width:100vw;min-height:560px;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);padding:112px 0 152px;overflow:hidden;background:transparent}
.ac3-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(5,6,18,.82),rgba(5,6,18,.54) 48%,rgba(5,6,18,.30)),var(--ac3-hero-bg);background-size:cover;background-position:center 18%;background-repeat:no-repeat;filter:brightness(.72) saturate(.82);-webkit-mask-image:linear-gradient(to bottom,#000 0%,#000 40%,rgba(0,0,0,.68) 58%,rgba(0,0,0,.26) 74%,transparent 90%,transparent 100%);mask-image:linear-gradient(to bottom,#000 0%,#000 40%,rgba(0,0,0,.68) 58%,rgba(0,0,0,.26) 74%,transparent 90%,transparent 100%)}
.ac3-hero::after{content:"";position:absolute;inset:0;background:linear-gradient(to bottom,rgba(4,5,10,.14) 0%,rgba(4,5,10,.18) 45%,rgba(4,5,10,.58) 72%,rgba(4,5,10,.22) 88%,transparent 100%),linear-gradient(90deg,rgba(4,5,10,.40),transparent 46%,rgba(4,5,10,.24));pointer-events:none}
.ac3-hero-media{position:relative;z-index:1;display:flex;width:min(var(--ac3-content-width),calc(100% - 40px));min-height:360px;margin:0 auto;flex-direction:column;justify-content:space-between;padding:0;border:0;border-radius:0;background:none;overflow:visible;box-shadow:none}
.ac3-hero-content{position:relative;z-index:1;display:flex;max-width:720px;flex-direction:column;gap:18px}
.ac3-hero-badges{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.ac3-eyebrow{display:inline-flex;width:max-content;max-width:100%;padding:6px 12px;border-radius:20px;background:rgba(232,75,181,.045);border:1px solid rgba(232,75,181,.12);color:rgba(244,162,220,.78);font-size:12px;font-weight:650;line-height:1.3}
.ac3-hero-title{margin:0;color:#fff;font-size:clamp(32px,8vw,48px);font-weight:900;line-height:1.2;letter-spacing:0;word-break:keep-all}
.ac3-title-line{display:block}
.ac3-accent{background:linear-gradient(90deg,#f4a2dc,#9fdaf7);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent}
.ac3-hero-desc{max-width:760px;margin:0;color:#dbe7ff;font-size:16px;font-weight:400;line-height:1.7;text-shadow:0 2px 12px rgba(0,0,0,.74);word-break:keep-all}
.ac3-hero-points{position:relative;z-index:1;display:grid;width:min(var(--ac3-content-width),calc(100vw - 40px));grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:34px auto 0}
.ac3-point-card{position:relative;overflow:hidden;padding:16px;border-radius:16px;background:rgba(255,255,255,.028);border:1px solid rgba(255,255,255,.045);animation:ac3GlassFloat 6.8s ease-in-out infinite}
.ac3-point-card:nth-child(2){background:linear-gradient(145deg,rgba(255,255,255,.048),rgba(255,255,255,.024));border-color:rgba(255,255,255,.075);box-shadow:0 10px 28px rgba(0,0,0,.32),inset 0 1px 0 rgba(255,255,255,.055);animation:none}
.ac3-point-card:nth-child(3){animation-delay:2.6s}
.ac3-point-card::after{content:"";position:absolute;inset:-35%;background:linear-gradient(115deg,transparent 30%,rgba(255,255,255,.1) 48%,rgba(255,255,255,.03) 56%,transparent 72%);transform:translateX(-55%) rotate(10deg);opacity:0;pointer-events:none;animation:ac3GlassShine 6.8s ease-in-out infinite}
.ac3-point-card:nth-child(2)::after{content:none}
.ac3-point-title{display:block;margin-bottom:6px;color:#fff;font-size:15px;line-height:1.35}
.ac3-point-title .ac3-icon-label{justify-content:flex-start}
.ac3-point-text{display:block;color:var(--ac3-muted);font-size:13px;line-height:1.45;word-break:keep-all}
.ac3-section{position:relative;padding:40px 0}
.ac3-section-business{padding-top:60px}
.ac3-generated-section-lineup,.ac3-generated-section-no_bad_price,.ac3-generated-section-care_pickup,.ac3-generated-section-dispatch_speed{padding:34px 0}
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
.ac3-section-desc{margin:0;color:var(--ac3-muted);font-size:13px;line-height:1.65;word-break:keep-all}
.ac3-card{width:100%;padding:24px;border:1px solid var(--ac3-card-border);border-radius:18px;background:var(--ac3-card-bg);box-shadow:0 10px 26px rgba(0,0,0,.34);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px)}
.ac3-card-note{margin-top:16px}
.ac3-card p{margin:0;color:rgba(199,210,238,.84);font-size:12px;line-height:1.8;word-break:keep-all}
.ac3-card p+p{margin-top:10px}
.ac3-card strong,.ac3-card b{color:#fff;font-weight:850}
.ac3-card-title,.ac3-mini-title{margin:0 0 14px;color:#fff;font-size:18px;font-weight:800;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-card-title:not(:first-child){margin-top:18px}
.ac3-common-flow,.ac3-common-card{position:relative;display:block;width:100%;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none;overflow:visible}
.ac3-common-flow::before,.ac3-common-flow::after,.ac3-common-card::before,.ac3-common-card::after{content:none}
.ac3-common-head{position:relative;z-index:1;margin:0 0 24px;padding:0;transform:none;border:0}
.ac3-common-head::before,.ac3-common-head::after{content:none}
.ac3-common-section-title{max-width:840px;margin:0;color:#fff;font-size:19px;font-weight:850;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-common-desc,.ac3-card .ac3-common-desc{max-width:800px;margin:10px 0 0;color:rgba(199,210,238,.84);font-size:13px;line-height:1.75;word-break:keep-all}
.ac3-common-grid{display:flex;flex-direction:column;gap:18px}
.ac3-common-block{position:relative;z-index:1;display:block;min-width:0;padding:0}
.ac3-common-block::before,.ac3-common-block::after{content:none}
.ac3-common-content{display:block;width:100%;max-width:860px;height:auto;margin:0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
.ac3-common-content::before{content:none}
.ac3-common-panel-title{margin:0 0 10px;color:#fff;font-size:18px;font-weight:850;line-height:1.35;letter-spacing:0;word-break:keep-all}
.ac3-common-block p{margin:0;color:rgba(199,210,238,.84);font-size:13px;line-height:1.75;word-break:keep-all}
.ac3-common-flow-simple,.ac3-common-card.ac3-common-count-0,.ac3-common-card.ac3-common-count-1{max-width:860px;margin:0 auto}
.ac3-common-flow-simple .ac3-common-head,.ac3-common-card.ac3-common-count-0 .ac3-common-head,.ac3-common-card.ac3-common-count-1 .ac3-common-head{margin-bottom:18px}
.ac3-common-flow-simple .ac3-common-grid,.ac3-common-card.ac3-common-count-1 .ac3-common-grid{gap:12px}
.ac3-common-accent{display:inline;background:linear-gradient(90deg,#f4a2dc 0%,#9fdaf7 78%);-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent}
.ac3-common-plain{background:none;color:#fff;-webkit-text-fill-color:#fff}
.ac3-common-flow-simple .ac3-common-section-title,.ac3-common-flow-simple .ac3-common-panel-title,.ac3-common-card.ac3-common-count-0 .ac3-common-section-title,.ac3-common-card.ac3-common-count-1 .ac3-common-section-title,.ac3-common-card.ac3-common-count-1 .ac3-common-panel-title{color:#fff;-webkit-text-fill-color:currentColor}
.ac3-common-flow-simple .ac3-common-desc,.ac3-common-flow-simple .ac3-common-block p,.ac3-common-card.ac3-common-count-0 .ac3-common-desc,.ac3-common-card.ac3-common-count-1 .ac3-common-desc,.ac3-common-card.ac3-common-count-1 .ac3-common-block p{background:none;color:rgba(199,210,238,.84);-webkit-text-fill-color:currentColor}
.ac3-common-card.ac3-common-count-1{display:block;max-width:1080px;padding:84px 46px 48px;border:1px solid rgba(255,255,255,.075);border-radius:26px;background:linear-gradient(145deg,rgba(22,24,43,.68),rgba(11,12,24,.86));box-shadow:0 18px 42px rgba(0,0,0,.26),inset 0 1px 0 rgba(255,255,255,.035)}
.ac3-common-card.ac3-common-count-1::before{content:attr(data-ac3-badge);position:absolute;left:46px;top:32px;display:inline-flex;align-items:center;min-height:28px;padding:0 14px;border:1px solid rgba(92,200,246,.22);border-radius:999px;background:rgba(92,200,246,.075);color:#9fdaf7;font-size:12px;font-weight:850;line-height:1;letter-spacing:.12em}
.ac3-common-card.ac3-common-count-1::after{content:none}
.ac3-common-card.ac3-common-count-1 .ac3-common-accent{background:none;color:inherit;-webkit-text-fill-color:currentColor}
.ac3-common-card.ac3-common-count-1 .ac3-common-head{max-width:none;margin:0 0 28px;text-align:left}
.ac3-common-card.ac3-common-count-1>.ac3-common-grid{display:block;max-width:none;margin:0;padding-top:28px;border-top:1px solid rgba(255,255,255,.12);gap:0}
.ac3-common-card.ac3-common-count-1 .ac3-common-content{max-width:none}
.ac3-common-card.ac3-common-count-1 .ac3-common-section-title,.ac3-common-card.ac3-common-count-1 .ac3-common-panel-title{font-size:20px}
.ac3-common-card.ac3-common-count-1 .ac3-common-desc,.ac3-common-card.ac3-common-count-1 .ac3-common-block p{max-width:none}
.ac3-common-flow-split,.ac3-common-card.ac3-common-count-2,.ac3-common-card.ac3-common-count-3{max-width:960px;margin:0 auto}
.ac3-common-flow-split .ac3-common-grid{position:relative;display:grid;grid-template-columns:minmax(0,1fr) 56px minmax(0,1fr);gap:42px 0;align-items:start}
.ac3-common-flow-split .ac3-common-grid::before,.ac3-common-card.ac3-common-count-2::before,.ac3-common-card.ac3-common-count-3::before{content:"";position:absolute;top:0;bottom:0;left:50%;width:2px;border-radius:999px;transform:translateX(-50%);background:linear-gradient(180deg,rgba(92,200,246,.15),rgba(92,200,246,.70) 22%,rgba(232,75,181,.62) 72%,rgba(232,75,181,.12));box-shadow:0 0 18px rgba(92,200,246,.12),0 0 18px rgba(232,75,181,.10);pointer-events:none}
.ac3-common-flow-split .ac3-common-block{padding:0}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(1){grid-column:1;grid-row:1;text-align:right}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(2){grid-column:3;grid-row:2;text-align:left}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:1;grid-row:3;text-align:right}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(4){grid-column:3;grid-row:4;text-align:left}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content{margin-left:auto;margin-right:18px;padding:0}
.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin-left:18px;margin-right:auto;padding:0}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(1){grid-column:3;grid-row:1;text-align:left}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(2){grid-column:1;grid-row:2;text-align:right}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:3;grid-row:3;text-align:left}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(4){grid-column:1;grid-row:4;text-align:right}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content{margin-left:18px;margin-right:auto}
.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin-left:auto;margin-right:18px}
.ac3-common-card.ac3-common-count-2,.ac3-common-card.ac3-common-count-3{position:relative;display:grid;grid-template-columns:minmax(0,1fr) 56px minmax(0,1fr);gap:42px 0;align-items:start}
.ac3-common-card.ac3-common-count-2>.ac3-common-head,.ac3-common-card.ac3-common-count-3>.ac3-common-head{grid-column:1;grid-row:1;max-width:430px;margin:0 18px 0 auto;text-align:right}
.ac3-common-card.ac3-common-count-2>.ac3-common-grid,.ac3-common-card.ac3-common-count-3>.ac3-common-grid{grid-column:1 / -1;grid-row:2;display:grid;grid-template-columns:minmax(0,1fr) 56px minmax(0,1fr);gap:42px 0;align-items:start}
.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(1){grid-column:3;grid-row:1;text-align:left}
.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(2){grid-column:1;grid-row:2;text-align:right}
.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:3;grid-row:3;text-align:left}
.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content{margin-left:18px;margin-right:auto;padding:0}
.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content,.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin-left:auto;margin-right:18px;padding:0}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-head,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-head{grid-column:3;text-align:left;margin-left:18px;margin-right:auto}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(1){grid-column:1;text-align:right}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(2){grid-column:3;text-align:left}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:1;text-align:right}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content{margin-left:auto;margin-right:18px}
.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin-left:18px;margin-right:auto}
.ac3-common-flow-split .ac3-common-content,.ac3-common-card.ac3-common-count-2 .ac3-common-content,.ac3-common-card.ac3-common-count-3 .ac3-common-content{max-width:430px}
.ac3-common-flow-split .ac3-common-section-title,.ac3-common-card.ac3-common-count-2 .ac3-common-section-title,.ac3-common-card.ac3-common-count-3 .ac3-common-section-title{max-width:none;margin:0 0 10px;font-size:18px;font-weight:850;line-height:1.35;text-align:inherit}
.ac3-common-flow-split .ac3-common-desc,.ac3-common-card.ac3-common-count-2 .ac3-common-desc,.ac3-common-card.ac3-common-count-3 .ac3-common-desc{max-width:none;margin:0;color:rgba(199,210,238,.84);font-size:13px;line-height:1.75;text-align:inherit}
.ac3-common-flow-split .ac3-common-panel-title,.ac3-common-card.ac3-common-count-2 .ac3-common-panel-title,.ac3-common-card.ac3-common-count-3 .ac3-common-panel-title{margin-bottom:10px;font-size:18px;font-weight:850;line-height:1.35;text-align:inherit}
.ac3-common-flow-split .ac3-common-block p,.ac3-common-card.ac3-common-count-2 .ac3-common-block p,.ac3-common-card.ac3-common-count-3 .ac3-common-block p{color:rgba(199,210,238,.84);font-size:13px;line-height:1.75;text-align:inherit}
.ac3-grid-2{display:grid;grid-template-columns:1fr;gap:22px}
.ac3-business-grid{align-items:stretch}
.ac3-system-price-card{grid-column:1 / -1}
.ac3-section-business .ac3-grid-2 .ac3-card{min-height:0;padding:18px 0 10px;border:0;border-radius:0;background:transparent;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none}
.ac3-list,.ac3-steps{display:flex;flex-direction:column;gap:12px;margin:0;padding:0;list-style:none}
.ac3-list li,.ac3-steps li{position:relative;margin:0;color:rgba(226,232,240,.84);font-size:13px;line-height:1.55;word-break:keep-all}
.ac3-list li{padding-left:16px}
.ac3-list li::before{content:"";position:absolute;left:0;top:.72em;width:5px;height:5px;border-radius:50%;background:rgba(92,200,246,.82);box-shadow:none}
.ac3-steps{counter-reset:ac3-step}
.ac3-steps li{counter-increment:ac3-step;display:flex;align-items:center;gap:12px;min-height:48px;padding:12px 14px;border-radius:999px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06)}
.ac3-steps li::before{content:counter(ac3-step,decimal-leading-zero);position:static;display:inline-flex;flex:0 0 30px;align-items:center;justify-content:center;width:30px;height:30px;border-radius:999px;background:linear-gradient(135deg,rgba(232,75,181,.86),rgba(92,200,246,.86));color:#fff;font-size:12px;font-weight:900}
.ac3-card-featured{margin-bottom:16px}
.ac3-card-featured{position:relative;border-color:rgba(232,75,181,.15);box-shadow:0 12px 30px rgba(0,0,0,.40),0 0 18px rgba(232,75,181,.055),0 0 18px rgba(92,200,246,.05)}
.ac3-card-featured::after{content:"";position:absolute;inset:0;border-radius:inherit;padding:1px;background:linear-gradient(135deg,rgba(232,75,181,.32),rgba(92,200,246,.28));-webkit-mask:linear-gradient(#fff 0 0) content-box,linear-gradient(#fff 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none;opacity:.55}
.ac3-image-carousel{position:relative;width:min(var(--ac3-body-width),100%);margin:46px auto 0;perspective:1000px;perspective-origin:50% 45%;touch-action:pan-y}
.ac3-carousel-track{--ac3-cube-depth:500px;--ac3-cube-depth-negative:-500px;--ac3-carousel-ratio:5/6;position:relative;display:block;min-height:220px;aspect-ratio:var(--ac3-carousel-ratio);transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(0deg);transform-style:preserve-3d;transition:transform .88s cubic-bezier(.45,0,.55,1);will-change:transform}
.ac3-carousel-track.ac3-cube-resetting{transition:none}
.ac3-carousel-track.ac3-cube-animate-next{transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(-90deg)}
.ac3-carousel-track.ac3-cube-animate-prev{transform:translateZ(var(--ac3-cube-depth-negative)) rotateY(90deg)}
.ac3-inline-image.ac3-carousel-slide{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;min-height:0;margin:0;border:0;border-radius:0;background:transparent;overflow:visible;box-shadow:none;opacity:0;pointer-events:none;backface-visibility:hidden;transform-style:preserve-3d;transition:opacity .2s ease,filter .88s ease}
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
.ac3-carousel-arrow-prev{padding-right:6px}
.ac3-carousel-arrow-next{padding-left:2px}
.ac3-carousel-controls .ac3-carousel-arrow{pointer-events:auto}
.ac3-inline-image{position:relative;display:block;min-height:220px;margin:18px 0 0;border:1px solid rgba(255,255,255,.075);border-radius:18px;background:linear-gradient(145deg,rgba(18,20,40,.82),rgba(10,11,22,.94));overflow:hidden;box-shadow:0 18px 44px rgba(0,0,0,.44),inset 0 1px 0 rgba(255,255,255,.06)}
.ac3-inline-image:not(.ac3-carousel-slide){width:min(var(--ac3-body-width),100%);margin-right:auto;margin-left:auto}
.ac3-single-image{margin-top:46px}
.ac3-inline-image img{position:relative;z-index:0;display:block;width:100%;height:100%;min-height:220px;object-fit:cover}
.ac3-inline-image.ac3-carousel-slide img{width:100%;height:100%;min-height:0;border-radius:18px;object-fit:contain;object-position:center center;box-shadow:0 18px 44px rgba(0,0,0,.42)}
.ac3-inline-image::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(135deg,rgba(255,255,255,.11),transparent 22%,transparent 72%,rgba(0,0,0,.22));pointer-events:none}
.ac3-inline-image::after{content:"";position:absolute;inset:0;z-index:2;border-radius:inherit;border:1px solid rgba(255,255,255,.11);background:linear-gradient(90deg,rgba(255,255,255,.075),transparent 18%,transparent 78%,rgba(0,0,0,.22));box-shadow:inset 18px 0 28px rgba(255,255,255,.04),inset -26px 0 36px rgba(0,0,0,.22);pointer-events:none}
.ac3-inline-image.ac3-cube-side-next::after{background:linear-gradient(90deg,rgba(0,0,0,.44),rgba(0,0,0,.16) 40%,rgba(255,255,255,.08));box-shadow:inset 0 0 0 2px rgba(0,0,0,.34),inset -34px 0 42px rgba(0,0,0,.38)}
.ac3-inline-image.ac3-cube-side-prev::after{background:linear-gradient(90deg,rgba(255,255,255,.08),rgba(0,0,0,.14) 56%,rgba(0,0,0,.38));box-shadow:inset 0 0 0 2px rgba(0,0,0,.30),inset 34px 0 42px rgba(0,0,0,.34)}
.ac3-inline-image.ac3-carousel-slide::before,.ac3-inline-image.ac3-carousel-slide::after{content:none}
.ac3-section-first-guide,.ac3-section-checklist{margin:40px 0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
.ac3-section-first-guide .ac3-section-head,.ac3-section-checklist .ac3-section-head{margin-bottom:26px}
.ac3-section-first-guide .ac3-section-title,.ac3-section-checklist .ac3-section-title{padding-left:13px}
.ac3-section-first-guide .ac3-section-title::before,.ac3-section-checklist .ac3-section-title::before{content:"";position:absolute;left:0;top:.2em;width:2px;height:1em;border-radius:999px;background:linear-gradient(180deg,rgba(232,75,181,.68),rgba(92,200,246,.58))}
.ac3-guide-timeline{display:flex;width:min(880px,100%);flex-direction:column;gap:0;margin:22px auto 0;padding:14px 42px 24px;border-top:0;perspective:1200px}
.ac3-guide-item{--guide-accent:#36c8ff;position:relative;z-index:1;display:grid;grid-template-columns:auto minmax(0,1fr);align-items:center;gap:24px;width:min(760px,calc(100% - 84px));min-width:0;min-height:136px;padding:25px 34px 28px;border:1px solid rgba(255,255,255,.09);border-radius:30px;background:radial-gradient(circle at 18% 0,rgba(92,200,246,.12),transparent 34%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));box-shadow:0 24px 44px rgba(0,0,0,.34),0 8px 0 rgba(3,4,12,.62),inset 0 1px 0 rgba(255,255,255,.10);overflow:hidden;cursor:pointer;outline:0;transform:perspective(900px) rotateX(5deg) rotateY(-5deg) translateY(0) scale(.985);transform-origin:center top;transition:transform .28s cubic-bezier(.2,.8,.2,1),border-color .22s ease,box-shadow .22s ease,background .22s ease}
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
.ac3-guide-item p{margin:0;color:rgba(200,210,234,.84);font-size:14px;line-height:1.7;word-break:keep-all}
.ac3-guide-item p:empty{display:none}
.ac3-guide-no{display:inline-flex;align-items:center;justify-content:center;width:50px;height:50px;border-radius:999px;background:linear-gradient(135deg,#78d0ff,var(--guide-accent));box-shadow:0 0 24px rgba(232,75,181,.28),0 10px 24px rgba(0,0,0,.22);color:#fff;font-size:14px;font-weight:900;line-height:1}
.ac3-section-route{margin:40px 0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
.ac3-section-route .ac3-section-head{margin-bottom:26px}
.ac3-route-tabs{width:100%;margin:0 auto;padding:6px 0 24px;border:0;border-radius:0;background:transparent;box-shadow:none;perspective:1200px}
.ac3-route-tablist{position:relative;top:auto;z-index:20;display:flex;flex-wrap:nowrap;align-items:flex-end;justify-content:flex-start;gap:6px;width:calc(100% - 68px);margin:0 auto 5px;padding:4px 0 0;background:transparent}
.admin-bar .ac3-route-tablist{top:auto}
.ac3-route-tab{position:relative;z-index:1;display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border:1px solid rgba(92,200,246,.20);border-radius:15px;background:linear-gradient(145deg,rgba(34,43,73,.94),rgba(18,24,45,.96));box-shadow:0 8px 18px rgba(0,0,0,.20),inset 0 1px 0 rgba(255,255,255,.12);color:#e2efff;font-size:13.5px;font-weight:760;line-height:1;white-space:nowrap;cursor:pointer;transform:translateY(0);transition:background .18s ease,border-color .18s ease,color .18s ease,transform .2s ease,box-shadow .2s ease}
.ac3-route-tab:hover{z-index:2;transform:translateY(-2px);border-color:rgba(92,200,246,.36);background:linear-gradient(145deg,rgba(40,50,84,.96),rgba(21,28,52,.98));color:#fff}
.ac3-route-tab.is-active{z-index:3;border-color:rgba(232,75,181,.42);background:linear-gradient(145deg,rgba(64,36,76,.96),rgba(30,24,52,.98));color:#fff;transform:translateY(-2px);box-shadow:0 10px 20px rgba(0,0,0,.24),0 0 18px rgba(232,75,181,.15),inset 0 1px 0 rgba(255,255,255,.14)}
.ac3-route-panel{position:relative;width:100%;min-height:210px;margin:0 auto;padding:38px 38px 32px;border:1px solid rgba(255,255,255,.09);border-radius:30px;background:radial-gradient(circle at 16% 0,rgba(92,200,246,.11),transparent 34%),radial-gradient(circle at 92% 14%,rgba(232,75,181,.08),transparent 38%),linear-gradient(145deg,rgba(24,27,52,.92),rgba(8,9,21,.98));box-shadow:0 28px 52px rgba(0,0,0,.36),0 10px 0 rgba(3,4,12,.58),inset 0 1px 0 rgba(255,255,255,.10);overflow:hidden;transform:perspective(1000px) rotateX(3deg) rotateY(-2deg) scale(.99);transform-origin:center top;transition:transform .24s ease,border-color .2s ease,box-shadow .2s ease}
.ac3-route-panel::before{content:"";position:absolute;left:34px;right:34px;top:0;height:1px;background:linear-gradient(90deg,transparent,rgba(92,200,246,.68),rgba(232,75,181,.42),transparent);opacity:.74}
.ac3-route-panel::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 18%,rgba(255,255,255,.09) 48%,transparent 72%);opacity:.15;pointer-events:none}
.ac3-route-panel:hover,.ac3-route-panel.is-switching{transform:perspective(1000px) rotateX(1deg) rotateY(0) translateY(-3px) scale(1);border-color:rgba(255,255,255,.13);box-shadow:0 34px 58px rgba(0,0,0,.40),0 12px 0 rgba(3,4,12,.54),0 0 24px rgba(92,200,246,.08),inset 0 1px 0 rgba(255,255,255,.12)}
.ac3-route-panel[hidden]{display:none}
.ac3-route-title{position:relative;z-index:1;margin:0 0 12px;color:#fff;font-size:20px;font-weight:900;line-height:1.35;text-shadow:0 2px 14px rgba(0,0,0,.74);word-break:keep-all}
.ac3-route-panel p{position:relative;z-index:1;margin:0;color:rgba(210,219,239,.84);font-size:14px;line-height:1.75;text-shadow:0 2px 12px rgba(0,0,0,.70);word-break:keep-all}
.ac3-region-strip{display:none}
.ac3-chip{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;min-height:30px;padding:0 12px;border-radius:999px;border:1px solid rgba(92,200,246,.18);background:rgba(92,200,246,.075);color:#eff6ff;font-size:12px;font-weight:650;line-height:1;white-space:nowrap}
.ac3-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
.ac3-section-business .ac3-grid-2 .ac3-price-card{position:relative;overflow:visible;background:transparent}
.ac3-section-business .ac3-grid-2 .ac3-price-card::before{content:"";position:absolute;left:0;right:0;top:0;height:1px;background:linear-gradient(90deg,transparent,rgba(92,200,246,.36),rgba(232,75,181,.20),transparent);opacity:.85;pointer-events:none}
.ac3-price-table{position:relative;z-index:1;width:100%;margin-top:0;border:0;border-collapse:collapse;border-spacing:0;table-layout:fixed;background:transparent}
.ac3-root .ac3-price-table,.ac3-root .ac3-price-table tbody,.ac3-root .ac3-price-table tr{border:0;background:transparent}
.ac3-root .ac3-price-table th,.ac3-root .ac3-price-table td{border:0;border-bottom:1px solid rgba(159,218,247,.09);background:transparent}
.ac3-price-table th,.ac3-price-table td{padding:22px 0;font-size:17px;line-height:1.58;word-break:keep-all}
.ac3-price-table th{width:30%;color:#dbe7ff;font-weight:720;text-align:left}
.ac3-price-table td{color:#fff;font-weight:850;text-align:left}
.ac3-price-label{display:inline;vertical-align:middle}
.ac3-price-value{display:inline-block;max-width:100%;color:#fff;font-size:22px;font-weight:900;line-height:1.35;text-align:left;text-shadow:0 0 16px rgba(92,200,246,.12)}
.ac3-price-table .ac3-price-info-cell{width:42px;text-align:right}
.ac3-price-mobile-note{position:relative;z-index:4;display:inline-block;margin-left:0;vertical-align:middle}
.ac3-price-mobile-note summary{display:inline-grid;place-items:center;width:21px;height:21px;border:1px solid rgba(159,218,247,.20);border-radius:999px;background:rgba(148,163,184,.08);color:#cbd5e1;font-size:11px;font-weight:850;line-height:1;list-style:none;cursor:pointer}
.ac3-price-mobile-note summary::-webkit-details-marker{display:none}
.ac3-price-mobile-note[open]{z-index:8}
.ac3-price-mobile-note p{position:absolute;right:0;top:calc(100% + 8px);width:min(260px,calc(100vw - 72px));margin:0;padding:10px 12px;border:1px solid rgba(255,255,255,.08);border-radius:14px;background:rgba(18,20,34,.98);box-shadow:0 12px 26px rgba(0,0,0,.30);color:#b8c3df;font-size:13px;font-weight:550;line-height:1.55;text-align:left}
.ac3-price-table tr:last-child th,.ac3-price-table tr:last-child td{border-bottom:0}
.ac3-system-tags{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:12px;margin-top:30px;padding-top:24px;border-top:1px solid rgba(159,218,247,.08)}
.ac3-system-tag{display:inline-flex;align-items:center;min-height:32px;padding:0 13px;border:1px solid rgba(159,218,247,.10);border-radius:10px;background:rgba(159,218,247,.055);color:rgba(219,231,255,.82);font-size:12px;font-weight:680;line-height:1;white-space:nowrap}
.ac3-promise-quotes{margin-top:16px}
.ac3-promise-quotes .ac3-card{position:relative;overflow:hidden;background:linear-gradient(145deg,rgba(255,255,255,.06),rgba(255,255,255,.025))}
.ac3-promise-quotes .ac3-card::before{content:"";position:absolute;right:18px;top:12px;width:34px;height:24px;border-left:3px solid rgba(232,75,181,.13);border-right:3px solid rgba(92,200,246,.11);transform:skewX(-10deg);pointer-events:none}
.ac3-quote-text{position:relative;color:#fff;font-size:15px;line-height:1.8;font-weight:800}
.oa-faq-list{display:flex;flex-direction:column;gap:8px}
.oa-faq-item{background:linear-gradient(145deg,rgba(20,22,43,.82),rgba(11,12,24,.95));border:1px solid rgba(255,255,255,.075);border-radius:12px;overflow:hidden;transition:border-color .2s ease,background .2s ease}
.oa-faq-item:hover{border-color:rgba(92,200,246,.20)}
.oa-faq-a{color:#c7d2ee;line-height:1.7}
.ac3-faq-card{width:100%;margin:0;padding:0;background:transparent;border:0;box-shadow:none}
.mph-faq-wrap.oa-faq-list{margin-bottom:44px}
.mph-faq-item.oa-faq-item{border-radius:14px;cursor:pointer}
.mph-faq-item.is-open{border-color:rgba(232,75,181,.26);background:rgba(232,75,181,.035)}
.mph-faq-q.oa-faq-q{padding:17px 18px;min-height:58px;font-size:14px;font-weight:700;color:#e5e7eb;display:flex;justify-content:space-between;align-items:center;gap:12px;letter-spacing:0}
.mph-faq-item.is-open .mph-faq-q{color:#f4a2dc}
.mph-faq-icon{flex-shrink:0;width:20px;height:20px;color:#9aa6bb;transition:transform .3s;display:flex;align-items:center;justify-content:center}
.mph-faq-item.is-open .mph-faq-icon{transform:rotate(45deg);color:#f4a2dc}
.mph-faq-a.oa-faq-a{max-height:0;overflow:hidden;opacity:0;transition:max-height .14s ease,opacity .1s ease,padding .14s ease;padding:0 18px;font-size:13.5px}
.mph-faq-item.is-open .mph-faq-a.oa-faq-a{max-height:1000px;opacity:1;padding:0 18px 18px}
.wiz-faq-list.oa-faq-list{margin-bottom:44px}
.wiz-faq-item.oa-faq-item{border-radius:14px}
.wiz-faq-item.oa-faq-item[open],.wiz-faq-item.oa-faq-item.is-open{border-color:rgba(232,75,181,.20);background:rgba(232,75,181,.035)}
.wiz-faq-item.oa-faq-item>summary{list-style:none;cursor:pointer;padding:17px 18px;min-height:58px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.wiz-faq-item.oa-faq-item>summary::-webkit-details-marker{display:none}
.oa-faq-q-text{color:#e5e7eb;font-weight:700;font-size:13.2px;line-height:1.45;letter-spacing:0}
.wiz-faq-plus{flex-shrink:0;width:16px;height:16px;position:relative;opacity:.9}
.wiz-faq-plus::before,.wiz-faq-plus::after{content:"";position:absolute;left:50%;top:50%;background:#b7c4d8;transform:translate(-50%,-50%);border-radius:2px}
.wiz-faq-plus::before{width:12px;height:2px}.wiz-faq-plus::after{width:2px;height:12px;transition:opacity .2s ease}
.wiz-faq-item[open] .wiz-faq-plus::before,.wiz-faq-item[open] .wiz-faq-plus::after,.wiz-faq-item.is-open .wiz-faq-plus::before,.wiz-faq-item.is-open .wiz-faq-plus::after{background:#f4a2dc}
.wiz-faq-item[open] .wiz-faq-plus::after,.wiz-faq-item.is-open .wiz-faq-plus::after{opacity:0}
.wiz-faq-a.oa-faq-a{max-height:0;overflow:hidden;opacity:0;padding:0 18px;font-size:13px;transition:max-height .14s ease,opacity .1s ease,padding .14s ease}
.wiz-faq-item[open] .wiz-faq-a.oa-faq-a,.wiz-faq-item.is-open .wiz-faq-a.oa-faq-a{opacity:1;padding:0 18px 18px}
.wiz-faq-a.oa-faq-a p{margin:0;color:#c7d2ee;font-size:13px;line-height:1.7;word-break:keep-all}
.ac3-final-card{position:relative;width:min(960px,100%);margin:0 auto;padding:86px 0 42px;overflow:visible;text-align:left;background:transparent;border:0;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none}
.ac3-final-card::before{content:"";position:absolute;left:0;top:94px;bottom:48px;width:58px;border-left:4px solid rgba(30,42,56,.78);border-top:4px solid rgba(30,42,56,.78);border-radius:44px 0 0 0;pointer-events:none}
.ac3-final-quote-mark{position:absolute;left:90px;top:8px;color:rgba(108,126,145,.22);font-size:188px;font-weight:900;line-height:.75;letter-spacing:-.04em;pointer-events:none}
.ac3-final-rule{position:absolute;left:342px;right:0;top:90px;height:4px;border-radius:999px;background:rgba(42,55,70,.78)}
.ac3-final-panel{position:relative;z-index:1;display:flex;max-width:760px;min-height:292px;margin-left:118px;padding-top:54px;flex-direction:column;align-items:stretch}
.ac3-final-quote{position:relative;width:100%;margin:0;padding:0;color:#fff;font-style:normal}
.ac3-final-quote::before,.ac3-final-quote::after{content:none}
.ac3-final-quote p{position:relative;z-index:1;margin:0;color:#e7e8ec;font-size:30px;font-weight:760;font-style:normal;line-height:1.54;word-break:keep-all}
.ac3-final-actions{display:flex;align-items:flex-start;justify-content:flex-end;gap:14px;margin-top:auto}
.ac3-final-actions .ac3-cta-main{min-width:310px;min-height:58px;margin:0;padding:0 34px;background:linear-gradient(135deg,#5cc8f6 0%,#7d63f0 48%,#e84bb5 100%);box-shadow:0 0 18px rgba(92,200,246,.18),0 0 24px rgba(232,75,181,.20),0 12px 30px rgba(0,0,0,.28);font-size:18px;animation:ac3FinalCtaPulse 2.1s ease-in-out infinite}
.ac3-final-region{position:relative}
.ac3-final-region-trigger{display:inline-flex;align-items:center;justify-content:center;gap:.32em;min-width:198px;min-height:58px;padding:0 26px;border:1px solid rgba(255,255,255,.14);border-radius:999px;background:rgba(30,32,48,.92);box-shadow:0 12px 28px rgba(0,0,0,.38);color:rgba(255,255,255,.86);font-size:17px;font-weight:850;line-height:1;white-space:nowrap;cursor:pointer;list-style:none}
.ac3-final-region-trigger::-webkit-details-marker{display:none}
.ac3-final-region[open] .ac3-final-region-trigger{border-color:rgba(255,255,255,.18);background:rgba(38,40,60,.96);color:#fff}
.ac3-final-region-panel{position:absolute;right:0;top:calc(100% + 12px);z-index:8;width:min(520px,calc(100vw - 48px));padding:16px;border:1px solid rgba(255,255,255,.10);border-radius:22px;background:rgba(14,16,29,.96);box-shadow:0 24px 48px rgba(0,0,0,.42),inset 0 1px 0 rgba(255,255,255,.06);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
.ac3-final-region-panel .ac3-cta-links{justify-content:flex-start}
.ac3-final-region-panel .ac3-link-chip{background:rgba(255,255,255,.065);border-color:rgba(255,255,255,.10);color:#dfe7f6}
.ac3-link-chip{position:relative;display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 14px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:#e5e7eb;font-size:12px;font-weight:650;line-height:1;overflow:hidden;transition:transform .18s ease,background .18s ease,border-color .18s ease}
.ac3-link-chip:hover{transform:translateY(-1px);background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.18);color:#fff}
.ac3-link-chip-parent{background:rgba(92,200,246,.11);border-color:rgba(92,200,246,.22);color:#f4fbff}
.ac3-empty-text{margin:0;color:var(--ac3-muted);font-size:14px;line-height:1.6}
.ac3-cta-links{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.ac3-cta-main{display:inline-flex;align-items:center;justify-content:center;min-width:220px;min-height:52px;margin:22px auto 0;padding:0 28px;border-radius:999px;background:linear-gradient(135deg,#e84bb5,#c23a97);box-shadow:0 0 18px rgba(232,75,181,.24),0 12px 30px rgba(0,0,0,.26);color:#fff;font-size:16px;font-weight:850;line-height:1;animation:ac3CtaPulse 2.1s ease-in-out infinite;transition:transform .1s ease,filter .18s ease}
.ac3-cta-main:hover{filter:brightness(1.06);color:#fff}
.ac3-cta-main:active{transform:scale(.96)}
.ac3-cta-main-disabled{background:rgba(255,255,255,.08);box-shadow:none;color:rgba(255,255,255,.72);animation:none}
.ac3-floating-cta{position:fixed;right:22px;bottom:22px;z-index:99980;display:flex;flex-direction:column;gap:8px;padding:0;background:transparent;border:0;box-shadow:none;backdrop-filter:none;-webkit-backdrop-filter:none;transition:opacity .2s ease,transform .2s ease,visibility .2s ease}
.ac3-floating-cta.is-hidden{opacity:0;visibility:hidden;transform:translateY(18px)}
.ac3-floating-link{display:flex;align-items:center;justify-content:center;min-width:142px;min-height:46px;padding:0 18px;border-radius:999px;font-size:14px;font-weight:840;line-height:1;color:#fff;text-decoration:none;box-shadow:0 12px 28px rgba(0,0,0,.38);transition:transform .1s ease,filter .18s ease}
.ac3-floating-link:hover,.ac3-floating-link:focus{text-decoration:none}
.ac3-floating-link:active{transform:scale(.96)}
.ac3-floating-link-sub{background:rgba(30,32,48,.92);border:1px solid rgba(255,255,255,.14);color:rgba(255,255,255,.86)}
.ac3-floating-link-main{background:linear-gradient(135deg,#d95a9c,#8f2d75);border:1px solid rgba(255,255,255,.12);box-shadow:0 0 16px rgba(217,90,156,.20),0 12px 28px rgba(0,0,0,.42);animation:ac3CallGlow 1.9s ease-in-out infinite}
.ac3-floating-link-main:hover{filter:brightness(1.06);color:#fff}

@keyframes ac3TopbarSweep{0%{transform:translateX(0);opacity:.14}18%{opacity:.56}50%{transform:translateX(250%);opacity:.68}82%{opacity:.34}100%{transform:translateX(420%);opacity:.08}}
@keyframes ac3CtaPulse{0%,100%{filter:brightness(1);box-shadow:0 0 18px rgba(232,75,181,.24),0 12px 30px rgba(0,0,0,.26)}50%{filter:brightness(1.08);box-shadow:0 0 28px rgba(232,75,181,.40),0 16px 36px rgba(0,0,0,.30)}}
@keyframes ac3FinalCtaPulse{0%,100%{filter:brightness(1);box-shadow:0 0 18px rgba(92,200,246,.18),0 0 24px rgba(232,75,181,.20),0 12px 30px rgba(0,0,0,.28)}50%{filter:brightness(1.07);box-shadow:0 0 24px rgba(92,200,246,.30),0 0 32px rgba(232,75,181,.32),0 16px 36px rgba(0,0,0,.30)}}
@keyframes ac3GlassFloat{0%,100%{transform:translateY(0);box-shadow:0 10px 30px rgba(0,0,0,.5);border-color:rgba(255,255,255,.08)}50%{transform:translateY(-3px);box-shadow:0 14px 36px rgba(0,0,0,.56);border-color:rgba(255,255,255,.14)}}
@keyframes ac3GlassShine{0%,15%{transform:translateX(-62%) rotate(10deg);opacity:0}28%{opacity:.55}45%,100%{transform:translateX(62%) rotate(10deg);opacity:0}}
@keyframes ac3CallGlow{0%,100%{filter:brightness(1);box-shadow:0 0 16px rgba(232,75,181,.22)}50%{filter:brightness(1.08);box-shadow:0 0 22px rgba(232,75,181,.34)}}

@media (min-width:768px){
  .ac3-section{padding:64px 0}
  .ac3-section-business{padding-top:72px}
  .ac3-generated-section{padding:54px 0}
  .ac3-generated-section-lineup,.ac3-generated-section-no_bad_price,.ac3-generated-section-care_pickup,.ac3-generated-section-dispatch_speed{padding:52px 0}
  .ac3-section-first-guide,.ac3-section-checklist,.ac3-section-route{margin:64px 0}
  .ac3-generated-root .ac3-container>.ac3-section:not(#ac3-business):not(#ac3-cta){width:min(var(--ac3-body-width),100%);margin-right:auto;margin-left:auto}
  .ac3-generated-root .ac3-container>#ac3-business{width:min(var(--ac3-system-width),100%);margin-right:auto;margin-left:auto}
  .ac3-section-business .ac3-business-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:767px){
  .ac3-root-has-cta{padding-bottom:78px}
  .ac3-wrap{padding-top:76px}
  .ac3-container{width:min(100% - 32px,1000px)}
  .ac3-section-business{padding-top:33px}
  .ac3-topbar{top:0;left:0;right:0}
  .admin-bar .ac3-topbar{top:46px}
  .ac3-topbar-inner{align-items:flex-start;justify-content:center;flex-direction:column;gap:4px;height:76px;padding:0 92px 0 14px}
  .ac3-brand{gap:8px;height:auto}
  .ac3-brand-badge{width:28px;height:28px;border-radius:9px;font-size:16px}
  .ac3-brand-text{height:28px}
  .ac3-brand-title{min-height:28px;padding-top:1px;font-size:14px}
  .ac3-nav{display:flex;flex-wrap:nowrap;gap:14px;width:100%;height:auto;margin-left:0;overflow-x:auto;padding-bottom:2px}
  .ac3-nav-link{font-size:12px}
  .ac3-hero{min-height:0;padding:40px 0 68px}
  .ac3-hero::before{background-position:center -28px}
  .ac3-hero-content{gap:15px;padding-top:22px}
  .ac3-hero-media{width:min(100% - 32px,1000px);min-height:352px;padding:0}
  .ac3-hero-points,.ac3-generated-hero .ac3-hero-points{grid-template-columns:1fr;margin-top:10px}
  .ac3-section{padding:24px 0}
  .ac3-generated-section-lineup,.ac3-generated-section-no_bad_price,.ac3-generated-section-care_pickup,.ac3-generated-section-dispatch_speed{padding:21px 0}
  .ac3-section-aux{padding:26px 18px 30px;border-radius:22px}
  .ac3-card{padding:16px;border-radius:16px}
  .ac3-section-head{margin-bottom:18px}
  .ac3-section-head::before{min-height:20px;margin-bottom:8px;font-size:10px}
  .ac3-section-title{font-size:23px}
  .ac3-section-desc{font-size:14px;line-height:1.58}
  .ac3-card-title,.ac3-mini-title{font-size:17px}
  .ac3-card p{font-size:13.5px;line-height:1.68}
  .ac3-list li,.ac3-steps li{font-size:15px}
  .ac3-common-flow,.ac3-common-card{padding:0}
  .ac3-common-head{margin-bottom:18px;padding:0;transform:none;text-align:left}
  .ac3-common-grid{display:flex;flex-direction:column;gap:18px}
  .ac3-common-block{display:block;width:100%;padding:0;text-align:left}
  .ac3-common-section-title{font-size:18px;font-weight:850}
  .ac3-common-desc,.ac3-card .ac3-common-desc{font-size:14px;line-height:1.65}
  .ac3-common-content{display:block;margin:0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
  .ac3-common-content::before{content:none}
  .ac3-common-panel-title{margin-bottom:8px;font-size:18px;font-weight:850;line-height:1.36}
  .ac3-common-block p{font-size:15px}
  .ac3-common-text{display:block;color:#d7deef;font-size:13.5px;line-height:1.62}
  .ac3-common-card.ac3-common-count-1{display:block;max-width:none;padding:64px 22px 24px;border-radius:20px}
  .ac3-common-card.ac3-common-count-1::before{left:22px;top:22px;min-height:26px;padding:0 12px;font-size:11px}
  .ac3-common-card.ac3-common-count-1::after{content:none}
  .ac3-common-card.ac3-common-count-1 .ac3-common-head{max-width:none;margin:0 0 22px;text-align:left}
  .ac3-common-card.ac3-common-count-1>.ac3-common-grid{display:block;max-width:none;margin-left:0;padding-top:22px;border-top:1px solid rgba(255,255,255,.12)}
  .ac3-common-card.ac3-common-count-1 .ac3-common-content{max-width:none}
  .ac3-common-card.ac3-common-count-1 .ac3-common-section-title,.ac3-common-card.ac3-common-count-1 .ac3-common-panel-title{font-size:18px}
  .ac3-common-card.ac3-common-count-2,.ac3-common-card.ac3-common-count-3{display:block;padding-left:0}
  .ac3-common-flow-split .ac3-common-head,.ac3-common-card.ac3-common-count-2>.ac3-common-head,.ac3-common-card.ac3-common-count-3>.ac3-common-head{max-width:none;margin:0 0 38px;padding-left:30px;text-align:left}
  .ac3-common-flow-split .ac3-common-section-title,.ac3-common-card.ac3-common-count-2 .ac3-common-section-title,.ac3-common-card.ac3-common-count-3 .ac3-common-section-title{color:#f7f9ff;font-size:18.5px;font-weight:820;line-height:1.42;text-align:left}
  .ac3-common-flow-split .ac3-common-desc,.ac3-common-card.ac3-common-count-2 .ac3-common-desc,.ac3-common-card.ac3-common-count-3 .ac3-common-desc{margin-left:0;margin-right:0;color:#c2cbe0;font-size:14px;line-height:1.78;text-align:left}
  .ac3-common-flow-split .ac3-common-grid,.ac3-common-card.ac3-common-count-2>.ac3-common-grid,.ac3-common-card.ac3-common-count-3>.ac3-common-grid{display:flex;flex-direction:column;gap:38px;padding-left:30px}
  .ac3-common-flow-split .ac3-common-grid::before,.ac3-common-card.ac3-common-count-2::before,.ac3-common-card.ac3-common-count-3::before{left:8px;top:0;bottom:0;width:2px;transform:none}
  .ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(3),.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(4),.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:auto;grid-row:auto;text-align:left}
  .ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(3),.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(4){grid-column:auto;grid-row:auto;text-align:left}
  .ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-head,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-head{grid-column:auto;margin:0 0 38px;padding-left:30px;text-align:left}
  .ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(1),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(2),.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(3){grid-column:auto;grid-row:auto;text-align:left}
  .ac3-common-flow-split .ac3-common-panel-title,.ac3-common-card.ac3-common-count-2 .ac3-common-panel-title,.ac3-common-card.ac3-common-count-3 .ac3-common-panel-title{margin-bottom:12px;color:#f7f9ff;font-size:18.5px;font-weight:820;line-height:1.42;text-align:left}
  .ac3-common-flow-split .ac3-common-block p,.ac3-common-card.ac3-common-count-2 .ac3-common-block p,.ac3-common-card.ac3-common-count-3 .ac3-common-block p{color:#c2cbe0;font-size:14px;line-height:1.78;text-align:left}
  .ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-flow-split .ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content,.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content,.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin:0;padding:0}
  .ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-flow-split.ac3-common-flow-start-right .ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin:0;padding:0}
  .ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-2>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(odd) .ac3-common-content,.ac3-common-card.ac3-common-flow-start-right.ac3-common-count-3>.ac3-common-grid>.ac3-common-block:nth-child(even) .ac3-common-content{margin:0;padding:0}
  .ac3-guide-timeline{width:100%;margin-top:18px;padding:0 0 16px}
  .ac3-guide-item{width:100%;min-height:auto;margin-left:0;padding:20px 22px 22px;gap:16px;border-radius:26px;transform:perspective(820px) rotateX(4deg) translateY(0) scale(.985)}
  .ac3-guide-item:nth-child(2),.ac3-guide-item:nth-child(3),.ac3-guide-item:nth-child(4){margin-left:0;transform:perspective(820px) rotateX(4deg) translateY(0) scale(.985)}
  .ac3-guide-item+.ac3-guide-item{margin-top:-8px}
  .ac3-guide-item.is-active,.ac3-guide-item:nth-child(2).is-active,.ac3-guide-item:nth-child(3).is-active,.ac3-guide-item:nth-child(4).is-active{transform:perspective(820px) translateZ(18px) rotateX(0) translateY(-10px) scale(1.01)}
  .ac3-route-tabs{width:100%;padding:4px 0 18px}
  .ac3-route-tablist{position:relative;top:auto;display:flex;flex-wrap:nowrap;justify-content:stretch;width:calc(100% - 28px);margin:0 auto 7px;padding:4px 0 0;gap:3px;overflow:hidden;scrollbar-width:none}
  .ac3-route-tablist:has(.ac3-route-tab:nth-child(4):last-child){width:calc(100vw - 12px);margin-left:calc(50% - 50vw + 6px);margin-right:calc(50% - 50vw + 6px)}
  .ac3-route-tablist::-webkit-scrollbar{display:none}
  .admin-bar .ac3-route-tablist{top:auto}
  .ac3-route-panel{width:100%;min-height:auto;padding:24px 22px 22px;border-radius:26px;transform:perspective(860px) rotateX(3deg) rotateY(-1deg) translateY(0) scale(.99)}
  .ac3-route-panel:hover,.ac3-route-panel.is-switching{transform:perspective(860px) rotateX(1deg) translateY(-2px) scale(1)}
  .ac3-route-title{font-size:18px}
  .ac3-route-tab{flex:1 1 0;width:auto;min-width:0;min-height:34px;padding:0 2px;border-radius:13px;font-size:clamp(9px,2.55vw,11.5px);white-space:nowrap;text-align:center;line-height:1.05;overflow:hidden;text-overflow:ellipsis}
  .ac3-carousel-arrow{width:36px;height:64px;font-size:48px}
  .ac3-carousel-arrow-prev{left:-4px}
  .ac3-carousel-arrow-next{right:-4px}
  .ac3-route-panel p{font-size:14px;line-height:1.65}
  .ac3-section-business .ac3-grid-2 .ac3-card{min-height:auto;padding:12px 0 4px}
  .ac3-price-table{margin-top:0}
  .ac3-price-table th,.ac3-price-table td{padding:17px 0;font-size:15px;line-height:1.58}
  .ac3-price-table th{width:40%}
  .ac3-price-table td{text-align:left}
  .ac3-price-table .ac3-price-info-cell{width:34px;text-align:right}
  .ac3-system-tags{gap:9px;margin-top:22px;padding-top:18px}
  .ac3-system-tag{min-height:30px;padding:0 11px;font-size:11.5px}
  .ac3-price-value{min-width:0;font-size:18px}
  .ac3-price-mobile-note summary{width:20px;height:20px;font-size:10.5px}
  .ac3-price-mobile-note p{width:min(230px,calc(100vw - 64px))}
  .ac3-floating-cta{left:0;right:0;bottom:0;display:grid;grid-template-columns:3fr 7fr;gap:10px;padding:9px 14px;background:rgba(10,11,22,.92);border-top:1px solid rgba(255,255,255,.10);box-shadow:0 -10px 36px rgba(0,0,0,.46);backdrop-filter:blur(15px);-webkit-backdrop-filter:blur(15px)}
  .ac3-floating-cta.is-hidden{transform:translateY(110%)}
  .ac3-floating-link{min-width:0;min-height:46px;padding:0 14px;border-radius:14px;font-size:14px}
}
@media (max-width:480px){
  .ac3-container{width:min(100% - 24px,1000px)}
  .ac3-wrap{padding-top:76px}
  .ac3-topbar{top:0}
  .admin-bar .ac3-topbar{top:46px}
  .ac3-hero-content{transform:none}
  .ac3-hero-title{font-size:30px;line-height:1.22}
  .ac3-hero-desc{font-size:15px}
  .ac3-hero-points{grid-template-columns:1fr;margin-top:8px}
  .ac3-section{padding:22px 0}
  .ac3-section-business{padding-top:33px}
  .ac3-section-title{font-size:22px}
  .ac3-section-desc{font-size:14px}
  .ac3-card{padding:15px}
  .ac3-section-business .ac3-grid-2 .ac3-card{padding:10px 0 2px}
  .ac3-hero-media{min-height:338px;padding:0;border-radius:0}
  .ac3-hero::before{background-position:center -42px}
  .ac3-guide-timeline{padding-top:0}
  .ac3-guide-title{font-size:17px}
  .ac3-guide-no{width:42px;height:42px;font-size:12px}
  .ac3-guide-item p{font-size:16px}
  .ac3-final-card{padding:70px 0 18px}
  .ac3-final-card::before{left:0;top:62px;bottom:8px;width:36px;border-left-width:3px;border-top-width:3px;border-radius:30px 0 0 0}
  .ac3-final-quote-mark{left:34px;top:14px;font-size:112px}
  .ac3-final-rule{left:128px;right:0;top:62px;height:3px}
  .ac3-final-panel{max-width:none;min-height:0;margin-left:34px;padding-top:18px}
  .ac3-final-quote{padding:0}
  .ac3-final-quote p{font-size:20px;line-height:1.6}
  .ac3-final-actions{display:grid;grid-template-columns:minmax(0,1fr) 82px;align-items:center;justify-items:stretch;gap:6px;width:min(70%,292px);margin:31px 0 0 auto}
  .ac3-final-actions .ac3-cta-main{width:100%;min-width:0;min-height:36px;padding:0 7px;font-size:12.5px;white-space:nowrap}
  .ac3-final-region{width:82px;min-width:0}
  .ac3-final-region-trigger{width:100%;min-width:0;min-height:36px;padding:0 5px;font-size:12px}
  .ac3-final-region-panel{left:auto;right:0;width:min(320px,calc(100vw - 48px));padding:13px;border-radius:18px}
  .ac3-cta-links{flex-wrap:nowrap;gap:5px}
  .ac3-final-region-panel .ac3-cta-links{flex-wrap:wrap;gap:7px}
  .ac3-final-region-panel .ac3-link-chip{flex:0 0 auto;min-width:max-content}
  .ac3-link-chip{flex:0 1 auto;min-width:clamp(42px,13vw,54px);min-height:36px;padding:0 clamp(7px,2.4vw,10px);font-size:clamp(10.5px,3vw,12px);white-space:nowrap}
  .ac3-cta-main{width:100%;min-width:0}
  .ac3-floating-cta{grid-template-columns:1fr 1.6fr}
  .oa-faq-list{gap:7px}
  .wiz-faq-list.oa-faq-list,.mph-faq-wrap.oa-faq-list{margin-bottom:28px}
  .wiz-faq-item.oa-faq-item>summary,.mph-faq-q.oa-faq-q{padding:15px 16px;min-height:54px}
  .wiz-faq-a.oa-faq-a,.mph-faq-item.is-open .mph-faq-a.oa-faq-a{padding-left:16px;padding-right:16px}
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
function ac3ClosePriceNotes(except) {
  document.querySelectorAll('details.ac3-price-mobile-note[open]').forEach(function(item) {
    if (item !== except) item.open = false;
  });
}
document.addEventListener('toggle', function(event) {
  var item = event.target.closest('details.ac3-price-mobile-note');
  if (!item || !item.open) return;
  ac3ClosePriceNotes(item);
}, true);
function ac3ClosePriceNotesOnOutsideInteraction(event) {
  var target = event.target;
  if (target && target.closest && target.closest('details.ac3-price-mobile-note')) return;
  ac3ClosePriceNotes(null);
}
document.addEventListener('click', ac3ClosePriceNotesOnOutsideInteraction);
document.addEventListener('touchstart', ac3ClosePriceNotesOnOutsideInteraction, {passive:true});
function ac3CloseFinalRegionPanels(except) {
  document.querySelectorAll('details.ac3-final-region[open]').forEach(function(item) {
    if (item !== except) item.open = false;
  });
}
document.addEventListener('toggle', function(event) {
  var item = event.target.closest('details.ac3-final-region');
  if (!item || !item.open) return;
  ac3CloseFinalRegionPanels(item);
}, true);
function ac3CloseFinalRegionOnOutsideInteraction(event) {
  var target = event.target;
  if (target && target.closest && target.closest('details.ac3-final-region')) return;
  ac3CloseFinalRegionPanels(null);
}
document.addEventListener('click', ac3CloseFinalRegionOnOutsideInteraction);
document.addEventListener('touchstart', ac3CloseFinalRegionOnOutsideInteraction, {passive:true});
function ac3FullImageUrl(url) {
  if (!url || typeof url !== 'string') return url;
  var hash = '';
  var query = '';
  var path = url;
  var hashIndex = path.indexOf('#');
  if (hashIndex >= 0) {
    hash = path.slice(hashIndex);
    path = path.slice(0, hashIndex);
  }
  var queryIndex = path.indexOf('?');
  if (queryIndex >= 0) {
    query = path.slice(queryIndex);
    path = path.slice(0, queryIndex);
  }
  var next = path
    .replace(/(\.webp)-\d+x\d+\.webp$/i, '$1')
    .replace(/-\d+x\d+(\.(?:jpe?g|png|gif|webp|avif))$/i, '$1');
  return next + query + hash;
}
function ac3UpgradeImageQuality(scope) {
  (scope || document).querySelectorAll('.ac3-root .ac3-image-carousel img,.ac3-root .ac3-inline-image img').forEach(function(img) {
    if (img.dataset.ac3ImageQualityReady === '1') return;
    img.dataset.ac3ImageQualityReady = '1';
    var thumb = img.getAttribute('src') || '';
    var full = ac3FullImageUrl(thumb);
    if (!thumb || !full || full === thumb) return;
    img.dataset.ac3ThumbSrc = thumb;
    img.removeAttribute('srcset');
    img.removeAttribute('sizes');
    img.addEventListener('error', function() {
      var fallback = img.dataset.ac3ThumbSrc || '';
      if (fallback && img.getAttribute('src') !== fallback) img.setAttribute('src', fallback);
    }, { once: true });
    img.setAttribute('src', full);
  });
}
function ac3SetFaqOpen(item, open) {
  var answer = item.querySelector('.ac3-faq-a');
  if (!answer) {
    item.open = !!open;
    item.classList.toggle('is-open', !!open);
    return;
  }
  if (open) {
    item.open = true;
    item.classList.add('is-open');
    answer.style.maxHeight = '0px';
    answer.style.opacity = '0';
    answer.style.padding = '0 18px 18px';
    window.requestAnimationFrame(function() {
      answer.style.maxHeight = (answer.scrollHeight + 8) + 'px';
      answer.style.opacity = '1';
    });
    return;
  }
  answer.style.maxHeight = (answer.scrollHeight + 8) + 'px';
  answer.style.opacity = '1';
  answer.style.padding = '0 18px 18px';
  window.requestAnimationFrame(function() {
    item.classList.remove('is-open');
    answer.style.maxHeight = '0px';
    answer.style.opacity = '0';
    answer.style.padding = '0 18px';
  });
  window.setTimeout(function() {
    if (!item.classList.contains('is-open')) item.open = false;
  }, 160);
}
function ac3InitFaqAccordions(scope) {
  (scope || document).querySelectorAll('.ac3-faq-list').forEach(function(list) {
    list.querySelectorAll('details.ac3-faq-item').forEach(function(item) {
      if (item.dataset.ac3FaqReady === '1') return;
      item.dataset.ac3FaqReady = '1';
      var summary = item.querySelector('summary');
      var answer = item.querySelector('.ac3-faq-a');
      if (answer) {
        answer.style.maxHeight = item.open ? ((answer.scrollHeight + 8) + 'px') : '0px';
        answer.style.opacity = item.open ? '1' : '0';
        answer.style.padding = item.open ? '0 18px 18px' : '0 18px';
      }
      if (item.open) item.classList.add('is-open');
      if (!summary) return;
      summary.addEventListener('click', function(event) {
        event.preventDefault();
        var willOpen = !item.open || !item.classList.contains('is-open');
        if (willOpen) {
          list.querySelectorAll('details.ac3-faq-item').forEach(function(other) {
            if (other !== item) ac3SetFaqOpen(other, false);
          });
        }
        ac3SetFaqOpen(item, willOpen);
      });
    });
    if (list.dataset.ac3FaqDefaultOpen !== '1') {
      list.dataset.ac3FaqDefaultOpen = '1';
      var openItems = list.querySelectorAll('details.ac3-faq-item[open]');
      if (openItems.length) {
        openItems.forEach(function(item, index) {
          if (index > 0) ac3SetFaqOpen(item, false);
        });
      } else {
        var firstItem = list.querySelector('details.ac3-faq-item');
        if (firstItem) ac3SetFaqOpen(firstItem, true);
      }
    }
  });
}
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
    var syncRatio = function() {
      var ratios = [];
      slides.forEach(function(slide) {
        var img = slide.querySelector('img');
        if (!img || !img.naturalWidth || !img.naturalHeight) return;
        ratios.push(img.naturalWidth / img.naturalHeight);
      });
      if (!ratios.length) return;
      ratios.sort(function(a, b) { return a - b; });
      var middle = Math.floor(ratios.length / 2);
      var ratio = ratios.length % 2 ? ratios[middle] : ((ratios[middle - 1] + ratios[middle]) / 2);
      ratio = Math.max(.62, Math.min(1.9, ratio));
      track.style.setProperty('--ac3-carousel-ratio', ratio.toFixed(4));
    };
    var syncImageBoxes = function() {
      var boxWidth = track.clientWidth;
      var boxHeight = track.clientHeight;
      if (!boxWidth || !boxHeight) return;
      var boxRatio = boxWidth / boxHeight;
      slides.forEach(function(slide) {
        var img = slide.querySelector('img');
        if (!img || !img.naturalWidth || !img.naturalHeight) return;
        var imageRatio = img.naturalWidth / img.naturalHeight;
        var imageWidth = boxWidth;
        var imageHeight = boxWidth / imageRatio;
        if (imageRatio < boxRatio) {
          imageHeight = boxHeight;
          imageWidth = boxHeight * imageRatio;
        }
        img.style.width = Math.max(1, Math.round(imageWidth)) + 'px';
        img.style.height = Math.max(1, Math.round(imageHeight)) + 'px';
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
    slides.forEach(function(slide) {
      var img = slide.querySelector('img');
      if (!img) return;
      if (img.complete) return;
      img.addEventListener('load', function() {
        syncRatio();
        setDepth();
        syncImageBoxes();
        setFront(index, true);
      }, { once: true });
    });
    syncRatio();
    setDepth();
    syncImageBoxes();
    setFront(0);
    var goTo = function(nextIndex) {
      if (animating) return;
      var targetIndex = (nextIndex + slides.length) % slides.length;
      if (targetIndex === index) return;
      var direction = targetIndex === (index - 1 + slides.length) % slides.length ? -1 : 1;
      var currentSlide = slides[index];
      var targetSlide = slides[targetIndex];
      setDepth();
      syncImageBoxes();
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
      }, 1080);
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
    var touchStartX = 0;
    var touchStartY = 0;
    var touchCurrentX = 0;
    var touchCurrentY = 0;
    var touchActive = false;
    carousel.addEventListener('touchstart', function(event) {
      if (event.touches.length !== 1) return;
      touchActive = true;
      touchStartX = event.touches[0].clientX;
      touchStartY = event.touches[0].clientY;
      touchCurrentX = touchStartX;
      touchCurrentY = touchStartY;
      stop();
    }, { passive: true });
    carousel.addEventListener('touchmove', function(event) {
      if (!touchActive || event.touches.length !== 1) return;
      touchCurrentX = event.touches[0].clientX;
      touchCurrentY = event.touches[0].clientY;
      var deltaX = touchCurrentX - touchStartX;
      var deltaY = touchCurrentY - touchStartY;
      if (Math.abs(deltaX) > 10 && Math.abs(deltaX) > Math.abs(deltaY) * 1.2) {
        event.preventDefault();
      }
    }, { passive: false });
    carousel.addEventListener('touchend', function() {
      if (!touchActive) return;
      touchActive = false;
      var deltaX = touchCurrentX - touchStartX;
      var deltaY = touchCurrentY - touchStartY;
      if (Math.abs(deltaX) > 42 && Math.abs(deltaX) > Math.abs(deltaY) * 1.25) {
        goTo(deltaX < 0 ? index + 1 : index - 1);
      }
      start();
    }, { passive: true });
    carousel.addEventListener('touchcancel', function() {
      touchActive = false;
      start();
    }, { passive: true });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', start);
    window.addEventListener('resize', function() {
      syncRatio();
      setDepth();
      syncImageBoxes();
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
  ac3UpgradeImageQuality(document);
  ac3InitFaqAccordions(document);
  ac3InitCarousels(document);
  ac3InitFloatingCta(document);
});
window.addEventListener('load', function() {
  ac3InitFaqAccordions(document);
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

if (!function_exists('ac3_lite_register_rest_meta')) {
    function ac3_lite_register_rest_meta() {
        foreach (['ac3_card'] as $key) {
            register_post_meta('page', $key, [
                'single' => true,
                'type' => 'string',
                'show_in_rest' => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'auth_callback' => function() {
                    return current_user_can('edit_pages');
                },
            ]);
        }
    }
}
if (function_exists('did_action') && did_action('init')) {
    ac3_lite_register_rest_meta();
} else {
    add_action('init', 'ac3_lite_register_rest_meta', 20);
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
        $line = trim((string)preg_split('/\r?\n/u', $raw)[0]);
        if ($line !== '') {
            $raw_parts = array_map('trim', explode('|', $line));
            $mode = preg_replace('/\s+/u', '', (string)($raw_parts[0] ?? ''));
            if (in_array($mode, ['가게', '출장'], true)) {
                if (count($raw_parts) > 8) {
                    $raw_parts = array_merge(array_slice($raw_parts, 0, 7), [implode('|', array_slice($raw_parts, 7))]);
                }
                $parts = array_pad(array_slice($raw_parts, 0, 8), 8, '');
            } else {
                $parts = array_merge([''], array_map('trim', explode('|', $line, 6)));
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

if (!function_exists('ac3_lite_card_seo')) {
    function ac3_lite_card_seo($post_id) {
        $raw = ac3_lite_get_field('ac3_card', $post_id);
        if (is_array($raw)) {
            $raw = implode("\n", array_map(function($value) {
                return is_scalar($value) ? trim((string)$value) : '';
            }, $raw));
        }

        $raw = str_replace(['<br />', '<br>', '<br/>'], "\n", trim((string)$raw));
        $raw = strip_tags($raw);
        $lines = preg_split('/\r?\n/u', $raw);
        if (!is_array($lines)) return ['title' => '', 'description' => '', 'h1' => ''];

        foreach ($lines as $line) {
            $line = trim((string)$line);
            if ($line === '') continue;
            $parts = array_map('trim', explode('|', $line, 4));
            if (strtolower((string)($parts[0] ?? '')) !== 'seo') continue;

            $tokens = ac3_lite_seo_tokens($post_id);
            $seed = (string)$post_id . ':card-seo';
            $title = ac3_lite_trim_title_sep(ac3_lite_apply_tokens($parts[1] ?? '', $tokens, $seed . ':title'));
            $description = ac3_lite_apply_tokens($parts[2] ?? '', $tokens, $seed . ':description');
            $h1 = ac3_lite_apply_tokens($parts[3] ?? '', $tokens, $seed . ':h1');
            return [
                'title' => $title,
                'description' => $description,
                'h1' => $h1,
            ];
        }

        return ['title' => '', 'description' => '', 'h1' => ''];
    }
}

if (!function_exists('ac3_lite_content_tokens')) {
    function ac3_lite_content_tokens($post_id) {
        $card = ac3_lite_first_card($post_id);
        if (empty($card)) return [];
        $price = ac3_lite_price_display($card, $post_id);

        $tokens = [
            '{주대}' => $price,
            '{티씨}' => ac3_lite_tc_display($card, $post_id, $price),
            '{업소명}' => trim((string)($card['name'] ?? '')),
            '{번호}' => ac3_lite_format_phone((string)($card['phone'] ?? '')),
            '{주소}' => ac3_lite_addr_display($card, $post_id),
            '{영업시간}' => ac3_lite_hours_display($card, $post_id),
        ];

        return $tokens;
    }
}

if (!function_exists('ac3_lite_utf8_ord')) {
    function ac3_lite_utf8_ord($char) {
        $raw = unpack('C*', (string)$char);
        if (!$raw) return null;
        $bytes = array_values($raw);
        $first = $bytes[0];
        if ($first < 0x80) return $first;
        if (($first & 0xE0) === 0xC0 && count($bytes) >= 2) {
            return (($first & 0x1F) << 6) | ($bytes[1] & 0x3F);
        }
        if (($first & 0xF0) === 0xE0 && count($bytes) >= 3) {
            return (($first & 0x0F) << 12) | (($bytes[1] & 0x3F) << 6) | ($bytes[2] & 0x3F);
        }
        if (($first & 0xF8) === 0xF0 && count($bytes) >= 4) {
            return (($first & 0x07) << 18) | (($bytes[1] & 0x3F) << 12) | (($bytes[2] & 0x3F) << 6) | ($bytes[3] & 0x3F);
        }
        return null;
    }
}

if (!function_exists('ac3_lite_final_jong')) {
    function ac3_lite_final_jong($text) {
        $text = html_entity_decode((string)$text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (function_exists('wp_strip_all_tags')) $text = wp_strip_all_tags($text);
        if (preg_match_all('/[\x{AC00}-\x{D7A3}]/u', $text, $matches) && !empty($matches[0])) {
            $char = end($matches[0]);
            $code = ac3_lite_utf8_ord($char);
            if ($code !== null) return ($code - 0xAC00) % 28;
        }
        if (preg_match('/([0-9])\s*$/u', $text, $match)) {
            $digit_jong = [
                '0' => 1,
                '1' => 8,
                '2' => 0,
                '3' => 1,
                '4' => 0,
                '5' => 0,
                '6' => 1,
                '7' => 8,
                '8' => 8,
                '9' => 0,
            ];
            return $digit_jong[$match[1]] ?? null;
        }
        return null;
    }
}

if (!function_exists('ac3_lite_select_josa')) {
    function ac3_lite_select_josa($text, $particle) {
        $jong = ac3_lite_final_jong($text);
        $has_batchim = $jong !== null && $jong > 0;
        switch ($particle) {
            case '이에요':
            case '예요':
                return $has_batchim ? '이에요' : '예요';
            case '이라고':
            case '라고':
                return $has_batchim ? '이라고' : '라고';
            case '이라는':
            case '라는':
                return $has_batchim ? '이라는' : '라는';
            case '이라면':
            case '라면':
                return $has_batchim ? '이라면' : '라면';
            case '이라서':
            case '라서':
                return $has_batchim ? '이라서' : '라서';
            case '이라도':
            case '라도':
                return $has_batchim ? '이라도' : '라도';
            case '이랑':
            case '랑':
                return $has_batchim ? '이랑' : '랑';
            case '이나':
            case '나':
                return $has_batchim ? '이나' : '나';
            case '이며':
            case '며':
                return $has_batchim ? '이며' : '며';
            case '이면':
            case '면':
                return $has_batchim ? '이면' : '면';
            case '이고':
            case '고':
                return $has_batchim ? '이고' : '고';
            case '이든':
            case '든':
                return $has_batchim ? '이든' : '든';
            case '이야':
            case '야':
                return $has_batchim ? '이야' : '야';
            case '이여':
            case '여':
                return $has_batchim ? '이여' : '여';
            case '이란':
            case '란':
                return $has_batchim ? '이란' : '란';
            case '은':
            case '는':
                return $has_batchim ? '은' : '는';
            case '이':
            case '가':
                return $has_batchim ? '이' : '가';
            case '을':
            case '를':
                return $has_batchim ? '을' : '를';
            case '과':
            case '와':
                return $has_batchim ? '과' : '와';
            case '으로':
            case '로':
                return ($has_batchim && $jong !== 8) ? '으로' : '로';
        }
        return $particle;
    }
}

if (!function_exists('ac3_lite_replace_josa_tokens')) {
    function ac3_lite_replace_josa_tokens($text, $tokens, $escape = false) {
        $text = (string)$text;
        $particles = [
            '이라고', '이라는', '이라면', '이라서', '이라도', '이에요',
            '라고', '라는', '라면', '라서', '라도', '예요',
            '이랑', '이나', '이며', '이면', '이고', '이든', '이야', '이여', '이란',
            '으로', '랑', '나', '며', '면', '고', '든', '야', '여', '란',
            '로', '은', '는', '이', '가', '을', '를', '과', '와',
        ];
        foreach ((array)$tokens as $token => $value) {
            $value = trim((string)$value);
            foreach ($particles as $particle) {
                $replacement = $value === '' ? '' : $value . ac3_lite_select_josa($value, $particle);
                if ($escape) $replacement = esc_html($replacement);
                $text = str_replace((string)$token . $particle, $replacement, $text);
            }
        }
        return $text;
    }
}

if (!function_exists('ac3_lite_replace_content_tokens')) {
    function ac3_lite_replace_content_tokens($content) {
        if (!is_singular()) return $content;
        $post_id = ac3_lite_current_post_id();
        if (!$post_id) return $content;
        if (strpos((string)$content, '{') === false) return $content;
        if (strpos((string)$content, 'ac3-root') === false && !ac3_lite_page_has_shortcode($post_id)) return $content;

        $tokens = ac3_lite_content_tokens($post_id);
        if (empty($tokens)) return $content;

        $safe_tokens = [];
        foreach ($tokens as $token => $value) {
            $safe_tokens[$token] = esc_html($value);
        }
        $content = ac3_lite_replace_josa_tokens($content, $tokens, true);
        return strtr($content, $safe_tokens);
    }
}
add_filter('the_content', 'ac3_lite_replace_content_tokens', 9);

if (!function_exists('ac3_lite_parse_postal_address')) {
    function ac3_lite_parse_postal_address($raw_addr) {
        $raw_addr = trim((string)$raw_addr);
        if ($raw_addr === '') return null;

        $addr = preg_replace('/\s+/u', ' ', $raw_addr);
        $parts = array_values(array_filter(explode(' ', $addr), 'strlen'));
        if (empty($parts)) return null;

        $postal = ['@type' => 'PostalAddress', 'streetAddress' => $addr, 'addressCountry' => 'KR'];
        $first = trim((string)($parts[0] ?? ''));

        if ($first === '세종시' || $first === '세종특별자치시') {
            $postal['addressRegion'] = '세종특별자치시';
            $postal['addressLocality'] = '세종시';
            $street = trim(implode(' ', array_slice($parts, 1)));
            if ($street !== '') $postal['streetAddress'] = $street;
            return $postal;
        }

        if (count($parts) >= 3) {
            $postal['addressRegion'] = $parts[0];
            $postal['addressLocality'] = $parts[1];
            $street = trim(implode(' ', array_slice($parts, 2)));
            if ($street !== '') $postal['streetAddress'] = $street;
        } elseif (count($parts) === 2) {
            $postal['addressRegion'] = $parts[0];
            $postal['streetAddress'] = $parts[1];
        }

        return $postal;
    }
}

if (!function_exists('ac3_lite_schema_price_range')) {
    function ac3_lite_schema_price_range($card) {
        $parts = [];
        $amounts = ac3_lite_schema_amount_displays($card);
        $price = trim((string)($amounts['price'] ?? ''));
        $tc = trim((string)($amounts['tc'] ?? ''));
        if ($price !== '') $parts[] = '주대 ' . $price;
        if ($tc !== '') $parts[] = 'TC ' . $tc;
        return implode(' / ', $parts);
    }
}

if (!function_exists('ac3_lite_schema_amount_displays')) {
    function ac3_lite_schema_amount_displays($card) {
        $raw_price = trim((string)($card['price'] ?? ''));
        $raw_tc = trim((string)($card['tc'] ?? ''));
        $price = '';
        $tc = '';

        if ($raw_price !== '') {
            $price_base = ac3_lite_amount_base_man($raw_price);
            $price = $price_base === null
                ? $raw_price
                : ac3_lite_format_amount($price_base, ac3_lite_amount_style($raw_price));
        }

        if ($raw_tc !== '') {
            $tc_base = ac3_lite_amount_base_man($raw_tc);
            $style = $price !== '' ? ac3_lite_amount_style($price) : ac3_lite_amount_style($raw_tc);
            $tc = $tc_base === null ? $raw_tc : ac3_lite_format_amount($tc_base, $style);
        }

        return ['price' => $price, 'tc' => $tc];
    }
}

if (!function_exists('ac3_lite_schema_additional_properties')) {
    function ac3_lite_schema_additional_properties($card) {
        $items = [];
        $amounts = ac3_lite_schema_amount_displays($card);
        foreach (['price' => '주대', 'tc' => 'TC'] as $key => $label) {
            $value = trim((string)($amounts[$key] ?? ''));
            if ($value !== '') $items[] = ['@type' => 'PropertyValue', 'name' => $label, 'value' => $value];
        }
        $hours = trim((string)($card['hours'] ?? ''));
        if ($hours !== '') $items[] = ['@type' => 'PropertyValue', 'name' => '영업시간', 'value' => $hours];
        return $items;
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
    function ac3_lite_cta_data($post_id, $forced_phone = '') {
        $forced_phone = preg_replace('/[^0-9+]/', '', (string)$forced_phone);
        if ($forced_phone !== '') {
            return [
                'href' => 'tel:' . $forced_phone,
                'label' => ac3_lite_format_phone($forced_phone),
                'kind' => 'phone',
            ];
        }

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
        $text = preg_replace('/\s+/u', ' ', trim($text));
        if (preg_match('/^\s*(.+?)\s*호빠/u', $text, $match)) {
            $text = (string)$match[1];
        } else {
            $text = preg_replace('/호빠\s*$/u', '', $text);
        }
        $text = preg_replace('/\s*[|｜].*$/u', '', $text);
        return preg_replace('/\s+/u', ' ', trim($text));
    }
}

if (!function_exists('ac3_lite_internal_links')) {
    function ac3_lite_internal_links($post_id, $limit = 4) {
        $post_id = (int)$post_id;
        $items = ac3_lite_get_link_center_items($post_id, $limit);
        $out = [];
        foreach ($items as $item) {
            $pid = is_object($item) ? (int)($item->ID ?? 0) : (int)$item;
            if ($pid <= 0) continue;
            $label = ac3_lite_clean_link_label(get_the_title($pid));
            if ($label === '') continue;
            $out[] = ['id' => $pid, 'url' => get_permalink($pid), 'label' => $label];
        }
        return array_slice($out, 0, max(1, (int)$limit));
    }
}

if (!function_exists('ac3_lite_normalize_term_list')) {
    function ac3_lite_normalize_term_list($raw) {
        $items = [];
        $walker = function($value) use (&$items, &$walker) {
            if (is_array($value)) {
                foreach ($value as $vv) $walker($vv);
                return;
            }
            $value = trim((string)$value);
            if ($value === '') return;
            $parts = preg_split('/(?:\r\n|\r|\n|\|)+/u', $value);
            if (!$parts) return;
            foreach ($parts as $part) {
                $part = preg_replace('/\s+/u', ' ', trim((string)$part));
                if ($part !== '' && !in_array($part, $items, true)) $items[] = $part;
            }
        };
        $walker($raw);
        return $items;
    }
}

if (!function_exists('ac3_lite_get_parent_area_terms')) {
    function ac3_lite_get_parent_area_terms($post_id) {
        $area = ac3_lite_parent_area((int)$post_id);
        return $area !== '' ? [$area] : [];
    }
}

if (!function_exists('ac3_lite_get_area_terms')) {
    function ac3_lite_get_area_terms($post_id) {
        return ac3_lite_get_parent_area_terms((int)$post_id);
    }
}

if (!function_exists('ac3_lite_region_area_map')) {
    function ac3_lite_region_area_map() {
        return [
            '수도권' => ['서울', '경기', '인천'],
            '충청권' => ['충북', '충남', '대전', '세종'],
            '경상권' => ['경북', '경남', '부산', '대구', '울산'],
            '전라권' => ['전북', '전남', '광주'],
            '강원제주' => ['강원', '제주'],
        ];
    }
}

if (!function_exists('ac3_lite_get_primary_area')) {
    function ac3_lite_get_primary_area($post_id) {
        $areas = ac3_lite_get_area_terms((int)$post_id);
        return $areas ? trim((string)$areas[0]) : '';
    }
}

if (!function_exists('ac3_lite_get_area_region_key')) {
    function ac3_lite_get_area_region_key($area) {
        $area = ac3_lite_normalize_area_label($area);
        if ($area === '') return '';
        foreach (ac3_lite_region_area_map() as $region_key => $areas) {
            if (in_array($area, $areas, true)) return $region_key;
        }
        return '';
    }
}

if (!function_exists('ac3_lite_get_related_areas_by_area')) {
    function ac3_lite_get_related_areas_by_area($area) {
        $area = ac3_lite_normalize_area_label($area);
        if ($area === '') return [];
        $region_key = ac3_lite_get_area_region_key($area);
        if ($region_key === '') return [$area];
        return ac3_lite_region_area_map()[$region_key];
    }
}

if (!function_exists('ac3_lite_is_same_area_bucket')) {
    function ac3_lite_is_same_area_bucket($current_area, $candidate_area) {
        $current_area = ac3_lite_normalize_area_label($current_area);
        $candidate_terms = ac3_lite_normalize_term_list($candidate_area);
        if ($current_area === '' || !$candidate_terms) return false;
        $related_areas = ac3_lite_get_related_areas_by_area($current_area);
        if (!$related_areas) return false;
        foreach ($candidate_terms as $term) {
            if (in_array(ac3_lite_normalize_area_label($term), $related_areas, true)) return true;
        }
        return false;
    }
}

if (!function_exists('ac3_lite_has_linkable_card')) {
    function ac3_lite_has_linkable_card($post_id) {
        $post_id = (int)$post_id;
        if ($post_id <= 0) return false;
        if ((int)wp_get_post_parent_id($post_id) <= 0) return false;
        $raw = ac3_lite_get_field('ac3_card', $post_id);
        if (is_array($raw)) {
            $raw = implode("\n", array_map(function($value) {
                return is_scalar($value) ? trim((string)$value) : '';
            }, $raw));
        }
        return trim(strip_tags((string)$raw)) !== '';
    }
}

if (!function_exists('ac3_lite_rotate_link_candidates')) {
    function ac3_lite_rotate_link_candidates($items, $seed) {
        $items = array_values((array)$items);
        $count = count($items);
        if ($count <= 1) return $items;
        $offset = abs((int)$seed) % $count;
        if ($offset <= 0) return $items;
        return array_merge(array_slice($items, $offset), array_slice($items, 0, $offset));
    }
}

if (!function_exists('ac3_lite_add_link_candidates')) {
    function ac3_lite_add_link_candidates(&$items, &$seen_ids, $candidates, $limit, $require_cards = true) {
        $limit = max(1, (int)$limit);
        foreach ((array)$candidates as $candidate) {
            $post_obj = is_object($candidate) ? $candidate : get_post((int)$candidate);
            if (!$post_obj || empty($post_obj->ID)) continue;
            $cid = (int)$post_obj->ID;
            if (isset($seen_ids[$cid])) continue;
            if ($require_cards && !ac3_lite_has_linkable_card($cid)) continue;
            $items[] = $post_obj;
            $seen_ids[$cid] = true;
            if (count($items) >= $limit) break;
        }
    }
}

if (!function_exists('ac3_lite_collect_card_link_pages')) {
    function ac3_lite_collect_card_link_pages($current_post_id, $current_area, $exclude_ids = [], $limit = 20, $scope = 'same_region') {
        $current_post_id = (int)$current_post_id;
        $current_area = ac3_lite_normalize_area_label($current_area);
        $exclude_ids = array_values(array_unique(array_map('intval', (array)$exclude_ids)));
        if ($current_post_id > 0 && !in_array($current_post_id, $exclude_ids, true)) $exclude_ids[] = $current_post_id;
        $limit = max(1, (int)$limit);

        $ids = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => max($limit * 8, 80),
            'orderby' => 'menu_order title',
            'order' => 'ASC',
            'fields' => 'ids',
            'post__not_in' => $exclude_ids,
            'meta_query' => [
                ['key' => 'ac3_card', 'value' => '', 'compare' => '!='],
            ],
            'no_found_rows' => true,
        ]);
        if (!$ids) return [];

        $matched = [];
        foreach ($ids as $cid) {
            $cid = (int)$cid;
            if ($cid <= 0 || !ac3_lite_has_linkable_card($cid)) continue;
            $candidate_area = ac3_lite_get_area_terms($cid);
            $same_region = ($current_area !== '') && ac3_lite_is_same_area_bucket($current_area, $candidate_area);
            if ($scope === 'same_region' && !$same_region) continue;
            if ($scope === 'other_region' && $same_region) continue;
            $post_obj = get_post($cid);
            if ($post_obj) $matched[] = $post_obj;
            if (count($matched) >= $limit * 3) break;
        }

        $matched = ac3_lite_rotate_link_candidates($matched, $current_post_id);
        return array_slice($matched, 0, $limit);
    }
}

if (!function_exists('ac3_lite_get_link_center_items')) {
    function ac3_lite_get_link_center_items($post_id, $limit = 4) {
        $post_id = (int)$post_id;
        $limit = max(1, (int)$limit);
        if ($post_id <= 0) return [];

        $current_area = ac3_lite_get_primary_area($post_id);
        $parent_id = (int)wp_get_post_parent_id($post_id);
        $items = [];
        $seen_ids = [$post_id => true];
        if ($parent_id > 0) $seen_ids[$parent_id] = true;

        if ($parent_id > 0) {
            $siblings = get_posts([
                'post_type' => 'page',
                'post_parent' => $parent_id,
                'post_status' => 'publish',
                'posts_per_page' => 48,
                'orderby' => 'menu_order title',
                'order' => 'ASC',
                'no_found_rows' => true,
            ]);
            $siblings = ac3_lite_rotate_link_candidates($siblings, $post_id);
            ac3_lite_add_link_candidates($items, $seen_ids, $siblings, $limit, false);
        }

        if (count($items) < $limit && $current_area !== '') {
            $same_region_items = ac3_lite_collect_card_link_pages($post_id, $current_area, array_keys($seen_ids), 20, 'same_region');
            ac3_lite_add_link_candidates($items, $seen_ids, $same_region_items, $limit);
        }

        if (count($items) < $limit) {
            $other_region_items = ac3_lite_collect_card_link_pages($post_id, $current_area, array_keys($seen_ids), 24, 'other_region');
            ac3_lite_add_link_candidates($items, $seen_ids, $other_region_items, $limit);
        }

        return array_slice($items, 0, $limit);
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

if (!function_exists('ac3_lite_clean_text')) {
    function ac3_lite_clean_text($value) {
        if (is_array($value)) {
            $value = implode(' ', array_map('ac3_lite_clean_text', $value));
        }
        $text = wp_strip_all_tags((string)$value);
        return preg_replace('/\s+/u', ' ', trim($text));
    }
}

if (!function_exists('ac3_lite_stable_index')) {
    function ac3_lite_stable_index($seed, $count) {
        $count = (int)$count;
        if ($count <= 0) return 0;
        $hex = substr(hash('sha256', (string)$seed), 0, 16);
        $mod = 0;
        for ($i = 0, $len = strlen($hex); $i < $len; $i++) {
            $mod = ($mod * 16 + hexdec($hex[$i])) % $count;
        }
        return $mod;
    }
}

if (!function_exists('ac3_lite_stable_pick')) {
    function ac3_lite_stable_pick($items, $seed) {
        $items = array_values(array_filter((array)$items, function($item) {
            return $item !== null && $item !== '';
        }));
        if (!$items) return '';
        return $items[ac3_lite_stable_index($seed, count($items))];
    }
}

if (!function_exists('ac3_lite_mod_pick')) {
    function ac3_lite_mod_pick($items, $post_id) {
        $items = array_values(array_filter((array)$items, function($item) {
            if (is_array($item)) return !empty($item);
            return trim((string)$item) !== '';
        }));
        if (!$items) return [];
        return $items[abs((int)$post_id) % count($items)];
    }
}

if (!function_exists('ac3_lite_resolve_spintax')) {
    function ac3_lite_resolve_spintax($text, $seed = '') {
        $text = (string)$text;
        if ($text === '' || strpos($text, '|') === false) return $text;

        $pattern = '/\{([^{}]*\|[^{}]*)\}/u';
        $guard = 0;
        while ($guard < 20 && preg_match($pattern, $text)) {
            $text = preg_replace_callback($pattern, function($match) use ($seed, $guard) {
                $options = array_values(array_filter(array_map('trim', explode('|', (string)$match[1])), function($value) {
                    return $value !== '';
                }));
                if (!$options) return '';
                return $options[ac3_lite_stable_index((string)$seed . ':' . (string)$guard . ':' . (string)$match[0], count($options))];
            }, $text);
            $guard++;
        }

        return $text;
    }
}

if (!function_exists('ac3_lite_apply_tokens')) {
    function ac3_lite_apply_tokens($text, $tokens, $seed = '') {
        $text = ac3_lite_replace_josa_tokens((string)$text, (array)$tokens, false);
        $text = strtr($text, (array)$tokens);
        $text = ac3_lite_resolve_spintax($text, $seed);
        $text = str_replace(["\r\n", "\r", "\n"], ' ', $text);
        return preg_replace('/[ \t]+/u', ' ', trim($text));
    }
}

if (!function_exists('ac3_lite_trim_title_sep')) {
    function ac3_lite_trim_title_sep($title) {
        $title = preg_replace('/\s+/u', ' ', trim((string)$title));
        $title = preg_replace('/\s*(\||\-|—|–|·|:)\s*$/u', '', $title);
        return trim($title);
    }
}

if (!function_exists('ac3_lite_amount_base_man')) {
    function ac3_lite_amount_base_man($value) {
        $text = trim((string)$value);
        if ($text === '' || !preg_match('/\d/u', $text)) return null;

        if (!preg_match('/\d[\d,]*(?:\.\d+)?/u', $text, $match)) return null;
        $raw_amount = str_replace(',', '', (string)$match[0]);
        if ($raw_amount === '' || !is_numeric($raw_amount)) return null;

        $amount = (float)$raw_amount;
        if ($amount <= 0) return null;
        if (strpos($text, '만') !== false) return $amount;
        if (preg_match('/[₩원,]/u', $text) || $amount >= 1000) {
            return max(0.1, round($amount / 10000, 2));
        }
        return $amount;
    }
}

if (!function_exists('ac3_lite_amount_style')) {
    function ac3_lite_amount_style($value) {
        $text = trim((string)$value);
        if ($text === '') return 'man';
        if (strpos($text, '₩') !== false && strpos($text, '원') !== false) return 'krw_won';
        if (strpos($text, '₩') !== false) return 'krw';
        if (preg_match('/[원,]/u', $text) && strpos($text, '만') === false) return 'won';
        return 'man';
    }
}

if (!function_exists('ac3_lite_format_amount')) {
    function ac3_lite_format_amount($base_man, $style = 'man') {
        $base_man = (float)$base_man;
        if ($base_man <= 0) return '';
        $won = (int)round($base_man * 10000);
        $base_text = rtrim(rtrim(number_format($base_man, 2, '.', ''), '0'), '.');
        if ($style === 'krw_won') return '₩' . number_format($won) . '원';
        if ($style === 'krw') return '₩' . number_format($won);
        if ($style === 'won') return number_format($won) . '원';
        return $base_text . '만원';
    }
}

if (!function_exists('ac3_lite_price_fallback')) {
    function ac3_lite_price_fallback($post_id = 0) {
        return ac3_lite_stable_pick([
            '10만원 대',
            '10만원 ~',
            '10만원부터',
            '100,000원 대',
            '100,000원 ~',
            '100,000원부터',
            '₩100,000 대',
            '₩100,000 ~',
            '₩100,000원부터',
        ], (string)$post_id . ':price:fallback');
    }
}

if (!function_exists('ac3_lite_price_display')) {
    function ac3_lite_price_display($card, $post_id = 0) {
        $price = trim((string)($card['price'] ?? ''));
        if ($price === '') return ac3_lite_price_fallback($post_id);

        $base_man = ac3_lite_amount_base_man($price);
        if ($base_man === null) return $price;
        return ac3_lite_format_amount($base_man, ac3_lite_amount_style($price));
    }
}

if (!function_exists('ac3_lite_tc_display')) {
    function ac3_lite_tc_display($card, $post_id = 0, $price_display = null) {
        $tc = trim((string)($card['tc'] ?? ''));
        if ($tc === '') return '문의';

        $base_man = ac3_lite_amount_base_man($tc);
        if ($base_man === null) return $tc;

        if ($price_display === null) {
            $price_display = ac3_lite_price_display($card, $post_id);
        }
        return ac3_lite_format_amount($base_man, ac3_lite_amount_style($price_display));
    }
}

if (!function_exists('ac3_lite_hours_display')) {
    function ac3_lite_hours_display($card, $post_id = 0) {
        $hours = trim((string)($card['hours'] ?? ''));
        if ($hours !== '') return $hours;

        $seed = (string)$post_id . ':hours:fallback';
        $open = 8 + ac3_lite_stable_index($seed . ':open', 3);
        $close = 6 + ac3_lite_stable_index($seed . ':close', 3);
        if (ac3_lite_stable_index($seed . ':style', 2) === 0) {
            $pair = ac3_lite_stable_pick([
                ['오후', '오전'],
                ['오후', '아침'],
                ['저녁', '오전'],
                ['저녁', '아침'],
            ], $seed . ':prefix-pair');
            $open_prefix = $pair[0] ?? '오후';
            $close_prefix = $pair[1] ?? '오전';
            return $open_prefix . ' ' . $open . '시 ~ ' . $close_prefix . ' ' . $close . '시';
        }
        return sprintf('%02d:00 ~ %02d:00', $open + 12, $close);
    }
}

if (!function_exists('ac3_lite_addr_display')) {
    function ac3_lite_addr_display($card, $post_id = 0) {
        $addr = trim((string)($card['addr'] ?? ''));
        if ($addr !== '') return $addr;

        $area = ac3_lite_pick_area($post_id);
        if ($area === '') $area = ac3_lite_intro_title($post_id);
        if ($area === '') $area = '지역';
        return $area . ' 일대';
    }
}

if (!function_exists('ac3_lite_price_tc_text')) {
    function ac3_lite_price_tc_text($card, $post_id = 0) {
        $parts = [];
        $price = ac3_lite_price_display($card, $post_id);
        $tc = ac3_lite_tc_display($card, $post_id, $price);
        if ($price !== '') $parts[] = '주대 ' . $price;
        if ($tc !== '') $parts[] = 'TC ' . $tc;
        return $parts ? implode(' / ', $parts) : '주대와 TC';
    }
}

if (!function_exists('ac3_lite_seo_tokens')) {
    function ac3_lite_seo_tokens($post_id) {
        $post_id = (int)$post_id;
        $card = ac3_lite_first_card($post_id);
        $area = ac3_lite_pick_area($post_id);
        if ($area === '') $area = ac3_lite_intro_title($post_id);
        $date = function_exists('get_the_modified_date') ? get_the_modified_date('y년 n월', $post_id) : '';
        if ($date === '') $date = function_exists('wp_date') ? wp_date('y년 n월') : date('y년 n월');

        $tokens = [
            '{지역}' => $area !== '' ? $area : '지역',
            '{키워드}' => $area !== '' ? $area . '호빠' : '호빠',
            '{날짜}' => $date,
            '{주대}' => ac3_lite_price_display($card, $post_id),
            '{티씨}' => ac3_lite_tc_display($card, $post_id),
            '{주대티씨}' => ac3_lite_price_tc_text($card, $post_id),
            '{업소명}' => trim((string)($card['name'] ?? '')),
            '{번호}' => ac3_lite_format_phone((string)($card['phone'] ?? '')),
            '{주소}' => ac3_lite_addr_display($card, $post_id),
            '{영업시간}' => ac3_lite_hours_display($card, $post_id),
        ];

        return $tokens;
    }
}

if (!function_exists('ac3_lite_auto_seo_pools')) {
    function ac3_lite_auto_seo_pools() {
        return [
            'title' => [
                '{지역}호빠 {24시간|당일 진행|실시간|지금|바로|빠른|가장 빠른} {예약|문의|상담}',
                '{지역}호빠 {당일|실시간|지금 당장|바로} {초이스 가능|예약 가능|초이스 진행}',
                '{지역}호빠 {바가지 없는 곳|내상 없는 곳|내상 제로 업소|투명한 정찰제} {추천|예약}',
                '{지역}호빠 {가장 빠른|실시간 대기 없는} {예약|맞춤 매칭|진행 가능}',
                '{지역}호빠 {추천|예약 문의|당일 예약} - {수질|사이즈} 검증된 {선수|에이스|라인업} {총집합|항시 대기|초이스 가능}',
                '{지역}호빠 {완벽한|밀착|VIP} 케어 & 만족도 {1등|최상|200% 보장}',
                '{지역}호빠 {눈탱이 없는|바가지 없는|내상 없는|내상 제로|투명한 정찰제|재방문 1위} {업소|호스트바}',
                '{지역}호빠 {단골들이 추천하는|후기가 증명하는|실패 없는} {내상 제로 업소|가성비 최고 업소|가심비 최고 업소} - {당일 예약|실시간 안내}',
                '{지역}호빠 {검증된|확실한|에이스급|최상급|압도적} {선수|라인업|뉴페이스} {실시간 확인|바로 초이스|총집합|대기 중|풀출근|무한 초이스|항시 대기}',
                '{지역}호빠 {수질 관리 1등|에이스 출근율 1등|매일 새로운|퀄리티 확실한} | {라인업 빵빵한|뉴페이스 가득한} {초이스 맛집|무한 초이스|맞춤형 매칭}',
                '{지역}호빠 {추천|예약 문의|방문 예약} & {최정예|검증된|퀄리티 높은} {에이스 라인업|직원 출근 현황|선수 리스트}',
                '{지역}호빠 {밀착 케어|완벽한 케어|프리미엄 케어|추천|24시간 예약|실시간 예약} & {재방문|고객 만족|만족도} {1위|1등|200%|보장}',
            ],
            'description' => [
                '{지역}호빠를 {지금 바로|대기 없이|가장 빠르게} 이용하고 싶다면 {24시간 실시간 예약|당일 맞춤 상담|빠른 방문 상담}으로 안내합니다. {수질 검증된 에이스|출근 현황이 확실한 라인업}과 현재 룸 조건을 먼저 확인해 드립니다. {상담 문의|문의만 하셔도} 환영합니다.',
                '{지역}호빠 {압도적인 사이즈|수질 관리 1등|최정예 라인업}을 원하신다면 방문 전 룸 현황부터 확인하세요. {매일 출근하는 뉴페이스|검증된 에이스 풀출근}과 {내상 없는 확실한 케어|VIP급 밀착 에스코트}로 만족도 높은 시간을 준비해 드립니다.',
                '{단골이 추천하는|재방문율 1위|거품을 쫙 뺀} {지역}호빠에서 {완벽한 힐링|프리미엄 타임|스트레스 없는 최고의 밤}을 경험하세요. {A부터 Z까지 완벽한 케어|입장부터 마무리까지 밀착 케어|처음부터 끝까지 완벽한 대우|완벽한 하루}로 편안하게 모시겠습니다. {당일 예약|방문 상담} 언제든 가능합니다.',
                '{생일 파티나 각종 모임 때|조용하고 편안한 혼술|스트레스 제대로 풀고 싶은 날} {지역}호빠가 {맞춤형 룸 세팅|최고의 분위기|확실한 서비스}로 보답합니다. {원하는 스타일 맞춤 매칭|무한 초이스 진행}으로 {실패 없는 밤|내상 제로의 만족감}을 선사합니다. 늦기 전에 {가장 빠른 예약|실시간 문의} 남겨주세요.',
                '{지역}호빠 방문, 더 이상 고민하지 마세요. {거품 없는 정찰제 주대|내상 없는 확실한 케어|단골들이 인정하는 서비스}로 모십니다. {혼술부터 단체까지|조용한 룸부터 신나는 파티까지} 맞춤형 세팅 완료. 지금 바로 {실시간 출근 현황|예약 가능 룸}을 확인해보세요.',
                '{오늘 밤|오늘} {스트레스를 날리고 싶다면|피날레를 제대로 만들고 싶다면} {지역}호빠의 {프리미엄 라인업|에이스 초이스|맞춤형 초이스}를 먼저 확인하세요. {투명한 TC와 정직한 주대|숨겨진 추가 비용 없는 조건|가성비와 퀄리티를 함께 챙긴 기준}으로 안내합니다. {실시간 예약|빠른 픽업|VIP 상담} 24시간 환영합니다.',
                '{지역}호빠 처음이신가요? {혼술러 맞춤 세팅|부담 없는 첫 방문|친절한 맞춤 상담}으로 편안하게 모십니다. {입장부터 마무리까지|초이스부터 결제까지} 확실하게 케어해 드립니다. {현재 대기 없는 룸|오늘의 에이스 현황|투명한 가격표} 방문 전에 미리 확인하고 예약하세요!',
            ],
            'h1' => [
                '{지역}호빠 {24시|실시간|연중무휴} 예약 {가능|환영}',
                '{지역}호빠 {고객 만족도|단골 추천|재방문율} {1위|1등} {업소|호스트바}',
                '{지역}호빠 {에이스|선수|뉴페이스} {풀출근|항시 대기|총집합}',
                '{지역}호빠 {수질|사이즈} {검증된 곳|최상급 업소|검증 완료}',
                '{지역}호빠 {압도적 퀄리티|수질 관리 1위} & {초이스 안내|예약 문의}',
                '{지역}호빠 {당일 예약|실시간 룸 현황|빠른 입장} {안내|문의|상담}',
                '{지역}호빠 {대기 없는|가장 빠른|웨이팅 없는} {진행|예약 진행|초이스}',
            ],
        ];
    }
}

if (!function_exists('ac3_lite_auto_seo')) {
    function ac3_lite_auto_seo($post_id) {
        $post_id = (int)$post_id;
        if ($post_id <= 0) return ['title' => '', 'description' => '', 'h1' => ''];

        $pools = ac3_lite_auto_seo_pools();

        $tokens = ac3_lite_seo_tokens($post_id);
        $seed = (string)$post_id . ':seo';
        $title_template = ac3_lite_mod_pick($pools['title'] ?? [], $post_id);
        $description_template = ac3_lite_mod_pick($pools['description'] ?? [], $post_id);
        $h1_template = ac3_lite_mod_pick($pools['h1'] ?? [], $post_id);
        $title = ac3_lite_trim_title_sep(ac3_lite_apply_tokens($title_template, $tokens, $seed . ':title'));
        $description = ac3_lite_apply_tokens($description_template, $tokens, $seed . ':description');
        $h1 = ac3_lite_apply_tokens($h1_template, $tokens, $seed . ':h1');
        $manual = ac3_lite_card_seo($post_id);
        return [
            'title' => ($manual['title'] ?? '') !== '' ? $manual['title'] : $title,
            'description' => ($manual['description'] ?? '') !== '' ? $manual['description'] : $description,
            'h1' => ($manual['h1'] ?? '') !== '' ? $manual['h1'] : ($h1 !== '' ? $h1 : ac3_lite_intro_title($post_id)),
        ];
    }
}

if (!function_exists('ac3_lite_auto_copy_pools')) {
    function ac3_lite_auto_copy_pools() {
        return [
            'intro' => [
                'shop' => [
                    '{지역} 호빠 {실시간 룸 현황|당일 예약 현황|오늘의 룸 상황}과 {에이스 매칭|맞춤 초이스|프리미엄 매칭}을 동시에 확인하세요. 지금 {지역}에서 {당일 출근 현황|현재 룸 컨디션|초이스 가능 여부}이 궁금하시다면 {발품 팔지 마시고|힘들게 찾지 마시고|여기저기 묻지 마시고} 문의 남겨주세요. 현재 고객님 위치와 원하시는 취향을 말씀해 주시면, 오늘 가능한 조건으로 대기 없이 {상담을 이어갑니다|예약 흐름을 잡아드립니다|방문 준비를 도와드립니다}.',
                    '{지역} 호빠는 {바가지 없는|투명한|거품 뺀} 정찰제 맞춤 안내가 중요합니다. {관광지 특유의|타 지역에서 오셨을 때 걱정되는|초보자가 겪기 쉬운} 바가지 요금이나 숨겨진 추가 비용이 걱정되신다면, 방문 전 {주대|TC|서비스 기준}을 먼저 확인해 드립니다. 인원수와 방문 희망 시간만 알려주시면 {오늘 가능한 조건|현재 룸 상황|이용 기준}에 맞춰 세팅해 드립니다.',
                    '{지역} 호빠는 {혼술부터 단체까지|1인 방문부터 회식까지|소규모 모임부터 단체 자리까지} 상황에 맞춘 완벽한 세팅이 핵심입니다. {혼자 오셔도|1인 방문이셔도|가볍게 들르셔도}, {여럿이 오셔도|단체 모임이셔도|회식 자리로 오셔도} 현재 조건에 맞는 룸과 초이스 흐름을 확인합니다. {지역}에서 지금 {대기 없이 바로|빠르게|기다림 없이} 상담 가능한 주대와 시스템을 실시간으로 안내해 드립니다.',
                    '{지역} 호빠는 {실패 없는|내상 없는|후회 없는} 검증 라인업과 {투명한 견적이|확실한 정찰제 안내가|깔끔한 조건 확인이} 먼저입니다. 오늘 {지역}에서 {완성도 높은|사이즈 확실한|만족도 높은} 시간을 원하신다면 {발품 팔 필요 없이|여기저기 헤맬 필요 없이|조건 때문에 망설일 필요 없이} 문의 한 번으로 확인하세요. 현재 {대기 없이 입장 가능한|바로 초이스 볼 수 있는|당일 상담 가능한} 조건을 기준으로 {맞춤 안내해 드립니다|방문 흐름을 잡아드립니다|필요한 내용을 정리해 드립니다}.',
                    '{지역} 호빠는 {거품을 쏙 뺀|투명하게 공개하는|조건을 확실히 정리하는} 맞춤 상담으로 시작하면 훨씬 편합니다. 처음 방문하시거나 {타 지역에서 오신|관광 오신|낯선 지역에서 찾으시는} 분들도 단골처럼 모실 수 있도록, 현재 룸 상황과 이용 조건을 확인해 오늘 고객님의 모임 성격에 맞춰 안내해 드립니다.',
                    '{지역} 호빠는 {수질 검증이|라인업 확인이|당일 초이스 체크가} 완료된 조건을 기준으로 {지금 바로|대기 없이|빠르게} 움직이는 것이 좋습니다. 방문 전 조건이 {궁금하시다면|망설여지신다면|헷갈리신다면} 먼저 문의주세요. {날짜} 기준 현재 {에이스 출근 현황|룸 컨디션|TC 기준}을 확인해, {확실한|오늘 맞는|이용 가능한} 라인업과 예약 흐름을 안내해 드립니다.',
                    '{실시간|당일|오늘 기준} {지역} 호빠 룸 현황과 {1:1 맞춤|프라이빗|취향별} 상담을 한 번에 안내해 드립니다. {혼자 오셔도|여럿이 오셔도|처음 방문하셔도} 고객님의 취향에 맞는 {최적의|완성도 높은|만족도 높은} 초이스 흐름을 {도와드립니다|준비합니다|빠르게 잡아드립니다}. 현재 이용 가능한 룸과 조건을 실시간으로 확인해 드립니다.',
                    '{지역} 호빠 방문 전 {내상 없는|실패 없는|후회 없는} 밤을 원하신다면 조건 확인이 먼저입니다. {불확실한 정보로|막연한 후기만 보고|검증되지 않은 말만 믿고} 시간 낭비하지 마세요. {날짜} 기준 {룸 컨디션|에이스 출근 현황|예약 가능 여부}을 {거짓 없이|투명하게|있는 그대로} 확인해 드립니다.',
                    '{지역}호빠 당일 분위기와 룸 상황은 시간대마다 달라질 수 있습니다. 방문 문의가 많은 시간대에도 {걱정하실 필요 없습니다|초이스는 멈추지 않습니다|조건 확인은 가능합니다}. 고객님이 원하시는 스타일과 분위기를 말씀해 주시면, 현재 상담 가능한 조건을 기준으로 다이렉트 안내를 도와드립니다.',
                    '{지역} 호빠 1:1 맞춤 카톡 실시간 상담은 24시간 편하게 이용하실 수 있습니다. {지역} 호빠 방문을 준비 중이라면 언제든 톡 남겨주세요. 현재 {오늘 초이스 가능 여부|대기 없이 입장 가능한 룸 현황|투명한 주대 견적}을 빠르게 확인해, 필요한 내용을 {1분 안에|짧은 상담으로|바로} 정리해 드립니다.',
                ],
                'dispatch' => [
                    '{지역} 출장호빠는 {계신 곳으로 직접 찾아가는|빠르고 확실하게 도착하는|프라이빗하게 이용하는} 에이스 매칭으로 더 편하게 이용하실 수 있습니다. 지금 {지역}에서 {사이즈 좋고|수질이 확실하고|마인드 좋은} 에이스를 원하시는 장소에서 만나보세요. 번거롭게 이동하실 필요 없습니다. 현재 고객님이 계신 위치와 원하시는 취향만 말씀해 주시면, 가능한 라인업으로 대기 없이 즉시 {출발합니다|배차해 드립니다|안내해 드립니다}.',
                    '{지역} 출장호빠는 {바가지 없는|투명한|이동 없는} 출장 맞춤 안내가 중요합니다. 어디로 가야 할지 고민되신다면 계신 위치와 시간에 맞춰 현재 가능한 출장 조건을 먼저 확인합니다. 인원수와 계신 곳의 위치만 알려주시면 {합리적인|빠른|만족스러운} 매칭으로 세팅해 드립니다.',
                    '{혼자서도|일행과 함께라도|프라이빗하게도} 편안한 {지역} 출장 완벽 세팅을 도와드립니다. 직접 방문하기 부담스러우신가요? 호텔, 모텔, 자택 등 프라이빗한 공간만 있다면 어디든 찾아갑니다. {지역}에서 현재 즉시 출발 가능한 {수질 검증 완료|라인업 확인 완료|피드백 좋은} 에이스들을 실시간으로 확인하고 다이렉트로 연결해 드립니다.',
                    '{지역} 전 지역 {총알 배차가|신속 방문이|빠른 이동이} 가능한 출장호빠 라인업을 바로 확인해 보세요. {직접 방문하기 귀찮으실 때|프라이빗한 공간에서 즐기고 싶으실 때|이동 없이 편하게 부르고 싶으실 때}, {계신 곳으로 찾아가는|고객님 위치로 방문하는|원하시는 장소로 이동하는} {지역} 출장호빠를 이용해 보세요. 현재 {즉시 출발|바로 배차|대기 없이 이동} 가능한 {수질 검증된|최상위급|사이즈 확실한} 에이스를 대기 없이 안내해 드립니다.',
                    '{지역} {프라이빗 매칭|1:1 맞춤 출장|취향별 출장 상담}은 내상 없는 완벽한 세팅이 핵심입니다. 오늘따라 {나가기 번거롭다면|편안한 곳에서 즐기고 싶다면|조용한 공간에서 만나고 싶다면} 언제든 문의주세요. 고객님의 취향과 예산을 말씀해 주시면, 현재 가능한 매니저 기준으로 {계신 곳 앞까지|신속하게|빠른 동선으로} 모시겠습니다.',
                    '{지역} 전 지역 {빠른 배차로|신속 출발로|즉시 이동으로} 프라이빗하게 즐기세요. {직접 방문하기 번거로우실 때|이동하기 귀찮으실 때|편하게 부르고 싶으실 때} 언제든 편하게 불러주세요. {사이즈 좋고|수질 확실하고|마인드 좋은} 에이스들을 고객님이 계신 곳으로 {대기 없이|즉시|빠르게} 보내드립니다.',
                    '{내상 없는|실패 없는|후회 없는} {지역} 출장 {맞춤 매칭|호빠|프라이빗 호출}을 원하신다면 검증된 라인업을 먼저 확인하세요. 불확실한 정보로 {돈 낭비|시간 낭비|감정 소모}하지 않도록 {날짜} 기준 현재 가능한 라인업과 도착 시간을 {가장 빠르게|신속하게|딜레이 없이} 안내해 드립니다.',
                    '{혼자서도|여럿이서도|처음 이용하셔도} 편안한 {지역} 출장 이용 안내를 도와드립니다. 누구의 눈치도 볼 필요 없는 {프라이빗한|안전한|편안한} 공간에서 최고의 시간을 보내세요. 원하시는 취향과 스타일을 말씀해 주시면 현재 {즉시 출발 가능한|대기 중인|빠르게 이동 가능한} 라인업을 확인해 드립니다.',
                    '오늘 밤을 책임질 {지역} 출장 {VIP|프리미엄|에이스} 라인업을 실시간으로 확인해 보세요. 매일 달라지는 출근 상황 속에서도 {퀄리티만큼은|사이즈만큼은|마인드만큼은} 절대 타협하지 않습니다. 지금 바로 계신 곳 기준으로 프로필과 배차 가능 여부를 확인해 드립니다.',
                ],
            ],
            'final' => [
                'shop' => [
                    '오늘 {지역} 호빠 방문을 고민 중이라면 {주저 말고|망설이지 말고|편하게} 문의해 주세요. {내상 제로의|내상 없는|실패 없는} {확실한 사이즈|완벽한 케어|검증된 라인업}로 {잊지 못할|기억에 남는|최고의} {밤|하루|시간}을 {만들어 드리겠습니다|약속드립니다}.',
                    '고객님의 {소중한 발걸음|소중한 돈과 시간|귀한 시간}이 {낭비되지 않도록|아깝지 않도록|헛되지 않도록}, 방문 전 오늘 {가게 상황|에이스 출근 현황|가능한 조건}을 {가감 없이|솔직하게|투명하게} {말씀해|안내해|브리핑해} 드립니다. 지금 바로 문의해 보세요.',
                    '{지역}에서 {최고의 만족을|완벽한 힐링을|후회 없는 시간을} 선사해 드릴 것을 자신 있게 약속드립니다. {오늘 밤만큼은|오늘 하루는|이곳에서만큼은} 고객님이 {가장 빛나는|최고의 대우를 받는|우리 가게의} 주인공이 되실 차례입니다.',
                    '{지역} 호빠는 {처음부터 끝까지|입장부터 마무리까지|상담부터 귀가까지} 책임지는 {1:1 케어|밀착케어|마인드}가 {중요합니다|핵심입니다}. {들어오실 때부터 나가실 때까지|초이스에 만족하실 때까지|입장부터 결제까지} 흐름을 놓치지 않겠습니다.',
                    '고객님이 {만족하고 귀가하실 때까지|오늘 자리를 완벽하게 끝내실 때까지|불편함 없이 마무리하실 때까지} 담당 실장이 {철저히|확실하게|끝까지} {모십니다|케어해 드립니다|책임집니다}. {지역} 최고의 퀄리티와 마인드를 직접 경험해 보세요.',
                    '방문 전, {주대와 TC|정확한 견적|현재 웨이팅 여부|서비스 혜택}이 궁금하시다면 {언제든|부담 없이|가볍게|편하게} 물어봐 주세요. {거품 없는|바가지 없는|투명한} 정찰제로 고객님의 {소중한 시간|술자리}를 {확실히|완벽하게} {챙겨드립니다|서포트합니다}.',
                    '{인터넷 후기만으로는|온라인 정보만으로는|단순한 광고 글만 봐서는} {지역} 호빠의 진짜 {사이즈|수질}을 알기 어렵습니다. 지금 연락 주시면 {포장 없이|거짓 없이|과장 없이} 현재 {초이스 가능한|대기 중인|출근을 마친} {에이스 라인업|선수 라인업}을 있는 그대로 솔직하게 {말씀해|브리핑해} 드립니다.',
                    '{혼자 오셔도|단체로 오셔도|어떤 모임 자리로 방문하셔도} {지역} 호빠 최고의 {대우|VIP}로 모시겠습니다. {가장 빠른|대기 없는|원활한} 진행을 위해 {인원|계신 곳}과 {원하는 분위기|방문 시간}만 알려주시면 완벽하게 {준비해 두겠습니다|세팅해 두겠습니다}.',
                    '더 이상 {불확실한 정보로|막연한 기대감에|검증 안 된 곳에서} 소중한 {시간을|감정을} 낭비하지 마세요. {지역}에서 {가장 확실한|가장 핫한|재방문율 1위인|입소문이 자자한} 퀄리티와 밀착 케어로 {스트레스 없는|최고의|기분 좋은} {술자리|자리}를 만들어 드리겠습니다.',
                    '오늘 {지역}에서의 술자리가 {가장 즐거운 추억이|성공적인 피날레가|완벽한 하루가} 될 수 있도록 돕겠습니다. 방문 전 편하게 \'{지금|오늘} {선수 사이즈|수질|사이즈} {어떤가요?|어때요?}\'라고 물어봐 주시면, {가장 객관적인|가장 솔직한|정확한} 팩트만 전달해 드리겠습니다.',
                ],
                'dispatch' => [
                    '{지금|오늘} {지역}에서 {재밌는 시간을 보내고 싶으신가요?|호스트바를 찾고 계신가요?|놀 계획이신가요?} {주저 말고|망설이지 말고|편하게} {연락 한 번|문의|전화 한 통|문의 한 번}해 주세요. {계신 곳까지 가장 빠르게|대기 없이 신속하게|정확한 시간에 맞춰} 찾아가는 {출장호빠|확실한 라인업}으로 {잊지 못할|기억에 남는|스트레스 없는} 시간을 약속드립니다.',
                    '고객님의 {소중한 돈과 시간이|귀한 발걸음 대신 선택한 출장이|소중한 시간이} {낭비되지 않도록|아깝지 않도록|헛되지 않도록}, 부르기 전 {지금 바로|지금 즉시} {출발 가능한|이동할 수 있는|계신 곳으로 갈 수 있는} {에이스|선수} {현황|라인업}을 {솔직하게|투명하게|가감 없이} {말씀|브리핑해} 드립니다.',
                    '누구의 눈치도 볼 필요 없는 {안전한|프라이빗한|편안한} 공간에서 {최고의 만족을|완벽한 힐링을|즐거운 시간을} {배송해|선사해|안겨} 드릴 것을 약속드립니다. {고객님이 계신 곳이 어디든|원하시는 장소에서} {지역} 최고의 {선수|에이스|라인업}과 {함께 하실 수 있습니다|시간을 보낼 수 있습니다}.',
                    '불러주신 곳에서 {불편함 없이 마무리하실 때까지|오늘 자리를 완벽하게 즐기실 때까지|최고의 만족을 느끼실 때까지} {일 잘하는|마인드 좋은|비주얼 좋은} {에이스|직원|선수}들이 {끝까지|확실하게|철저히} {모십니다|케어해 드립니다|책임집니다}. {지역} 출장만의 {서비스|퀄리티}를 직접 경험해 보세요.',
                    '부르기 전 {이동 소요 시간|실시간 출근 현황}이 궁금하시다면 {언제든|부담 없이|편하게} 물어봐 주세요. 고객님의 {소중한 휴식을|프라이빗한 자리를|밤을} 완벽하게 {맞춰|세팅해} 드립니다.',
                    '{과장된 광고나|온라인의 뻔한 정보나|거짓된 후기만으로는} 실제 도착할 직원의 수준을 보장받을 수 없습니다. 지금 연락 주시면 {포장 없이|거짓 없이|팩트로만} {바로|즉시} {이동|출발} {할 수 있는|가능한} {에이스들의 사이즈와 마인드를|선수 현황을} 있는 그대로 안내해 드립니다.',
                    '{노래방이든, 가라오케든, 파티룸이든|노래방이든, 일반 술집이든, 프라이빗 룸이든} {계신|원하시는} {곳|장소}로 {지역} 최고의 선수들을 {데리고 갑니다|배달해 드립니다}. {가장 빠른|딜레이 없는|신속정확한} {이동|배차}를 위해 현재 계신 위치와 원하시는 {이상형|스타일}만 말씀해 주세요.',
                    '더 이상 {시간 안 지키는 곳에서|사진과 다른 곳에서|마인드 안 좋은 곳에서} {상처 받고|내상 입고} 소중한 감정을 낭비하지 마세요. {지역}에서 {가장 규모가 큰|신용도 1위인|평이 좋은} 박스에서 {스트레스 없는|기분 좋은|완벽한} 만남을 {보장해|매칭해} 드립니다.',
                    '{지금|오늘} 고객님이 계신 곳이 {가장 즐거운 장소|최고의 힐링 공간|완벽한 술자리}가 될 수 있도록 {만들겠습니다|돕겠습니다|책임지겠습니다}. 부르기 전 편하게 \'{여기서|지금} 부르면 {몇 분 걸려요?|얼마나 걸려요?}\'라고 {말씀해 주세요|물어봐 주시면,|물어봐 주세요}. {1분 안에|가장 객관적인|거짓 없는|정확한} 도착 시간을 바로 안내해 드리겠습니다.',
                ],
            ],
        ];
    }
}

if (!function_exists('ac3_lite_auto_copy')) {
    function ac3_lite_auto_copy($type, $mode_key, $post_id, $fallback = '') {
        $pools = ac3_lite_auto_copy_pools();
        $mode = $mode_key === 'dispatch' ? 'dispatch' : 'shop';
        $template = ac3_lite_mod_pick($pools[$type][$mode] ?? [], $post_id);
        if (trim((string)$template) === '') return trim((string)$fallback);
        return ac3_lite_apply_tokens($template, ac3_lite_seo_tokens($post_id), (string)$post_id . ':copy:' . $type . ':' . $mode);
    }
}

if (!function_exists('ac3_lite_badge_label_pools')) {
    function ac3_lite_badge_label_pools() {
        return [
            'dispatch' => [
                ['어디든 출발', '즉시 출발', '빠른 이동', '총알 출장'],
                ['사이즈 보장', '최고 사이즈', '에이스 출근', '수질 검증'],
                ['투명한 TC', '거품 뺀 견적', '정찰제 보장'],
                ['실시간 예약', '24시간 문의', '당일 예약', '계신곳 바로'],
            ],
            'shop' => [
                ['최저가 주대', '정찰제 보장', '거품 뺀 견적', '투명한 정찰제'],
                ['최고 사이즈', '사이즈 보장', '에이스 출근', '수질 좋음'],
                ['무한 초이스', '즉시 초이스', 'VIP 대우', '1:1 케어'],
                ['24시간 문의', '실시간 문의', '당일 예약', '대기 없이 입장'],
            ],
        ];
    }
}

if (!function_exists('ac3_lite_badges')) {
    function ac3_lite_badges($mode_key, $post_id) {
        $pools = ac3_lite_badge_label_pools();
        $mode = $mode_key === 'dispatch' ? 'dispatch' : 'shop';
        $tokens = ac3_lite_seo_tokens($post_id);
        $badges = [];

        foreach (($pools[$mode] ?? []) as $index => $group) {
            $template = ac3_lite_stable_pick($group, (string)$post_id . ':badge:' . $mode . ':' . (string)$index);
            $badge = ac3_lite_apply_tokens($template, $tokens, (string)$post_id . ':badge-label:' . $mode . ':' . (string)$index);
            if ($badge !== '') $badges[] = $badge;
        }

        return $badges;
    }
}

if (!function_exists('ac3_lite_summary_card_pools')) {
    function ac3_lite_summary_card_pools() {
        return [
            'dispatch' => [
                [
                    ['🚗', '{출장 전문|출장 상담|출장 가능}', '{현재 위치 기준 배차 확인|계신 곳까지 빠른 이동 안내|당일 출장 가능 여부 확인}'],
                    ['💎', '{투명한 TC|정찰제 상담|거품 없는 조건}', '{호출 전 TC 기준 안내|추가 비용 없는 조건 상담|예산에 맞춘 견적 확인}'],
                    ['⚡', '{빠른 이동|실시간 배차|즉시 상담}', '{대기 없는 출발 가능 확인|가장 빠른 이동 동선 안내|현재 가능 라인업 상담}'],
                ],
                [
                    ['📍', '{위치 기반 안내|현재 위치 상담|주변 배차 확인}', '{가까운 라인업 즉시 확인|현재 위치 기준 이동 상담|근처 배차 가능 여부 확인}'],
                    ['👑', '{에이스 대기|라인업 확인|수질 체크}', '{당일 가능 에이스 확인|원하는 스타일 맞춤 상담|출발 가능한 라인업 체크}'],
                    ['🔒', '{프라이빗 호출|비밀 상담|안심 상담}', '{안심 가능한 비공개 상담|프라이빗 공간 맞춤 안내|처음 호출도 편하게 안내}'],
                ],
                [
                    ['🚀', '{당일 출장|빠른 호출|즉시 출장}', '{지금 가능한 배차 확인|대기 시간 줄인 빠른 연결|원하는 시간대 출발 상담}'],
                    ['💬', '{조건 확인|TC 문의|견적 상담}', '{호출 전 조건 한 번에 확인|TC와 이동 조건 동시 안내|상황에 맞춘 견적 상담}'],
                    ['✨', '{현장 맞춤|공간 맞춤|취향 맞춤}', '{이용 공간에 맞춘 안내|원하는 분위기 맞춤 상담|계신 장소 기준 가능 확인}'],
                ],
            ],
            'shop' => [
                [
                    ['💎', '{합리적 가격|정찰제 안내|투명한 견적}', '{방문 전 주대 기준 확인|추가 비용 없는 조건 상담|예산에 맞춘 견적 안내}'],
                    ['👑', '{에이스 확인|라인업 상담|초이스 체크}', '{당일 초이스 라인업 확인|원하는 스타일 맞춤 상담|출근 라인업 실시간 안내}'],
                    ['🔒', '{안심 예약|프라이빗 상담|예약제 케어}', '{대기 없는 입장 흐름 안내|방문 전 룸 상황 확인|처음 방문도 편하게 안내}'],
                ],
                [
                    ['💸', '{투명한 견적|거품 뺀 조건|정찰제 기준}', '{방문 전 가격 기준 확인|주대와 TC 조건 동시 안내|예산별 맞춤 견적 상담}'],
                    ['⭐', '{초이스 확인|라인업 상담|에이스 체크}', '{오늘 출근 라인업 확인|원하는 분위기 맞춤 상담|당일 초이스 가능 여부 체크}'],
                    ['📞', '{당일 예약|실시간 문의|빠른 상담}', '{지금 가능한 예약 흐름 안내|대기 없는 방문 가능 확인|희망 시간 기준 룸 체크}'],
                ],
                [
                    ['🧊', '{정찰제 체크|조건 확인|가격 기준 확인}', '{주대 기준 먼저 확인|헷갈리는 조건 깔끔히 안내|방문 전 이용 조건 상담}'],
                    ['👔', '{검증 라인|추천 업소|선별 업소}', '{검증된 업소 조건 확인|상황에 맞는 매장 추천|방문 목적별 맞춤 안내}'],
                    ['⚡', '{빠른 상담|방문 전 체크|실시간 확인}', '{룸 대기 여부 빠르게 확인|출발 전 예약 상황 체크|당일 입장 가능 여부 안내}'],
                ],
            ],
        ];
    }
}

if (!function_exists('ac3_lite_summary_cards')) {
    function ac3_lite_summary_cards($mode_key, $post_id) {
        $pools = ac3_lite_summary_card_pools();
        $mode = $mode_key === 'dispatch' ? 'dispatch' : 'shop';
        $set = ac3_lite_mod_pick($pools[$mode] ?? [], $post_id);
        if (!$set) return [];

        $tokens = ac3_lite_seo_tokens($post_id);
        $cards = [];
        foreach ((array)$set as $index => $card) {
            $icon = trim((string)($card[0] ?? ''));
            $title = ac3_lite_apply_tokens($card[1] ?? '', $tokens, (string)$post_id . ':summary:' . $mode . ':' . (string)$index . ':title');
            $text = ac3_lite_apply_tokens($card[2] ?? '', $tokens, (string)$post_id . ':summary:' . $mode . ':' . (string)$index . ':text');
            if ($title === '' && $text === '') continue;
            $cards[] = [
                'title' => trim($icon . ' ' . $title),
                'text' => $text,
            ];
        }

        return $cards;
    }
}

if (!function_exists('ac3_lite_intro_mode_key')) {
    function ac3_lite_intro_mode_key($card, $post_id = 0) {
        $mode = ac3_lite_clean_text($card['mode'] ?? '');
        if (preg_match('/출장/u', $mode)) return 'dispatch';
        $post_id = (int)$post_id;
        if ($post_id > 0 && preg_match('/출장/u', ac3_lite_intro_title($post_id))) return 'dispatch';
        return 'shop';
    }
}

if (!function_exists('ac3_lite_intro_title')) {
    function ac3_lite_intro_title($post_id) {
        $title = ac3_lite_clean_text(get_the_title((int)$post_id));
        $title = preg_replace('/\s*[–—-]\s*Elementor\s*$/u', '', $title);
        return preg_replace('/\s+/u', ' ', trim($title));
    }
}

if (!function_exists('ac3_lite_intro_area')) {
    function ac3_lite_intro_area($post_id, $title, $atts = []) {
        $area = ac3_lite_clean_text($atts['area'] ?? '');
        if ($area === '') $area = ac3_lite_clean_text(ac3_lite_get_field('ac3_area', $post_id));
        if ($area === '') {
            $area = preg_replace('/\s*(?:출장\s*)?(?:호빠|호스트바).*$/u', '', (string)$title);
            $area = preg_replace('/\s+출장\s*$/u', '', trim($area));
        }
        if ($area === '') $area = ac3_lite_pick_area($post_id);
        return ac3_lite_clean_text($area);
    }
}

if (!function_exists('ac3_lite_render_hero_title')) {
    function ac3_lite_render_hero_title($text) {
        $clean = preg_replace('/\s+/u', ' ', trim((string)$text));
        if ($clean === '') return '';

        $words = preg_split('/\s+/u', $clean);
        $split_at = 1;
        foreach ($words as $index => $word) {
            if (strpos($word, '호빠') !== false || strpos($word, '호스트바') !== false) {
                $split_at = $index + 1;
                break;
            }
        }

        $first = implode(' ', array_slice($words, 0, $split_at));
        $rest = implode(' ', array_slice($words, $split_at));
        if ($rest === '') return '<span class="ac3-title-line">' . esc_html($first) . '</span>';

        $rest_words = preg_split('/\s+/u', $rest);
        if (count($rest_words) >= 2) {
            $tail = array_pop($rest_words);
            $rest_html = '<span class="ac3-accent">' . esc_html(implode(' ', $rest_words)) . '</span> ' . esc_html($tail);
        } else {
            $rest_html = '<span class="ac3-accent">' . esc_html($rest) . '</span>';
        }
        return '<span class="ac3-title-line">' . esc_html($first) . '</span> <span class="ac3-title-line">' . $rest_html . '</span>';
    }
}

if (!function_exists('ac3_lite_intro_data')) {
    function ac3_lite_intro_data($post_id, $atts = []) {
        $post_id = (int)$post_id;
        $atts = is_array($atts) ? $atts : [];
        $card = ac3_lite_first_card($post_id);
        $title = ac3_lite_clean_text($atts['title'] ?? '') ?: ac3_lite_intro_title($post_id);
        $area = ac3_lite_intro_area($post_id, $title, $atts);
        if ($area === '') $area = '지역';

        $mode_key = ac3_lite_intro_mode_key($card, $post_id);
        $shop_name = ac3_lite_clean_text($atts['shop_name'] ?? '') ?: ac3_lite_clean_text($card['name'] ?? '');
        $seo = ac3_lite_auto_seo($post_id);
        $seed = get_post_field('post_name', $post_id);
        if ($seed === '') $seed = $title ?: $area;

        $hero_images = [
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-01.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-02.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-03.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-04.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-05.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-06.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-07.webp',
            'https://allchoice.co.kr/wp-content/uploads/2026/05/premium-lounge-bg-08.webp',
        ];

        if ($mode_key === 'dispatch') {
            $h1 = $shop_name !== ''
                ? $area . ' 출장호빠 ' . $shop_name . ' 즉시 배차 확인'
                : $area . ' 출장호빠 빠른 배차 및 프라이빗 안내';
            $desc = $shop_name !== ''
                ? $shop_name . ' 출장 이용 전 현재 위치와 희망 시간을 알려주세요. 배차 가능 여부와 예상 도착 시간을 먼저 확인해 안정적으로 안내합니다.'
                : $area . ' 출장호빠 이용 전 위치, 시간, 인원수를 먼저 알려주시면 현재 가능한 조건과 TC 기준을 빠르게 안내합니다.';
        } else {
            $h1 = $shop_name !== ''
                ? $area . '호빠 ' . $shop_name . ' 방문 전 확인사항'
                : $area . '호빠 바가지 없는 정찰제 맞춤 추천';
            $desc = $shop_name !== ''
                ? $shop_name . ' 방문 전 주대, 위치, 예약 가능 여부를 먼저 확인하세요. 희망 시간과 인원수를 전달하면 현재 조건에 맞춰 안내받을 수 있습니다.'
                : $area . '호빠를 찾고 계신다면 투명한 주대와 TC, 이동 동선을 먼저 확인하세요. 바가지 없이 합리적인 조건으로 안내합니다.';
        }

        $seo_h1 = ac3_lite_clean_text($seo['h1'] ?? '');
        if ($seo_h1 !== '') $h1 = $seo_h1;
        $desc = ac3_lite_auto_copy('intro', $mode_key, $post_id, $desc);
        $hero_image = ac3_lite_clean_text($atts['hero'] ?? '') ?: ac3_lite_clean_text(ac3_lite_get_field('ac3_hero_image', $post_id));
        if ($hero_image === '') $hero_image = ac3_lite_stable_pick($hero_images, $seed . ':hero-image');

        return [
            'post_id' => $post_id,
            'area' => $area,
            'hero_image' => $hero_image,
            'h1' => $h1,
            'description' => $desc,
            'badges' => ac3_lite_badges($mode_key, $post_id),
            'points' => ac3_lite_summary_cards($mode_key, $post_id),
        ];
    }
}

if (!function_exists('ac3_lite_intro_section')) {
    function ac3_lite_intro_section($data) {
        ob_start();
        ?>
        <section class="ac3-hero ac3-generated-hero" style="--ac3-hero-bg:url('<?php echo esc_url($data['hero_image'] ?? ''); ?>')">
          <div class="ac3-hero-media">
            <div class="ac3-hero-content">
              <div class="ac3-hero-badges">
                <?php foreach ((array)($data['badges'] ?? []) as $badge): ?>
                <span class="ac3-eyebrow"><?php echo ac3_lite_render_icon_label($badge); ?></span>
                <?php endforeach; ?>
              </div>
              <h1 class="ac3-hero-title"><?php echo ac3_lite_render_hero_title($data['h1'] ?? ''); ?></h1>
              <p class="ac3-hero-desc"><?php echo esc_html($data['description'] ?? ''); ?></p>
            </div>
          </div>
          <div class="ac3-hero-points">
            <?php foreach ((array)($data['points'] ?? []) as $point): ?>
            <div class="ac3-point-card"><strong class="ac3-point-title"><?php echo ac3_lite_render_icon_label($point['title'] ?? ''); ?></strong><span class="ac3-point-text"><?php echo esc_html($point['text'] ?? ''); ?></span></div>
            <?php endforeach; ?>
          </div>
        </section>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_page_has_shortcode')) {
    function ac3_lite_page_has_shortcode($post_id = 0) {
        $post_id = $post_id ? (int)$post_id : ac3_lite_current_post_id();
        if (!$post_id) return false;
        $post = get_post($post_id);
        if (!$post) return false;
        $content = (string)($post->post_content ?? '');
        if (strpos($content, 'ac3-root') !== false) return true;
        if ($content !== '' && has_shortcode($content, 'ac3')) return true;
        $elementor = (string)get_post_meta($post_id, '_elementor_data', true);
        return $elementor !== '' && preg_match('/\[ac3(?:\s|\]|\/)/', $elementor);
    }
}

if (!function_exists('ac3_lite_should_apply_seo')) {
    function ac3_lite_should_apply_seo($post_id) {
        $post_id = (int)$post_id;
        if ($post_id <= 0) return false;
        if (function_exists('is_singular') && !is_singular()) return false;
        return ac3_lite_page_has_shortcode($post_id) || !empty(ac3_lite_first_card($post_id));
    }
}

if (!function_exists('ac3_lite_filter_document_title')) {
    function ac3_lite_filter_document_title($title) {
        $post_id = ac3_lite_current_post_id();
        if (!ac3_lite_should_apply_seo($post_id)) return $title;
        $seo = ac3_lite_auto_seo($post_id);
        $next = ac3_lite_trim_title_sep($seo['title'] ?? '');
        return $next !== '' ? $next : $title;
    }
}

if (!function_exists('ac3_lite_filter_document_title_parts')) {
    function ac3_lite_filter_document_title_parts($parts) {
        $post_id = ac3_lite_current_post_id();
        if (!ac3_lite_should_apply_seo($post_id)) return $parts;
        $seo = ac3_lite_auto_seo($post_id);
        $next = ac3_lite_trim_title_sep($seo['title'] ?? '');
        if ($next !== '') $parts['title'] = $next;
        return $parts;
    }
}

if (!function_exists('ac3_lite_filter_meta_description')) {
    function ac3_lite_filter_meta_description($description) {
        $post_id = ac3_lite_current_post_id();
        if (!ac3_lite_should_apply_seo($post_id)) return $description;
        $seo = ac3_lite_auto_seo($post_id);
        $next = ac3_lite_clean_text($seo['description'] ?? '');
        return $next !== '' ? $next : $description;
    }
}

add_filter('pre_get_document_title', 'ac3_lite_filter_document_title', 999);
add_filter('document_title_parts', 'ac3_lite_filter_document_title_parts', 999);
add_filter('rank_math/frontend/title', 'ac3_lite_filter_document_title', 999);
add_filter('rank_math/frontend/description', 'ac3_lite_filter_meta_description', 999);
add_filter('wpseo_title', 'ac3_lite_filter_document_title', 999);
add_filter('wpseo_metadesc', 'ac3_lite_filter_meta_description', 999);

if (!function_exists('ac3_lite_first_content_image_url')) {
    function ac3_lite_first_content_image_url($post_id) {
        $post = get_post((int)$post_id);
        if (!$post) return '';
        $content = (string)($post->post_content ?? '');
        if ($content === '') return '';
        if (!preg_match('/<img\b[^>]*\bsrc=(["\'])(.*?)\1/is', $content, $match)) return '';
        $url = html_entity_decode((string)$match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim($url);
    }
}

if (!function_exists('ac3_lite_image_attachment_id_from_url')) {
    function ac3_lite_image_attachment_id_from_url($url) {
        $url = trim((string)$url);
        if ($url === '' || !function_exists('attachment_url_to_postid')) return 0;
        $id = (int)attachment_url_to_postid($url);
        if ($id <= 0) {
            $clean_url = strtok($url, '?');
            if ($clean_url && $clean_url !== $url) $id = (int)attachment_url_to_postid($clean_url);
        }
        if ($id > 0 && function_exists('wp_attachment_is_image') && !wp_attachment_is_image($id)) return 0;
        return $id > 0 ? $id : 0;
    }
}

if (!function_exists('ac3_lite_maybe_set_featured_image_from_content')) {
    function ac3_lite_maybe_set_featured_image_from_content($post_id = 0) {
        static $done = [];
        $post_id = $post_id ? (int)$post_id : ac3_lite_current_post_id();
        if ($post_id <= 0) return 0;
        if (isset($done[$post_id])) return (int)$done[$post_id];
        $done[$post_id] = 0;
        if (!ac3_lite_should_apply_seo($post_id)) return 0;
        if (function_exists('has_post_thumbnail') && has_post_thumbnail($post_id)) return 0;

        $attachment_id = ac3_lite_image_attachment_id_from_url(ac3_lite_first_content_image_url($post_id));
        if ($attachment_id <= 0) return 0;

        if (function_exists('set_post_thumbnail')) {
            set_post_thumbnail($post_id, $attachment_id);
        } else {
            update_post_meta($post_id, '_thumbnail_id', $attachment_id);
        }
        $done[$post_id] = $attachment_id;
        return $attachment_id;
    }
}

if (!function_exists('ac3_lite_boot_featured_image')) {
    function ac3_lite_boot_featured_image() {
        if (!function_exists('is_singular') || !is_singular()) return;
        ac3_lite_maybe_set_featured_image_from_content((int)get_queried_object_id());
    }
}
add_action('wp', 'ac3_lite_boot_featured_image', 30);

if (!function_exists('ac3_lite_primary_image_url')) {
    function ac3_lite_primary_image_url($post_id) {
        $post_id = (int)$post_id;
        if ($post_id <= 0) return '';
        ac3_lite_maybe_set_featured_image_from_content($post_id);
        if (function_exists('has_post_thumbnail') && has_post_thumbnail($post_id)) {
            $url = (string)get_the_post_thumbnail_url($post_id, 'full');
            if ($url !== '') return set_url_scheme($url, 'https');
        }
        $url = ac3_lite_first_content_image_url($post_id);
        return $url !== '' && function_exists('set_url_scheme') ? set_url_scheme($url, 'https') : $url;
    }
}

if (!function_exists('ac3_lite_default_image_alt')) {
    function ac3_lite_default_image_alt($post_id, $index = 1, $total = 1) {
        $post_id = (int)$post_id;
        $card = ac3_lite_first_card($post_id);
        $title = ac3_lite_intro_title($post_id);
        $area = ac3_lite_intro_area($post_id, $title);
        if ($area === '') $area = ac3_lite_pick_area($post_id);
        if ($area === '') $area = '지역';
        $keyword = preg_match('/호빠/u', $area) ? $area : $area . '호빠';
        $shop = ac3_lite_clean_text($card['name'] ?? '');
        $base = $shop !== '' ? $keyword . ' ' . $shop . ' 이미지' : $keyword . ' 안내 이미지';
        return (int)$total > 1 ? $base . ' ' . (int)$index : $base;
    }
}

if (!function_exists('ac3_lite_alt_is_generic')) {
    function ac3_lite_alt_is_generic($alt) {
        $alt = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags((string)$alt)));
        if ($alt === '') return true;
        return (bool)preg_match('/(?:페이지\s*)?참고\s*이미지|페이지\s*안내\s*이미지|호빠(?:\s+.+?)?\s+(?:안내\s+)?이미지(?:\s+\d+)?$/u', $alt);
    }
}

if (!function_exists('ac3_lite_replace_img_alt_attr')) {
    function ac3_lite_replace_img_alt_attr($tag, $alt) {
        $alt_attr = 'alt="' . esc_attr($alt) . '"';
        if (preg_match('/\salt=(["\']).*?\1/is', $tag)) {
            return preg_replace('/\salt=(["\']).*?\1/is', ' ' . $alt_attr, $tag, 1);
        }
        return preg_replace('/\s*\/?>$/', ' ' . $alt_attr . '$0', $tag, 1);
    }
}

if (!function_exists('ac3_lite_media_alt_from_img_tag')) {
    function ac3_lite_media_alt_from_img_tag($tag) {
        if (!preg_match('/\bsrc=(["\'])(.*?)\1/is', (string)$tag, $match)) return '';
        $url = html_entity_decode((string)$match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $attachment_id = ac3_lite_image_attachment_id_from_url($url);
        if ($attachment_id <= 0) return '';
        return trim((string)get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
    }
}

if (!function_exists('ac3_lite_fill_content_image_alts')) {
    function ac3_lite_fill_content_image_alts($content) {
        if (!is_singular()) return $content;
        $post_id = ac3_lite_current_post_id();
        if (!$post_id || !ac3_lite_should_apply_seo($post_id)) return $content;
        if (stripos((string)$content, '<img') === false) return $content;
        $total = preg_match_all('/<img\b[^>]*>/is', (string)$content, $all_images);
        $index = 0;
        return preg_replace_callback('/<img\b[^>]*>/is', function($match) use ($post_id, $total, &$index) {
            $index++;
            $tag = $match[0];
            $alt = '';
            if (preg_match('/\salt=(["\'])(.*?)\1/is', $tag, $alt_match)) {
                $alt = html_entity_decode((string)$alt_match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            if (!ac3_lite_alt_is_generic($alt)) return $tag;
            $media_alt = ac3_lite_media_alt_from_img_tag($tag);
            $next_alt = $media_alt !== '' ? $media_alt : ac3_lite_default_image_alt($post_id, $index, $total);
            return ac3_lite_replace_img_alt_attr($tag, $next_alt);
        }, (string)$content);
    }
}
add_filter('the_content', 'ac3_lite_fill_content_image_alts', 12);

if (!function_exists('ac3_lite_inject_og_image')) {
    function ac3_lite_inject_og_image() {
        if (!function_exists('is_singular') || !is_singular()) return;
        $post_id = (int)get_queried_object_id();
        if ($post_id <= 0 || !ac3_lite_should_apply_seo($post_id)) return;
        $url = ac3_lite_primary_image_url($post_id);
        if ($url === '') return;
        echo '<meta property="og:image" content="' . esc_url($url) . '" />' . "\n";
        echo '<meta property="og:image:secure_url" content="' . esc_url($url) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($url) . '" />' . "\n";
    }
}
add_action('wp_head', 'ac3_lite_inject_og_image', 31);

if (!function_exists('ac3_lite_schema_page_title')) {
    function ac3_lite_schema_page_title($post_id) {
        $title = wp_strip_all_tags((string)get_the_title((int)$post_id));
        $title = preg_replace('/\s*[–—-]\s*Elementor\s*$/u', '', $title);
        return preg_replace('/\s+/u', ' ', trim($title));
    }
}

if (!function_exists('ac3_lite_schema_graph')) {
    function ac3_lite_schema_graph($post_id) {
        $post_id = (int)$post_id;
        if ($post_id <= 0) return [];

        $page_url = get_permalink($post_id);
        if (!empty($_GET)) $page_url = remove_query_arg(array_keys($_GET), $page_url);
        $page_url = (string)$page_url;
        if ($page_url === '') return [];

        $site_name = get_bloginfo('name') ?: 'Home';
        $home_url = home_url('/');
        $page_title = ac3_lite_schema_page_title($post_id);
        if ($page_title === '') $page_title = '호빠 안내';

        $bc_items = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => $site_name, 'item' => $home_url],
        ];
        $parent_id = (int)wp_get_post_parent_id($post_id);
        if ($parent_id > 0) {
            $parent_title = ac3_lite_schema_page_title($parent_id);
            $parent_url = (string)get_permalink($parent_id);
            if ($parent_title !== '' && $parent_url !== '' && $parent_url !== $home_url) {
                $bc_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $parent_title, 'item' => $parent_url];
                $bc_items[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $page_title, 'item' => $page_url];
            } else {
                $bc_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $page_title, 'item' => $page_url];
            }
        } else {
            $bc_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $page_title, 'item' => $page_url];
        }

        $breadcrumb = ['@type' => 'BreadcrumbList', '@id' => $page_url . '#breadcrumb', 'itemListElement' => $bc_items];
        $webpage = [
            '@type' => 'WebPage',
            '@id' => $page_url . '#webpage',
            'url' => $page_url,
            'name' => $page_title,
            'inLanguage' => 'ko-KR',
            'breadcrumb' => ['@id' => $page_url . '#breadcrumb'],
        ];

        $card = ac3_lite_first_card($post_id);
        $shop_name = trim((string)($card['name'] ?? ''));
        if ($shop_name === '') return [$breadcrumb];

        $phone = preg_replace('/[^0-9+]/', '', (string)($card['phone'] ?? ''));
        $biz_id = $phone !== ''
            ? $page_url . '#biz-' . $phone
            : $page_url . '#biz-' . substr(md5($shop_name . '|' . $post_id), 0, 12);
        $area = ac3_lite_pick_area($post_id);

        $biz = [
            '@type' => 'LocalBusiness',
            '@id' => $biz_id,
            'name' => $shop_name,
            'url' => $page_url,
            'inLanguage' => 'ko-KR',
            'mainEntityOfPage' => ['@id' => $page_url . '#webpage'],
            'areaServed' => [['@type' => 'Place', 'name' => $area !== '' ? $area : $page_title]],
        ];

        $image_url = ac3_lite_primary_image_url($post_id);
        if ($image_url !== '') $biz['image'] = [$image_url];
        if ($phone !== '') $biz['telephone'] = $phone;
        $addr = trim((string)($card['addr'] ?? ''));
        if ($addr !== '') {
            $parsed_addr = ac3_lite_parse_postal_address($addr);
            if ($parsed_addr) $biz['address'] = $parsed_addr;
        }
        $hours = trim((string)($card['hours'] ?? ''));
        if ($hours !== '') $biz['openingHours'] = $hours;
        $price_range = ac3_lite_schema_price_range($card);
        if ($price_range !== '') $biz['priceRange'] = $price_range;
        $additional = ac3_lite_schema_additional_properties($card);
        if (!empty($additional)) $biz['additionalProperty'] = $additional;

        $webpage['mainEntity'] = ['@id' => $biz_id];
        return [$biz, $webpage, $breadcrumb];
    }
}

if (!function_exists('ac3_lite_print_schema')) {
    function ac3_lite_print_schema() {
        static $printed = false;
        if ($printed || !is_singular()) return;
        $post_id = (int)get_queried_object_id();
        if ($post_id <= 0) return;
        if (!ac3_lite_page_has_shortcode($post_id) && empty(ac3_lite_first_card($post_id))) return;

        $graph = ac3_lite_schema_graph($post_id);
        if (empty($graph)) return;

        $json = wp_json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        if (!$json) return;

        $printed = true;
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }
}
add_action('wp_head', 'ac3_lite_print_schema', 30);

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

if (!function_exists('ac3_lite_system_label')) {
    function ac3_lite_system_label($post_id) {
        return ac3_lite_stable_pick(['소개', '안내', '시스템'], (string)$post_id . ':system-label');
    }
}

if (!function_exists('ac3_lite_system_title')) {
    function ac3_lite_system_title($title, $post_id) {
        $title = ac3_lite_clean_text($title);
        $label = ac3_lite_system_label($post_id);
        $base = trim(preg_replace('/\s*(소개|안내|시스템)\s*$/u', '', $title));
        if ($base === '') {
            $area = ac3_lite_pick_area($post_id);
            $base = $area !== '' ? $area . '호빠' : $title;
        }
        return trim($base . ' ' . $label);
    }
}

if (!function_exists('ac3_lite_system_nav_label')) {
    function ac3_lite_system_nav_label($post_id) {
        $label = ac3_lite_system_label($post_id);
        $area = ac3_lite_pick_area($post_id);
        return $area !== '' ? trim($area . ' ' . $label) : $label;
    }
}

if (!function_exists('ac3_lite_topbar')) {
    function ac3_lite_topbar($post_id) {
        $title = ac3_lite_intro_title($post_id);
        if ($title === '') $title = '호빠 안내';
        $main_label = ac3_lite_system_nav_label($post_id);
        $faq_label = ac3_lite_stable_pick(['FAQ', 'Q&A', '자주묻는질문'], (string)$post_id . ':nav-faq');
        $nav = [
            '#ac3-business' => $main_label,
            '#ac3-list' => '체크리스트',
            '#ac3-tabs' => '상세 안내',
            '#ac3-faq' => $faq_label,
        ];
        ob_start();
        ?>
        <header class="ac3-topbar">
          <div class="ac3-container ac3-topbar-inner">
            <div class="ac3-brand">
              <div class="ac3-brand-badge" aria-hidden="true">💎</div>
              <div class="ac3-brand-text">
                <div class="ac3-brand-title"><?php echo esc_html($title); ?></div>
              </div>
            </div>
            <nav class="ac3-nav" aria-label="AC3 섹션 이동">
              <?php foreach ($nav as $href => $label): ?>
              <a class="ac3-nav-link" href="<?php echo esc_attr($href); ?>"><?php echo esc_html($label); ?></a>
              <?php endforeach; ?>
            </nav>
          </div>
        </header>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_related_links_html')) {
    function ac3_lite_related_links_html($post_id, $limit = 4) {
        $links = ac3_lite_internal_links($post_id, max(1, (int)$limit));
        $parent_link = null;
        $parent_id = (int)wp_get_post_parent_id($post_id);
        if ($parent_id > 0) {
            $parent_label = ac3_lite_clean_link_label(get_the_title($parent_id));
            if ($parent_label !== '') {
                $parent_link = ['url' => get_permalink($parent_id), 'label' => $parent_label . ' 전체'];
            }
        }
        if (empty($links) && !is_array($parent_link)) return '';

        ob_start();
        ?>
        <details class="ac3-final-region">
          <summary class="ac3-final-region-trigger">다른지역 <span aria-hidden="true">🔍</span></summary>
          <div class="ac3-final-region-panel">
            <div class="ac3-cta-links">
              <?php if (is_array($parent_link) && !empty($parent_link['url']) && !empty($parent_link['label'])): ?>
              <a class="ac3-link-chip ac3-link-chip-parent" href="<?php echo esc_url($parent_link['url']); ?>"><?php echo esc_html($parent_link['label']); ?></a>
              <?php endif; ?>
              <?php foreach ($links as $link): ?>
              <a class="ac3-link-chip" href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_final_cta_section')) {
    function ac3_lite_final_cta_section($post_id) {
        $area = ac3_lite_pick_area($post_id);
        if ($area === '') $area = '지역';
        $card = ac3_lite_first_card($post_id);
        $mode_key = ac3_lite_intro_mode_key($card, $post_id);
        $cta = ac3_lite_cta_data($post_id);
        $href = trim((string)($cta['href'] ?? ''));
        $kind = (string)($cta['kind'] ?? '');
        $attrs = $kind === 'kakao' ? ' target="_blank" rel="noopener nofollow"' : '';
        $quote = ac3_lite_auto_copy('final', $mode_key, $post_id, $area . ' 방문 전 현재 위치, 희망 시간, 인원수를 먼저 알려주세요. 주대와 TC, 동선, 대기 상황까지 한 번에 확인해 드립니다.');
        $cta_label = '⚡' . $area . '호빠 실시간 예약';

        ob_start();
        ?>
        <section id="ac3-cta" class="ac3-section ac3-generated-section ac3-generated-section-cta ac3-section-cta">
          <div class="ac3-final-card">
            <span class="ac3-final-quote-mark" aria-hidden="true">“</span>
            <span class="ac3-final-rule" aria-hidden="true"></span>
            <div class="ac3-final-panel">
              <blockquote class="ac3-final-quote"><p><?php echo esc_html($quote); ?></p></blockquote>
              <?php $related = ac3_lite_related_links_html($post_id); ?>
              <?php if ($href !== '' || $related !== ''): ?>
              <div class="ac3-final-actions">
                <?php if ($href !== ''): ?>
                <a class="ac3-cta-main" href="<?php echo esc_url($href); ?>"<?php echo $attrs; ?>><?php echo esc_html($cta_label); ?></a>
                <?php endif; ?>
                <?php echo $related; ?>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </section>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_floating_cta')) {
    function ac3_lite_floating_cta($post_id) {
        static $printed = false;
        if ($printed) return '';
        $cta = ac3_lite_cta_data($post_id);
        $href = trim((string)($cta['href'] ?? ''));
        if ($href === '') return '';
        $printed = true;

        $kind = (string)($cta['kind'] ?? '');
        $attrs = $kind === 'kakao' ? ' target="_blank" rel="noopener nofollow"' : '';
        $phone = $kind === 'phone' ? preg_replace('/[^0-9+]/', '', str_replace('tel:', '', $href)) : '';
        $sms_href = $phone !== '' ? ('sms:' . $phone) : $href;
        ob_start();
        ?>
        <div class="ac3-floating-cta" aria-label="고정 문의 버튼">
          <?php if ($phone !== ''): ?>
          <a class="ac3-floating-link ac3-floating-link-sub" href="<?php echo esc_url($sms_href); ?>"><?php echo ac3_lite_render_icon_label('💬 문자하기'); ?></a>
          <a class="ac3-floating-link ac3-floating-link-main" href="<?php echo esc_url($href); ?>"><?php echo ac3_lite_render_icon_label('📞 전화연결'); ?></a>
          <?php else: ?>
          <a class="ac3-floating-link ac3-floating-link-main" href="<?php echo esc_url($href); ?>"<?php echo $attrs; ?>><?php echo ac3_lite_render_icon_label('💬 상담연결'); ?></a>
          <?php endif; ?>
        </div>
        <?php
        return trim(ob_get_clean());
    }
}

if (!function_exists('ac3_lite_keep_first_section_id')) {
    function ac3_lite_keep_first_section_id($html, $id) {
        $html = (string)$html;
        $id = preg_quote((string)$id, '/');
        $seen = false;
        return preg_replace_callback(
            '/<section\b(?=[^>]*\bid=(["\'])' . $id . '\1)[^>]*>.*?<\/section>/is',
            function($match) use (&$seen) {
                if (!$seen) {
                    $seen = true;
                    return $match[0];
                }
                return '';
            },
            $html
        );
    }
}

if (!function_exists('ac3_lite_add_nav_anchors')) {
    function ac3_lite_add_nav_anchors($html) {
        $html = (string)$html;
        if (strpos($html, 'id="ac3-list"') === false && strpos($html, "id='ac3-list'") === false) {
            $html = preg_replace(
                '/(<section\b(?=[^>]*(?:\bid=["\']ac3-checklist["\']|\bac3-section-(?:checklist|first-guide)\b))[^>]*>)/i',
                '<span id="ac3-list"></span>$1',
                $html,
                1
            );
        }
        if (strpos($html, 'id="ac3-tabs"') === false && strpos($html, "id='ac3-tabs'") === false) {
            $html = preg_replace(
                '/(<section\b(?=[^>]*\bac3-section-route\b)[^>]*>)/i',
                '<span id="ac3-tabs"></span>$1',
                $html,
                1
            );
        }
        return $html;
    }
}

if (!function_exists('ac3_lite_move_image_after_checklist')) {
    function ac3_lite_move_image_after_checklist($html) {
        $pattern = '/(?P<business><section\b(?=[^>]*\bid=["\']ac3-business["\'])[^>]*>.*?<\/section>)(?P<between>.*?)(?P<check><section\b(?=[^>]*(?:\bid=["\']ac3-checklist["\']|\bac3-section-(?:checklist|first-guide)\b))[^>]*>.*?<\/section>)/is';
        return preg_replace_callback(
            $pattern,
            function($match) {
                if (!preg_match('/\bac3-(?:image-carousel|inline-image)\b/i', $match['between'])) {
                    return $match[0];
                }
                return $match['business'] . $match['check'] . $match['between'];
            },
            (string)$html,
            1
        );
    }
}

if (!function_exists('ac3_lite_price_note_details')) {
    function ac3_lite_price_note_details($label, $note) {
        $label = ac3_lite_clean_text($label);
        $note = ac3_lite_clean_text($note);
        if ($note === '') return '';
        return '<details class="ac3-price-mobile-note"><summary aria-label="' . esc_attr($label . ' 추가 안내') . '">i</summary><p>' . esc_html($note) . '</p></details>';
    }
}

if (!function_exists('ac3_lite_reflow_price_table_notes')) {
    function ac3_lite_reflow_price_table_notes($html) {
        return preg_replace_callback(
            '/<tr\b([^>]*)>\s*<th\b([^>]*)>(.*?)<\/th>\s*<td\b([^>]*)>(.*?)<\/td>\s*<td\b(?=[^>]*\bac3-price-note-cell\b)([^>]*)>(.*?)<\/td>\s*<\/tr>/is',
            function($row_match) {
                $label_html = trim($row_match[3]);
                $value_html = trim($row_match[5]);
                $note_html = trim($row_match[7]);
                $details_html = '';

                if (preg_match('/<details\b(?=[^>]*\bac3-price-mobile-note\b)[^>]*>.*?<\/details>/is', $value_html, $details_match)) {
                    $details_html = $details_match[0];
                    $value_html = trim(preg_replace('/<details\b(?=[^>]*\bac3-price-mobile-note\b)[^>]*>.*?<\/details>/is', '', $value_html, 1));
                }
                if ($details_html === '') {
                    $details_html = ac3_lite_price_note_details($label_html, $note_html);
                }

                if (stripos($label_html, 'ac3-price-label') === false) {
                    $label_html = '<span class="ac3-price-label">' . $label_html . '</span>';
                }

                return '<tr' . $row_match[1] . '><th' . $row_match[2] . '>' . $label_html . '</th><td' . $row_match[4] . '>' . $value_html . '</td><td class="ac3-price-info-cell">' . $details_html . '</td></tr>';
            },
            (string)$html
        );
    }
}

if (!function_exists('ac3_lite_price_row_key')) {
    function ac3_lite_price_row_key($row_html) {
        if (!preg_match('/<th\b[^>]*>(.*?)<\/th>/is', (string)$row_html, $match)) return 'other';
        $label = ac3_lite_clean_text($match[1]);
        if (stripos($label, 'TC') !== false || strpos($label, '봉사료') !== false) return 'tc';
        if (preg_match('/서비스\s*지역/u', $label)) return 'area';
        if (preg_match('/영업\s*시간/u', $label)) return 'hours';
        return 'other';
    }
}

if (!function_exists('ac3_lite_reorder_dispatch_price_rows')) {
    function ac3_lite_reorder_dispatch_price_rows($html) {
        return preg_replace_callback(
            '/(<table\b(?=[^>]*\bac3-price-table\b)[^>]*>)(.*?)(<\/table>)/is',
            function($table_match) {
                $body = $table_match[2];
                if (!preg_match_all('/<tr\b[^>]*>.*?<\/tr>/is', $body, $row_matches)) return $table_match[0];

                $rows = $row_matches[0];
                $groups = ['tc' => [], 'area' => [], 'hours' => [], 'other' => []];
                foreach ($rows as $row) {
                    $groups[ac3_lite_price_row_key($row)][] = $row;
                }
                if (!$groups['area']) return $table_match[0];

                $ordered_rows = array_merge($groups['tc'], $groups['area'], $groups['hours'], $groups['other']);
                $index = 0;
                $body = preg_replace_callback(
                    '/<tr\b[^>]*>.*?<\/tr>/is',
                    function() use (&$ordered_rows, &$index) {
                        return $ordered_rows[$index++] ?? '';
                    },
                    $body
                );
                return $table_match[1] . $body . $table_match[3];
            },
            (string)$html
        );
    }
}

if (!function_exists('ac3_lite_simplify_business_section')) {
    function ac3_lite_simplify_business_section($html, $post_id = 0) {
        $html = (string)$html;
        $post_id = $post_id ? (int)$post_id : ac3_lite_current_post_id();
        return preg_replace_callback(
            '/<section\b(?=[^>]*\bid=(["\'])ac3-business\1)[^>]*>.*?<\/section>/is',
            function($match) use ($post_id) {
                $section = $match[0];
                if (!preg_match('/<article\b(?=[^>]*\bac3-system-price-card\b)[^>]*>/i', $section)) return $section;

                $system_title = '';
                if (preg_match('/<article\b(?=[^>]*\bac3-system-price-card\b)[^>]*>.*?<h3\b(?=[^>]*\bac3-card-title\b)[^>]*>(.*?)<\/h3>/is', $section, $title_match)) {
                    $title_html = preg_replace('/<span\b(?=[^>]*\bac3-card-icon\b)[^>]*>.*?<\/span>/is', '', $title_match[1]);
                    $system_title = ac3_lite_clean_text($title_html);
                }

                $tags = [];
                $section = preg_replace_callback(
                    '/<article\b(?=[^>]*\bac3-business-card\b)[^>]*>.*?<\/article>/is',
                    function($card_match) use (&$tags) {
                        $card = $card_match[0];
                        if (preg_match('/\bac3-(?:price-card|system-price-card)\b/i', $card)
                            || preg_match('/\bid=(["\'])ac3-price\1/i', $card)) {
                            return $card;
                        }

                        if (preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $card, $item_matches)) {
                            foreach ($item_matches[1] as $item_html) {
                                $text = ac3_lite_clean_text(html_entity_decode(strip_tags((string)$item_html), ENT_QUOTES, 'UTF-8'));
                                if ($text !== '') $tags[] = $text;
                            }
                        }
                        return '';
                    },
                    $section
                );

                if ($system_title !== '') {
                    $next_title = ac3_lite_system_title($system_title, $post_id);
                    $section = preg_replace_callback(
                        '/(<div\b(?=[^>]*\bac3-section-head\b)[^>]*>\s*<h2\b[^>]*>)(.*?)(<\/h2>)/is',
                        function($title_match) use ($next_title) {
                            return $title_match[1] . esc_html($next_title) . $title_match[3];
                        },
                        $section,
                        1
                    );
                    $section = preg_replace(
                        '/(<article\b(?=[^>]*\bac3-system-price-card\b)[^>]*>)\s*<h3\b(?=[^>]*\bac3-card-title\b)[^>]*>.*?<\/h3>/is',
                        '$1',
                        $section,
                        1
                    );
                }

                $section = ac3_lite_reflow_price_table_notes($section);
                $section = ac3_lite_reorder_dispatch_price_rows($section);

                $tags = array_values(array_unique($tags));
                if (count($tags) > 6) {
                    $tag_count = 4 + ac3_lite_stable_index((string)$post_id . ':system-tags-count', 3);
                    $tag_count = min($tag_count, count($tags));
                    $tag_items = [];
                    foreach ($tags as $tag_index => $tag) {
                        $tag_items[] = [
                            'sort' => hash('sha256', (string)$post_id . ':system-tag:' . (string)$tag_index . ':' . $tag),
                            'tag' => $tag,
                        ];
                    }
                    usort($tag_items, function($a, $b) {
                        return strcmp($a['sort'], $b['sort']);
                    });
                    $tags = array_map(function($item) {
                        return $item['tag'];
                    }, array_slice($tag_items, 0, $tag_count));
                }
                if ($tags && strpos($section, 'ac3-system-tags') === false) {
                    $tag_html = '<div class="ac3-system-tags" aria-label="시스템 핵심 안내">';
                    foreach ($tags as $tag) {
                        $tag_html .= '<span class="ac3-system-tag">#' . esc_html($tag) . '</span>';
                    }
                    $tag_html .= '</div>';
                    $section = preg_replace_callback(
                        '/(<table\b(?=[^>]*\bac3-price-table\b)[^>]*>.*?<\/table>)/is',
                        function($table_match) use ($tag_html) {
                            return $table_match[1] . $tag_html;
                        },
                        $section,
                        1
                    );
                }

                return $section;
            },
            $html
        );
    }
}

if (!function_exists('ac3_lite_add_class_to_tag')) {
    function ac3_lite_add_class_to_tag($tag, $class) {
        $tag = (string)$tag;
        $class = trim((string)$class);
        if ($class === '') return $tag;
        if (preg_match('/\sclass=(["\'])(.*?)\1/i', $tag)) {
            return preg_replace_callback(
                '/\sclass=(["\'])(.*?)\1/i',
                function($match) use ($class) {
                    $classes = preg_split('/\s+/', trim($match[2]));
                    $classes = is_array($classes) ? array_filter($classes) : [];
                    if (!in_array($class, $classes, true)) {
                        $classes[] = $class;
                    }
                    return ' class=' . $match[1] . implode(' ', $classes) . $match[1];
                },
                $tag,
                1
            );
        }
        return preg_replace('/>$/', ' class="' . esc_attr($class) . '">', $tag, 1);
    }
}

if (!function_exists('ac3_lite_set_tag_attr')) {
    function ac3_lite_set_tag_attr($tag, $attr, $value) {
        $tag = (string)$tag;
        $attr = trim((string)$attr);
        if ($attr === '') return $tag;
        $attr_value = esc_attr((string)$value);
        if (preg_match('/\s' . preg_quote($attr, '/') . '=(["\']).*?\1/is', $tag)) {
            return preg_replace('/\s' . preg_quote($attr, '/') . '=(["\']).*?\1/is', ' ' . $attr . '="' . $attr_value . '"', $tag, 1);
        }
        return preg_replace('/>$/', ' ' . $attr . '="' . $attr_value . '">', $tag, 1);
    }
}

if (!function_exists('ac3_lite_single_badge_label')) {
    function ac3_lite_single_badge_label($index) {
        $labels = ['POINT', 'FOCUS', 'INFO', 'FLOW'];
        return $labels[((int)$index) % count($labels)];
    }
}

if (!function_exists('ac3_lite_mark_single_detail_badges')) {
    function ac3_lite_mark_single_detail_badges($html) {
        $html = (string)$html;
        $index = 0;
        return preg_replace_callback(
            '/<section\b[^>]*>.*?<\/section>/is',
            function($match) use (&$index) {
                $section = $match[0];
                $is_single_card = preg_match('/<div\b(?=[^>]*\bac3-common-card\b)(?=[^>]*\bac3-common-count-1\b)[^>]*>/i', $section);
                if (!$is_single_card) return $section;

                $label = ac3_lite_single_badge_label($index);
                $index++;
                return preg_replace_callback(
                    '/<div\b(?=[^>]*\bac3-common-card\b)(?=[^>]*\bac3-common-count-1\b)[^>]*>/i',
                    function($tag_match) use ($label) {
                        if (stripos($tag_match[0], 'data-ac3-badge=') !== false) return $tag_match[0];
                        return ac3_lite_set_tag_attr($tag_match[0], 'data-ac3-badge', $label);
                    },
                    $section,
                    1
                );
            },
            $html
        );
    }
}

if (!function_exists('ac3_lite_set_flow_start_class')) {
    function ac3_lite_set_flow_start_class($tag, $side) {
        $tag = (string)$tag;
        $side_class = $side === 'right' ? 'ac3-common-flow-start-right' : 'ac3-common-flow-start-left';
        $tag = preg_replace_callback(
            '/\sclass=(["\'])(.*?)\1/i',
            function($match) {
                $classes = preg_split('/\s+/', trim($match[2]));
                $classes = is_array($classes) ? array_filter($classes) : [];
                $classes = array_values(array_filter($classes, function($class) {
                    return !in_array($class, ['ac3-common-flow-start-left', 'ac3-common-flow-start-right'], true);
                }));
                return ' class=' . $match[1] . implode(' ', $classes) . $match[1];
            },
            $tag,
            1
        );
        return ac3_lite_add_class_to_tag($tag, $side_class);
    }
}

if (!function_exists('ac3_lite_detail_split_item_count')) {
    function ac3_lite_detail_split_item_count($section) {
        $section = (string)$section;
        if (preg_match('/\bac3-common-count-([23])\b/i', $section, $match)) {
            return 1 + (int)$match[1];
        }
        $h3_count = preg_match_all('/<h3\b(?=[^>]*\bac3-common-panel-title\b)[^>]*>/i', $section, $matches);
        return 1 + max(0, (int)$h3_count);
    }
}

if (!function_exists('ac3_lite_mark_detail_split_sections')) {
    function ac3_lite_mark_detail_split_sections($html) {
        $html = (string)$html;
        $item_offset = 0;
        $split_tag_pattern = '/<div\b(?=[^>]*(?:\bac3-common-flow-split\b|\bac3-common-card\b))(?=[^>]*(?:\bac3-common-flow-split\b|\bac3-common-count-[23]\b))[^>]*>/i';
        return preg_replace_callback(
            '/<section\b[^>]*>.*?<\/section>/is',
            function($match) use (&$item_offset, $split_tag_pattern) {
                $section = $match[0];
                if (!preg_match($split_tag_pattern, $section)) {
                    $item_offset = 0;
                    return $section;
                }

                $side = ($item_offset % 2 === 1) ? 'right' : 'left';
                $item_offset += ac3_lite_detail_split_item_count($section);
                return preg_replace_callback(
                    $split_tag_pattern,
                    function($tag_match) use ($side) {
                        return ac3_lite_set_flow_start_class($tag_match[0], $side);
                    },
                    $section,
                    1
                );
            },
            $html
        );
    }
}

if (!function_exists('ac3_lite_split_trailing_josa')) {
    function ac3_lite_split_trailing_josa($word) {
        $word = (string)$word;
        if (!preg_match('/[\x{AC00}-\x{D7A3}]/u', $word)) return [$word, ''];
        $particles = [
            '이라고', '이라는', '이라면', '이라서', '이라도', '이에요',
            '라고', '라는', '라면', '라서', '라도', '예요',
            '이랑', '이나', '이며', '이면', '이고', '이든', '이야', '이여', '이란',
            '에게', '에서', '부터', '까지', '으로', '처럼', '만큼', '보다', '마다', '거나', '하고',
            '랑', '나', '며', '면', '고', '든', '야', '여', '란',
            '로', '은', '는', '이', '가', '을', '를', '과', '와', '에', '의', '도', '만',
        ];
        usort($particles, function($a, $b) { return strlen($b) - strlen($a); });
        $pattern = '/^(.+)(' . implode('|', array_map(function($particle) {
            return preg_quote($particle, '/');
        }, $particles)) . ')([,.:;!?]*)$/u';
        if (!preg_match($pattern, $word, $match)) return [$word, ''];
        if (!preg_match('/[\x{AC00}-\x{D7A3}]/u', $match[1])) return [$word, ''];
        return [$match[1], $match[2] . $match[3]];
    }
}

if (!function_exists('ac3_lite_accent_word_without_josa')) {
    function ac3_lite_accent_word_without_josa($word) {
        list($stem, $particle) = ac3_lite_split_trailing_josa($word);
        if ($stem === '') return $word;
        return $stem . ($particle !== '' ? '<span class="ac3-common-plain">' . $particle . '</span>' : '');
    }
}

if (!function_exists('ac3_lite_accent_first_words')) {
    function ac3_lite_accent_first_words($html) {
        $html = (string)$html;
        if ($html === '' || stripos($html, 'ac3-common-accent') !== false || strpos($html, '<') !== false) return $html;
        if (!preg_match('/^(\s*[,.:;!?]*\s*)(\S+)(?:(\s+)(\S+))?(.*)$/u', $html, $match)) return $html;
        $accent = ac3_lite_accent_word_without_josa($match[2]);
        if (isset($match[4]) && $match[4] !== '') {
            $accent .= $match[3] . ac3_lite_accent_word_without_josa($match[4]);
        }
        return $match[1] . '<span class="ac3-common-accent">' . $accent . '</span>' . ($match[5] ?? '');
    }
}

if (!function_exists('ac3_lite_mark_simple_detail_accents')) {
    function ac3_lite_mark_simple_detail_accents($html) {
        $html = (string)$html;
        return preg_replace_callback(
            '/<section\b[^>]*>.*?<\/section>/is',
            function($match) {
                $section = $match[0];
                if (preg_match('/<div\b(?=[^>]*\bac3-common-card\b)(?=[^>]*\bac3-common-count-1\b)[^>]*>/i', $section)
                    || (preg_match('/<div\b(?=[^>]*\bac3-common-flow-simple\b)[^>]*>/i', $section) && strpos($section, 'ac3-common-panel-title') !== false)) {
                    return $section;
                }
                if (!preg_match('/<div\b(?=[^>]*\bac3-common-card\b)(?=[^>]*\bac3-common-count-0\b)[^>]*>/i', $section)
                    && !preg_match('/<div\b(?=[^>]*\bac3-common-flow-simple\b)[^>]*>/i', $section)) {
                    return $section;
                }

                return preg_replace_callback(
                    '/(<h[23]\b(?=[^>]*\bac3-common-(?:section|panel)-title\b)[^>]*>)(.*?)(<\/h[23]>)/is',
                    function($title_match) {
                        return $title_match[1] . ac3_lite_accent_first_words($title_match[2]) . $title_match[3];
                    },
                    $section
                );
            },
            $html
        );
    }
}

if (!function_exists('ac3_lite_shortcode')) {
    function ac3_lite_shortcode($atts = [], $content = null, $tag = '') {
        $atts = shortcode_atts([
            'area' => '',
            'title' => '',
            'shop_name' => '',
            'price' => '',
            'tc' => '',
            'hero' => '',
        ], is_array($atts) ? $atts : [], 'ac3');

        $post_id = ac3_lite_current_post_id();
        if (!$post_id) return '';

        $body = trim((string)($content ?? ''));
        if (function_exists('shortcode_unautop')) $body = shortcode_unautop($body);
        $body = do_shortcode($body);
        $body = ac3_lite_keep_first_section_id($body, 'ac3-business');
        $body = ac3_lite_simplify_business_section($body, $post_id);
        $body = ac3_lite_move_image_after_checklist($body);
        $body = ac3_lite_add_nav_anchors($body);
        $body = ac3_lite_mark_single_detail_badges($body);
        $body = ac3_lite_mark_detail_split_sections($body);
        $body = ac3_lite_mark_simple_detail_accents($body);
        $intro = ac3_lite_intro_section(ac3_lite_intro_data($post_id, $atts));

        return ac3_lite_css_tag_once()
            . '<div class="ac3-root ac3-root-has-cta ac3-generated-root">'
            . '<div class="ac3-wrap">'
            . ac3_lite_topbar($post_id)
            . $intro
            . '<main id="ac3-body" class="ac3-container">'
            . $body
            . ac3_lite_final_cta_section($post_id)
            . '</main>'
            . '</div>'
            . '</div>'
            . ac3_lite_floating_cta($post_id);
    }
}

add_shortcode('ac3', 'ac3_lite_shortcode');
