
{{-- Same-to-same invoice print sheet (Sale + Claim) — screen par hidden, print par sirf ye --}}
<style>
.inv-print{display:none}
@media print{
 body *{visibility:hidden!important}
 .inv-print,.inv-print *{visibility:visible!important}
 .inv-print{display:block!important;position:absolute;inset:0;padding:18px 22px;background:#fff;color:#111;font-family:Arial,Helvetica,sans-serif}
 @page{size:A4;margin:8mm}
}
.inv-head{display:flex;align-items:center;gap:18px;border-bottom:3px solid #0a3d91;padding-bottom:10px}
.inv-logo{width:120px;height:86px;object-fit:contain}
.inv-title{flex:1;text-align:center}
.inv-title h1{margin:0;font-size:34px;letter-spacing:1px;color:#07306e;font-weight:900}
.inv-title h1 span{color:#5aa617}
.inv-title p{margin:2px 0 0;letter-spacing:6px;color:#5aa617;font-weight:700;font-size:13px}
.inv-battery{font-size:44px}
.inv-contact{display:flex;gap:14px;margin:12px 0}
.inv-contact div{flex:1;border:1px solid #cbd5e1;border-radius:14px;padding:8px 14px;font-size:13px;background:#f8fafc}
.inv-contact b{color:#07306e}
.inv-band{background:linear-gradient(90deg,#07306e,#0a4d8c,#07306e);color:#fff;text-align:center;font-size:22px;font-weight:900;letter-spacing:2px;padding:8px;margin:10px 0 14px;clip-path:polygon(3% 0,97% 0,100% 50%,97% 100%,3% 100%,0 50%)}
.inv-meta{display:flex;gap:16px;margin-bottom:14px}
.inv-meta table{border-collapse:collapse;font-size:13px}
.inv-meta .box{border:1px solid #94a3b8;border-radius:10px;padding:10px 14px}
.inv-meta .grow{flex:1}
.inv-meta td{padding:2px 8px 2px 0}
.inv-meta td:first-child{font-weight:700}
.inv-table{width:100%;border-collapse:collapse;font-size:13px}
.inv-table th{background:#07306e;color:#fff;padding:8px;border:1px solid #07306e;text-align:center}
.inv-table td{padding:7px 8px;border:1px solid #cbd5e1}
.inv-table .num{text-align:right}
.inv-table .ctr{text-align:center}
.inv-words{border:1px solid #cbd5e1;border-top:0;padding:8px;font-size:13px}
.inv-totals{margin-left:auto;width:340px;border-collapse:collapse;font-size:13px;margin-top:16px}
.inv-totals td{border:1px solid #cbd5e1;padding:7px 10px}
.inv-totals td:last-child{text-align:right;font-weight:700}
.inv-foot{display:flex;justify-content:space-between;align-items:flex-end;margin-top:70px;font-size:12px}
.inv-foot .sign{border-top:1px solid #111;padding-top:6px;width:190px;text-align:center;font-weight:700}
.inv-note{flex:1;text-align:center;padding:0 24px;direction:rtl;font-size:13px;line-height:1.9}

/* Sale Invoice black & white print — bold text, sada B&W printer ready */
.inv-bw,.inv-bw *{color:#000!important;font-weight:700!important}
.inv-bw{background:#fff!important}
.inv-bw .inv-head{border-bottom:3px solid #000}
.inv-bw .inv-logo-wrap{display:block;width:185px;flex:0 0 185px}
.inv-bw .inv-logo{width:185px;height:auto;max-height:150px;object-fit:contain;filter:grayscale(100%) contrast(1.3)}
.inv-bw .inv-bank{margin-top:22px;border:1.5px solid #000;padding:9px 14px;font-size:15px;text-align:center;letter-spacing:.4px}
.inv-bw .inv-title h1,.inv-bw .inv-title h1 span{color:#000!important;font-weight:900!important}
.inv-bw .inv-title p.inv-urdu{font-size:32px;letter-spacing:0;direction:rtl;line-height:1.5;color:#000!important;font-weight:900!important}
.inv-bw .inv-battery{flex:0 0 165px;width:165px}
.inv-bw .inv-battery svg{width:165px;height:auto;display:block}
.inv-bw .inv-numbers{display:flex;align-items:center;justify-content:center;gap:26px;font-size:19px}
.inv-bw .inv-num{display:inline-flex;align-items:center;gap:9px;white-space:nowrap}
.inv-bw .inv-icon{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background:#000!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.inv-bw .inv-icon svg{width:23px;height:23px;display:block}
.inv-bw .inv-band-wrap{display:flex;align-items:center;gap:0;margin:12px 0 16px}
.inv-bw .inv-band-line{flex:1;height:5px;border-top:2.5px solid #000;border-bottom:2.5px solid #000}
.inv-bw .inv-band-hatch{flex:0 0 92px;height:20px;margin:0 8px;background:repeating-linear-gradient(115deg,#000 0 3px,#fff 3px 8px);-webkit-print-color-adjust:exact;print-color-adjust:exact}
.inv-bw .inv-band-barcode{flex:0 0 92px;height:24px;margin:0 8px;background:repeating-linear-gradient(90deg,#000 0 2px,#fff 2px 4px,#000 4px 7px,#fff 7px 9px,#000 9px 10px,#fff 10px 14px);-webkit-print-color-adjust:exact;print-color-adjust:exact}
.inv-bw .inv-contact div{border:1.5px solid #000;background:#fff}
.inv-bw .inv-contact b{color:#000!important}
.inv-bw .inv-band{flex:0 0 430px;background:#000!important;color:#fff!important;font-weight:900!important;font-size:27px;letter-spacing:3px;padding:11px 34px;margin:0;clip-path:polygon(7% 0,93% 0,100% 50%,93% 100%,7% 100%,0 50%);-webkit-print-color-adjust:exact;print-color-adjust:exact}
.inv-bw .inv-meta .box{border:1.5px solid #000}
.inv-bw .inv-table th{background:#000!important;color:#fff!important;font-weight:900!important;border:1.5px solid #000;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.inv-bw .inv-table td{border:1.5px solid #000}
.inv-bw .inv-words{border:1.5px solid #000;border-top:0}
.inv-bw .inv-totals td{border:1.5px solid #000}
.inv-bw .inv-foot .sign{border-top:1.5px solid #000}
</style>
