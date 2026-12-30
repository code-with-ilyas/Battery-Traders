<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::softwareName() }}</title>
<link rel="icon" href="{{ \App\Models\Setting::faviconUrl() }}" type="{{ \App\Models\Setting::faviconType() }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
  .sb{background:#041a33;border-right:2px solid #059669}
  /* Top Logo Style 3 — White Brand Card: white card ke andar logo + subtitle emerald, card size text ke hisaab se compact */
  .sb-brand{margin:12px 14px 4px;display:flex;align-items:center;gap:10px;background:#fff;border-radius:16px;padding:10px 12px;box-shadow:0 10px 24px rgba(0,0,0,.28)}
  .sb-logo{width:44px;height:44px;flex:0 0 44px;border-radius:9999px;background:#fff;object-fit:contain;box-shadow:0 0 0 3px #10b981}
  .sb-sub{color:#059669;font-weight:800;font-size:13px;line-height:1.25}
  .sb .nav-link{display:flex;align-items:center;gap:10px;border-radius:10px;padding:8.5px 12px;color:#fff;font-weight:800;font-size:13px;line-height:1.2;white-space:nowrap}
  .sb .nav-link svg{width:17px;height:17px;flex:0 0 17px;color:#fff}
  .sb .nav-link:hover{background:rgba(255,255,255,.1);color:#fff}
  .sb .nav-link.active{background:linear-gradient(90deg,#059669,#10b981);color:#fff;font-weight:800;box-shadow:0 8px 20px rgba(16,185,129,.35)}
  /* Sidebar scroll chalega, scrollbar ka nishan nahi dikhega */
  .sb-nav{scrollbar-width:none;-ms-overflow-style:none}
  .sb-nav>*+*{margin-top:8px}
  .sb-nav::-webkit-scrollbar{display:none}

  /* Sidebar Dropdown Groups Design 2 — Navy Group Card */
  .sb-group{background:rgba(255,255,255,.045);border:1px solid rgba(255,255,255,.09);border-radius:14px;padding:6px}
  .sb-group-btn{display:flex;align-items:center;gap:10px;width:100%;border:0;background:none;cursor:pointer;border-radius:10px;padding:9px 10px;color:#fff;font-weight:800;font-size:13px;line-height:1.2;text-align:left;white-space:nowrap}
  .sb-group-btn:hover{background:rgba(255,255,255,.08)}
  .sb-chip{display:flex;align-items:center;justify-content:center;width:22px;height:22px;flex:0 0 22px;border-radius:7px;background:linear-gradient(135deg,#059669,#10b981);color:#fff;font-size:11px;font-weight:800}
  .sb-group-btn .sb-chev{width:15px;height:15px;flex:0 0 15px;margin-left:auto;color:#a7f3d0;transition:transform .18s}
  .sb-group.open .sb-chev{transform:rotate(180deg)}
  .sb-group-links{display:none;padding:4px 2px 6px}
  .sb-group.open .sb-group-links{display:block}
  .sb-group .nav-link{padding:7.5px 10px 7.5px 14px;font-size:12.5px;gap:9px}
  .sb-group .nav-link svg{width:15px;height:15px;flex:0 0 15px;color:#34d399}
  .sb-group .nav-link.active svg{color:#fff}
  .m-group{display:inline-block;vertical-align:top}
  .m-group summary{list-style:none;cursor:pointer}
  .m-group summary::-webkit-details-marker{display:none}
  .m-group-links{display:flex;gap:6px;padding:6px 2px 2px}

  /* Top Right Style 5 — Modern Card: white card, navy square avatar, emerald circle chevron */
  .dd-wrap{position:relative}
  .dd-btn{display:flex;align-items:center;gap:11px;background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:7px 10px 7px 7px;cursor:pointer;box-shadow:0 4px 14px rgba(7,31,77,.08)}
  .dd-btn:hover{border-color:#059669}
  .dd-avatar{width:42px;height:42px;border-radius:9999px;background:#059669;color:#fff;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;flex:0 0 42px}
  .dd-btn .dd-avatar{border-radius:12px;background:#041a33}
  .dd-name{font-weight:800;font-size:15px;color:#071f4d;line-height:1.15;text-align:left;white-space:nowrap}
  .dd-role{font-size:11.5px;color:#059669;font-weight:700;text-align:left;white-space:nowrap}
  .dd-chev-wrap{width:28px;height:28px;border-radius:9999px;background:#059669;display:flex;align-items:center;justify-content:center;flex:0 0 28px;margin-left:6px}
  .dd-chev{width:15px;height:15px;color:#fff;transition:transform .15s}
  .dd-wrap.open .dd-chev{transform:rotate(180deg)}
  .dd-menu{position:absolute;right:0;top:calc(100% + 8px);width:250px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 18px 40px rgba(7,31,77,.18);padding:8px;display:none;z-index:50}
  .dd-wrap.open .dd-menu{display:block}
  .dd-head{display:flex;align-items:center;gap:10px;padding:8px 10px 10px;border-bottom:1px solid #f1f5f9;margin-bottom:6px}
  .dd-link{display:flex;align-items:center;gap:11px;padding:10px;border-radius:11px;font-weight:700;font-size:14px;color:#0f2a52;text-decoration:none;width:100%;background:none;border:0;cursor:pointer;text-align:left}
  .dd-link:hover{background:#ecfdf5;color:#047857}
  .dd-link svg{width:19px;height:19px;flex:0 0 19px;color:#059669}
  .dd-link.danger{color:#dc2626}.dd-link.danger svg{color:#dc2626}
  .dd-link.danger:hover{background:#fef2f2;color:#b91c1c}
  .dd-sep{border-top:1px solid #f1f5f9;margin:6px 4px}

  /* Professional small buttons + image fields (har table ke liye ek jaisa style) */
  .btn-sm{padding:.45rem .8rem!important;font-size:.8125rem!important;border-radius:.65rem!important;gap:.4rem!important}
  .btn-sm .btn-ic{width:16px;height:16px;flex:0 0 16px}
  .actions{display:flex;justify-content:flex-end;gap:6px;flex-wrap:nowrap;min-width:max-content}
  .index-page td:has(.actions),.show-page td:has(.actions),.scroll-page td:has(.actions){position:sticky;right:0;background:#fff;box-shadow:-10px 0 14px -10px rgba(7,31,77,.25);z-index:2}
  .index-page tr:hover td:has(.actions),.scroll-page tr:hover td:has(.actions){background:#f8fafc}
  .icon-btn{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;flex:0 0 34px;border-radius:9px;border:1.5px solid #94a3b8;background:#f1f5f9;color:#0f2a52;opacity:1;visibility:visible;cursor:pointer;transition:all .15s}
  .icon-btn .btn-ic{width:16px;height:16px}
  .icon-btn:hover{border-color:#059669;color:#047857;background:#ecfdf5;transform:translateY(-1px);box-shadow:0 4px 10px rgba(5,150,105,.18)}
  .icon-btn.danger{color:#dc2626}
  .icon-btn.danger:hover{border-color:#fca5a5;background:#fef2f2;color:#b91c1c;box-shadow:0 4px 10px rgba(220,38,38,.15)}
  .th{padding-top:.65rem!important;padding-bottom:.65rem!important}
  .td{padding-top:.6rem!important;padding-bottom:.6rem!important}
  .img-thumb{width:42px;height:42px;border-radius:10px;object-fit:cover;border:1px solid #e2e8f0;background:#f8fafc;display:block}
  .img-thumb-empty{display:flex;align-items:center;justify-content:center;color:#94a3b8}
  .img-thumb-empty .btn-ic{width:19px;height:19px}
  .img-box{position:relative;display:flex;align-items:center;justify-content:center;min-height:118px;border:2px dashed #cbd5e1;border-radius:14px;background:#f8fafc;cursor:pointer;overflow:hidden;transition:all .15s}
  .img-box:hover{border-color:#059669;background:#ecfdf5}
  .img-box input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2}
  .img-box>img{width:100%;height:150px;object-fit:cover;display:block}
  .img-box>img.img-fit-contain{object-fit:contain;padding:14px;background:#fff;box-sizing:border-box}
  .img-box [hidden]{display:none!important}
  .img-empty{text-align:center;color:#64748b;padding:18px}
  .img-empty .btn-ic{width:30px;height:30px;margin:0 auto 6px;color:#059669;display:block}
  .img-empty strong{display:block;font-size:14px;color:#0f2a52}
  .img-empty small{display:block;font-size:12px;margin-top:2px}
  .img-change{position:absolute;right:8px;bottom:8px;display:inline-flex;align-items:center;gap:5px;background:rgba(7,31,77,.88);color:#fff;font-size:12px;font-weight:700;padding:5px 10px;border-radius:9999px}
  .img-change .btn-ic{width:14px;height:14px}
  .img-remove{margin-top:8px;display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#dc2626;cursor:pointer}
  .img-remove input{width:16px;height:16px;accent-color:#dc2626}
  .product-img-empty{margin-bottom:1rem;height:160px;border:2px dashed #cbd5e1;border-radius:16px;background:#f8fafc;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;color:#94a3b8;font-size:13px;font-weight:600}
  .product-img-empty .btn-ic{width:32px;height:32px;color:#cbd5e1}

  /* Create/Edit No-Scroll Design 1 — Classic Navy Card, buttons top-right, Cancel red */
  .btn-cancel-red{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;background:#dc2626;color:#fff;border:1px solid #dc2626;border-radius:.65rem;padding:.45rem .9rem;font-size:.8125rem;font-weight:700;white-space:nowrap;transition:all .15s}
  .btn-cancel-red:hover{background:#b91c1c;border-color:#b91c1c}
  .btn-cancel-red .btn-ic{width:16px;height:16px}
  .form-page{display:flex;flex-direction:column;gap:8px}
  .form-head{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
  .form-title{font-size:20px;font-weight:800;color:#071f4d;line-height:1.2}
  .form-sub{font-size:12.5px;color:#64748b;margin-top:2px}
  .form-actions{display:flex;gap:8px;margin-left:auto;align-items:center}
  .form-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:12px 16px;box-shadow:0 1px 3px rgba(7,31,77,.06)}
  .form-grid{display:grid;gap:8px 14px;align-content:start}
  .form-grid>.grid{display:contents}
  .form-page .input{padding:6px 11px;border-radius:10px;font-size:13.5px}
  .form-page .label{font-size:12.5px;margin-bottom:4px;color:#334155}
  .form-page textarea.input{resize:none}
  .form-page .img-box{min-height:88px}
  .form-page .img-box>img{height:118px}
  .form-items{overflow-y:auto;max-height:190px;scrollbar-width:none}
  .form-items::-webkit-scrollbar{display:none}
  .form-totals{padding:10px 14px!important}
  .form-totals .text-lg{font-size:16px}

  /* POS Sale Design 1 Classic Navy Card: ek card, dropdown select, cart area bara, payment bold large */
  .pos-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:14px 18px;box-shadow:0 1px 3px rgba(7,31,77,.06);display:flex;flex-direction:column;gap:10px;flex:1;min-height:0;overflow-y:auto;scrollbar-width:none}
  .pos-card::-webkit-scrollbar{display:none}
  .pos-top,.pos-payrow{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
  .pos-cart{flex:1 1 270px;min-height:240px;overflow-y:auto;scrollbar-width:none}
  .pos-cart::-webkit-scrollbar{display:none}
  .pos-table thead th{background:#071f4d;color:#fff;font-weight:800;position:sticky;top:0;z-index:5}
  .pos-cart .td{padding:9px 12px}
  .pos-cart .input{padding:9px 12px;font-size:15px;font-weight:600}
  .pos-cart .line{font-size:16px}
  .product-combo{position:relative}
  .product-list{position:absolute;left:0;right:0;top:calc(100% + 4px);z-index:40;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 14px 34px rgba(7,31,77,.18);max-height:260px;overflow-y:auto;padding:4px}
  .product-item{display:flex;justify-content:space-between;gap:10px;width:100%;text-align:left;padding:9px 11px;border-radius:8px;font-size:14px;font-weight:600;color:#0f172a;background:#fff;border:0;cursor:pointer}
  .product-item:hover,.product-item.active{background:#ecfdf5;color:#065f46}
  .product-none{padding:9px 10px;font-size:13px;font-weight:600;color:#94a3b8}
  .pos-pay-big .label{font-size:14.5px;font-weight:800;color:#071f4d}
  .pos-pay-big .input{font-size:17px;font-weight:800;padding:11px 13px}
  .pos-totalsbar{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;background:#f1f5f9;border-radius:14px;padding:12px 18px;text-align:center}
  .pos-totalsbar span{display:block;font-size:13px;font-weight:700;color:#64748b}
  .pos-totalsbar b{display:block;font-size:20px;font-weight:900;color:#071f4d;margin-top:2px}
  .pos-totalsbar .pos-green{color:#059669}
  .pos-totalsbar .pos-red{color:#dc2626}

  /* POS Style 1 Classic Navy Header: 3 cards — Cart, Payments, Subtotal */
  main:has(.pos-3cards){height:100dvh;overflow:hidden;padding:14px!important;max-width:none!important;background:#e8eff5}
  body:has(.pos-3cards){overflow:hidden}
  .pos-3cards{display:grid;grid-template-columns:minmax(0,6fr) minmax(0,2fr) minmax(0,2fr);gap:14px;height:100%;min-height:0}
  .pos3-card{background:#fff;border:1px solid #dbe4ee;border-radius:18px;box-shadow:0 2px 8px rgba(7,31,77,.07);display:flex;flex-direction:column;min-height:0;min-width:0;overflow:hidden}
  .pos3-head{flex:0 0 auto;background:#062a45;color:#fff;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 20px}
  .pos3-head h2{font-size:19px;font-weight:800;margin:0;line-height:1.2;white-space:nowrap}
  .pos3-body{flex:1;min-height:0;display:flex;flex-direction:column;gap:10px;padding:12px 18px;min-width:0}
  .pos3-search{flex:0 0 auto;min-width:0}
  .pos3-search .input{width:100%;height:42px;border:2px solid #059669;border-radius:10px;padding:10px 38px 10px 14px;font-size:14.5px;font-weight:600;background:#fff}
  .pos3-search .input:focus{outline:none;border-color:#059669;box-shadow:0 0 0 3px rgba(5,150,105,.15)}
  .pos3-chev{position:absolute;right:14px;top:50%;transform:translateY(-58%);color:#059669;font-size:20px;font-weight:900;pointer-events:none}
  .pos3-cartwrap{flex:1 1 auto;min-height:0;overflow-y:auto;overflow-x:auto;scrollbar-width:none}
  .pos3-cartwrap::-webkit-scrollbar{display:none}
  .pos-3cards .pos-table thead th{background:#062a45;color:#fff;font-size:13.5px;font-weight:800;padding:8px 12px;text-align:left}
  .pos-3cards .pos-table thead th:first-child{border-radius:10px 0 0 10px}
  .pos-3cards .pos-table thead th:last-child{border-radius:0 10px 10px 0}
  .pos-3cards .pos-table tbody tr:nth-child(odd){background:#f4f8fb}
  .pos-3cards .pos-cart .td{padding:5px 12px;vertical-align:middle}
  .pos3-thumbempty{background:#062a45;color:#10b981}
  .pos-3cards .pos-cart .product-search{border:0;background:transparent;box-shadow:none;padding:2px 0;font-size:15px;font-weight:800;color:#0f172a;width:100%;min-width:0}
  .pos-3cards .pos-cart .product-search:focus{outline:none}
  .product-sub{font-size:12.5px;color:#64748b;font-weight:600;margin-top:1px}
  .pos-3cards .pos-cart .qty{width:72px;text-align:center;border:1px solid #dbe4ee;border-radius:9px;padding:5px 6px;font-size:15px;font-weight:800;background:#fff}
  .pos-3cards .pos-cart .price{width:110px;border:0;background:transparent;box-shadow:none;padding:5px 2px;font-size:14.5px;font-weight:600;color:#0f172a}
  .pos-3cards .pos-cart .price:focus{outline:none;border-bottom:2px solid #059669}
  .pos-3cards .pos-cart .line{font-size:15px;font-weight:900;color:#062a45;white-space:nowrap}
  .pos-3cards .pos-cart .remove{color:#dc2626}
  .pos3-empty{border:1px solid #dbe4ee;border-radius:12px;padding:14px 16px;text-align:center;color:#64748b;font-weight:600;font-size:14px;margin-top:10px;cursor:pointer;background:#fff}
  .pos3-exchange{flex:0 0 auto;border-top:1px solid #e2e8f0;padding-top:8px}
  .pos3-exchange-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:0}
  .pos3-exchange-toggle{display:flex;align-items:center;gap:10px;background:none;border:0;padding:4px 0;cursor:pointer;text-align:left}
  .pos3-exchange-hint{font-size:12.5px;font-weight:700;color:#059669}
  .pos3-exchange-chev{color:#059669;font-size:18px;font-weight:900;line-height:1;transition:transform .15s}
  .pos3-exchange-toggle[aria-expanded="true"] .pos3-exchange-chev{transform:rotate(180deg)}
  .pos3-exchange-grid{margin-top:10px}
  .pos3-exchange-grid[hidden]{display:none}
  .pos3-exchange-head h3{font-size:16.5px;font-weight:900;color:#062a45;margin:0}
  .pos3-exchange-check{display:flex;align-items:center;gap:7px;font-size:13px;font-weight:700;color:#64748b;cursor:pointer}
  .pos3-exchange-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
  .pos3-exchange-grid .label,.pos3-paybody .label{font-size:12.5px;font-weight:700;color:#64748b;margin-bottom:5px;display:block}
  .pos3-exchange-grid .input{width:100%;height:40px;border:1px solid #dbe4ee;border-radius:9px;padding:8px 11px;font-size:14.5px;font-weight:700;background:#fff;min-width:0}
  .pos3-exchange-grid input[type=file].input{padding:7px 11px;font-size:13px;font-weight:600}
  .pos3-paybody{gap:13px;overflow-y:auto;scrollbar-width:none}
  .pos3-paybody::-webkit-scrollbar{display:none}
  .pos3-paybody>div{min-width:0}
  .pos3-paybody .input{width:100%;height:44px;border:1px solid #dbe4ee;border-radius:10px;padding:10px 12px;font-size:15px;font-weight:800;color:#0f172a;background:#fff;min-width:0}
  .pos3-paybody .pos-pay-big .input{font-size:16px;font-weight:900}
  .pos3-money{display:flex;align-items:center;gap:6px;border:1px solid #dbe4ee;border-radius:10px;background:#fff;padding:0 12px;height:44px;min-width:0}
  .pos3-exchange-grid .pos3-money{height:40px;border-radius:9px}
  .pos3-money span{font-size:14px;font-weight:700;color:#64748b}
  .pos3-money .input{border:0!important;box-shadow:none!important;height:auto!important;padding:8px 0!important;flex:1;min-width:0;background:transparent}
  .pos3-money .input:focus{outline:none}
  .pos3-totalbody{gap:0}
  .pos-3cards .pos-totalsbar{display:flex;flex-direction:column;background:transparent;border-radius:0;padding:0;text-align:left;gap:0}
  .pos-3cards .pos-totalsbar>div{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:11px 2px;border-bottom:1px solid #e2e8f0}
  .pos-3cards .pos-totalsbar span{font-size:14.5px;font-weight:600;color:#64748b}
  .pos-3cards .pos-totalsbar b{font-size:16.5px;font-weight:900;color:#0f172a;margin-top:0;white-space:nowrap}
  .pos-3cards .pos-totalsbar>.pos3-payable{flex-direction:column;align-items:flex-start;gap:2px;background:#059669;border:0;border-radius:12px;padding:13px 16px;margin:12px 0 2px}
  .pos-3cards .pos-totalsbar>.pos3-payable span{color:#fff;font-size:14px;font-weight:700}
  .pos-3cards .pos-totalsbar>.pos3-payable b{color:#fff;font-size:24px;font-weight:900}
  .pos-3cards .pos-totalsbar>.pos3-remaining{flex-direction:column;align-items:flex-start;gap:2px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:13px 16px;margin-top:12px}
  .pos-3cards .pos-totalsbar>.pos3-remaining span{color:#dc2626;font-size:14px;font-weight:700}
  .pos-3cards .pos-totalsbar>.pos3-remaining b{color:#dc2626;font-size:24px;font-weight:900}
  .pos3-actions{display:flex;gap:10px;margin-top:auto;padding-top:16px}
  .pos3-actions .btn-cancel-red,.pos3-actions .pos-save{flex:1;justify-content:center;min-height:42px;border-radius:10px;padding:.55rem .9rem;font-size:15px;font-weight:800;line-height:1.2}
  @media (max-width:1023px){main:has(.pos-3cards){height:auto;overflow:visible}body:has(.pos-3cards){overflow:auto}.pos-3cards{grid-template-columns:1fr;height:auto}.pos3-cartwrap{min-height:300px}.pos3-exchange-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.pos3-paybody{overflow:visible}}
  @media (min-width:640px){
    .form-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
    .form-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}
    .form-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}
    .form-span-2{grid-column:span 2}
    .form-span-3{grid-column:span 3}
    .form-span-all{grid-column:1/-1}
  }
  @media (min-width:1024px){
    /* Normal professional scroll: page khud scroll hoga, kuch kata/chhupa nahi rahega */
    main:has(.form-page,.index-page,.show-page){height:auto;min-height:calc(100dvh - 69px);overflow:visible;padding:10px 16px}
    .form-page{min-height:0}
    .form-card{overflow:visible}
    .form-page .img-field{display:flex;flex-direction:column}
    .form-page .img-box{min-height:104px}
    .form-page .img-box>img{height:118px;min-height:104px}
  }

  /* Index + Show pages: normal page scroll, table sirf side par (horizontal) scroll; Show pro level */
  .index-page,.show-page{display:flex;flex-direction:column;gap:10px}
  .show-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;background:#fff;border:1px solid #e2e8f0;border-left:5px solid #059669;border-radius:14px;padding:10px 16px;color:#071f4d}
  .show-card-head{border:0;border-left:5px solid #059669;border-bottom:1px solid #e2e8f0;border-radius:0;padding:14px 18px;justify-content:flex-start}
  .show-img{width:88px;height:88px;border-radius:12px;object-fit:cover;border:1px solid #e2e8f0;background:#f8fafc;display:block}
  .show-img-empty{width:88px;height:88px;border:2px dashed #cbd5e1;border-radius:12px;background:#f8fafc;display:flex;align-items:center;justify-content:center;color:#94a3b8}
  .show-img-empty .btn-ic{width:26px;height:26px}
  .detail-table{width:100%;border-collapse:collapse;font-size:13.5px}
  .detail-table th{text-align:left;font-weight:600;color:#64748b;padding:7px 10px 7px 0;border-bottom:1px solid #f1f5f9;white-space:nowrap;vertical-align:top}
  .detail-table td{text-align:right;font-weight:700;color:#0f172a;padding:7px 0;border-bottom:1px solid #f1f5f9}
  .detail-table tr:last-child th,.detail-table tr:last-child td{border-bottom:0}
  .show-head h2,.show-title{font-size:19px;font-weight:800;color:#071f4d;line-height:1.2}
  .show-head p,.show-sub{font-size:12.5px;color:#64748b;margin-top:2px}
  .show-head .btn-light{background:#f1f5f9;color:#0f2a52;border:1px solid #cbd5e1}
  .show-head .btn-light:hover{background:#ecfdf5;color:#047857;border-color:#059669}
  .index-page .p-5,.show-page .p-5{padding:12px 16px}
  .index-page .p-6,.show-page .p-6{padding:14px 16px}
  .index-page .mb-4,.index-page .mb-5,.index-page .mt-6,.show-page .mt-4{margin-top:0;margin-bottom:0}
  .index-page .text-3xl,.show-page .text-3xl{font-size:22px}
  .index-page .text-xl,.show-page .text-xl{font-size:17px}
  @media (min-width:1024px){
    body:has(.form-page,.index-page,.show-page){overflow-y:auto}
    .index-page,.show-page{height:auto;min-height:0}
    .index-page>.card:last-child,.show-page>.card:last-child{display:flex;flex-direction:column}
    .index-page .overflow-x-auto,.show-page .overflow-x-auto{overflow-x:auto;overflow-y:visible;scrollbar-width:auto}
    .index-page thead th,.show-page thead th{background:#f8fafc}
    .show-body>.card{overflow:visible}
  }
  /* Reports/Expenses Design 1 Classic Navy Card: scroll allowed */
  .scroll-page{display:flex;flex-direction:column;gap:14px}
  .scroll-page .page-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;background:#071f4d;border-radius:16px;padding:18px 22px;color:#fff;box-shadow:0 8px 22px rgba(7,31,77,.16)}
  .scroll-page .page-head h2{font-size:26px;font-weight:800;color:#fff;line-height:1.15}
  .scroll-page .page-head p{font-size:13px;color:#bfdbfe;margin-top:3px}
  .scroll-page .page-head .btn-primary{background:#059669;border-color:#059669;padding:10px 22px;border-radius:10px;font-size:14px}
  .scroll-page .pill-row{display:flex;flex-wrap:wrap;gap:8px}
  .scroll-page .pill{display:inline-flex;align-items:center;padding:7px 16px;border-radius:999px;background:#fff;border:1px solid #e2e8f0;color:#0f172a;font-size:13px;font-weight:600;text-decoration:none}
  .scroll-page .pill:hover{border-color:#059669;color:#047857}
  .scroll-page .pill.active{background:#059669;border-color:#059669;color:#fff;font-weight:800}
  .scroll-page .filter-card label{font-size:13px;font-weight:600;color:#334155}
  .scroll-page .print-head{display:none}
  .scroll-page .stat-card{background:#fff;border:1px solid #e2e8f0;border-top:4px solid #059669;border-radius:14px;padding:14px 16px;box-shadow:0 1px 3px rgba(7,31,77,.06)}
  .scroll-page .stat-card.red{border-top-color:#dc2626}
  .scroll-page .stat-card.navy{border-top-color:#071f4d}
  .scroll-page .filter-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:14px 16px;box-shadow:0 1px 3px rgba(7,31,77,.06)}
  .scroll-page .table-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(7,31,77,.06)}
  .scroll-page thead th{position:sticky;top:0;background:#071f4d!important;color:#fff!important;z-index:3}
  .scroll-page tbody tr:nth-child(even){background:#f8fafc}
  .scroll-page tbody tr:hover{background:#ecfdf5}
  /* Cash Book Design 7 Floating Rounded: white rounded cards, scroll allowed */
  .cashbook-page .page-head{background:#fff;color:#0f172a;border-left:8px solid #10b981;border-radius:18px;box-shadow:0 10px 26px rgba(7,31,77,.10)}
  .cashbook-page .page-head h2{color:#0f172a}
  .cashbook-page .page-head p{color:#64748b}
  .cashbook-page .stat-card,.cashbook-page .filter-card{border-radius:18px;box-shadow:0 10px 26px rgba(7,31,77,.08)}
  .cashbook-page .table-card{border-radius:18px;box-shadow:0 10px 26px rgba(7,31,77,.08)}
  .btn-whatsapp{display:inline-flex;align-items:center;gap:6px;background:#25d366;border:1px solid #1eb85a;color:#fff;font-weight:800;border-radius:10px;padding:8px 16px;font-size:13px;text-decoration:none}
  .btn-whatsapp:hover{background:#1eb85a;color:#fff}
  .icon-btn.whatsapp{background:#e9fbeF;border-color:#25d366;color:#128c4a}
  @media print{.cashbook-page .no-print{display:none!important}}
  @media print{.index-page,.show-page,.scroll-page{height:auto!important;display:block}main:has(.index-page,.show-page){height:auto!important;overflow:visible!important}}

  /* Dropdown sirf select: field editable nahi, search list ke andar hai */
  .search-select{position:relative;display:block;width:100%;min-width:0}
  .search-select>select{display:none!important}
  .search-select .ss-input{width:100%;padding-right:34px!important;cursor:pointer;text-overflow:ellipsis}
  .search-select .ss-chev{position:absolute;right:12px;top:50%;transform:translateY(-58%);color:#059669;font-size:17px;font-weight:900;pointer-events:none;line-height:1}
  /* List body par fixed (portal) hai: table/card ke overflow ke neeche kabhi hide nahi hogi */
  .ss-list{position:fixed;z-index:9999;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 16px 36px rgba(7,31,77,.28);max-height:320px;overflow:hidden;padding:0;display:flex;flex-direction:column}
  .ss-list[hidden]{display:none}
  .ss-search{margin:8px 8px 4px;padding:9px 11px;border:1px solid #cbd5e1;border-radius:9px;font-size:14px;font-weight:600;outline:none}
  .ss-search:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.18)}
  .ss-items{overflow-y:auto;padding:4px}
  .ss-item{display:block;width:100%;text-align:left;padding:9px 11px;border-radius:8px;font-size:14px;font-weight:600;color:#0f172a;background:#fff;border:0;cursor:pointer;white-space:normal}
  .ss-item:hover,.ss-item.active{background:#ecfdf5;color:#065f46}
  .ss-item.selected{font-weight:900;color:#047857}
  .ss-none{padding:9px 10px;font-size:13px;font-weight:600;color:#94a3b8}
  .search-select.ss-disabled{opacity:.55}
  .search-select.ss-disabled .ss-input{cursor:not-allowed}
  @media (max-width:639px){
    .form-actions{margin-left:0;width:100%}
    .form-actions>*{flex:1}
  }
</style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<div class="flex min-h-screen">
  @php $hideSidebar = request()->routeIs('sales.create','customers.show','customer-ledger.index'); $initials = collect(explode(' ', trim(auth()->user()->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join(''); @endphp
  @unless($hideSidebar)
  <aside class="sb fixed inset-y-0 left-0 z-30 hidden w-64 flex-col lg:flex">
    <div class="sb-brand">
      <img src="{{ \App\Models\Setting::logoUrl() }}" alt="{{ \App\Models\Setting::softwareName() }}" class="sb-logo">
      <div class="min-w-0">
        <p class="sb-sub">{{ \App\Models\Setting::softwareSubtitle() }}</p>
      </div>
    </div>
    <nav class="sb-nav flex-1 space-y-1 overflow-y-auto px-3 pt-3 pb-3">
      @can('dashboard.view')<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg> Dashboard</a>@endcan
      @can('sales.create')<a href="{{ route('sales.create') }}" class="nav-link {{ request()->routeIs('sales.create') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg> POS Sale</a>@endcan
      @can('customers.view')<a href="{{ route('customer-ledger.index') }}" class="nav-link {{ request()->routeIs('customer-ledger.index','customers.show') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/></svg> Customer Ledger</a>@endcan
      @can('warranty.view')<a href="{{ route('warranties.index') }}" class="nav-link {{ request()->routeIs('warranties.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6z"/><path d="m9 12 2 2 4-4"/></svg> Warranty</a>@endcan
      @canany(['products.view','inventory.view','brands.view','categories.view'])
      <div class="sb-group {{ (request()->routeIs('products.*','inventory.*','brands.*','categories.*')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('products.*','inventory.*','brands.*','categories.*')) ? 'true' : 'false' }}"><span class="sb-chip">P</span> Products &amp; Stock <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('products.view')<a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg> Products</a>@endcan
          @can('inventory.view')<a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l9-6 9 6v12"/><path d="M7 21v-8h10v8M7 17h10"/></svg> Inventory</a>@endcan
          @can('brands.view')<a href="{{ route('brands.index') }}" class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2H2v10l9.3 9.3a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4z"/><circle cx="7" cy="7" r="1.5"/></svg> Brands</a>@endcan
          @can('categories.view')<a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg> Categories</a>@endcan
        </div>
      </div>
      @endcanany
      @canany(['suppliers.view','purchases.view'])
      <div class="sb-group {{ (request()->routeIs('suppliers.*','purchases.*')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('suppliers.*','purchases.*')) ? 'true' : 'false' }}"><span class="sb-chip">S</span> Suppliers &amp; Purchases <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('suppliers.view')<a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-6h6v6M3 21h18"/></svg> Suppliers</a>@endcan
          @can('purchases.view')<a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.4 12.4A2 2 0 0 0 9.4 18h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="19" cy="21" r="1"/></svg> Purchases</a>@endcan
        </div>
      </div>
      @endcanany
      @canany(['customers.view','sales.create','sales.view'])
      <div class="sb-group {{ (request()->routeIs('customers.index','customers.create','customers.edit','sales.index','sales.show')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('customers.index','customers.create','customers.edit','sales.index','sales.show')) ? 'true' : 'false' }}"><span class="sb-chip">C</span> Customers &amp; Sales <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('customers.view')<a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.index','customers.create','customers.edit') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 6.3M18.5 15.4c1.6.7 2.7 2.2 3 4.6"/></svg> Customers</a>@endcan
          @can('sales.view')<a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.index') || request()->routeIs('sales.show') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 7h6M9 11h6"/></svg> Sales</a>@endcan
        </div>
      </div>
      @endcanany
      @canany(['exchanges.view','warranty.view'])
      <div class="sb-group {{ (request()->routeIs('old-batteries.*')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('old-batteries.*')) ? 'true' : 'false' }}"><span class="sb-chip">B</span> Battery Services <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('exchanges.view')<a href="{{ route('old-batteries.index') }}" class="nav-link {{ request()->routeIs('old-batteries.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h13l-3-3M20 17H7l3 3"/></svg> Old Battery Exchange</a>@endcan
        </div>
      </div>
      @endcanany
      @canany(['expenses.view','accounting.view','reports.view'])
      <div class="sb-group {{ (request()->routeIs('expenses.*','cash-book.*','reports.*')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('expenses.*','cash-book.*','reports.*')) ? 'true' : 'false' }}"><span class="sb-chip">A</span> Accounts <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('expenses.view')<a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20M17 6.5c-.8-1.2-2.6-2-5-2-3 0-5 1.6-5 3.8 0 5.4 10 3 10 7.4 0 2.2-2.2 3.8-5 3.8-2.6 0-4.4-.9-5.2-2.3"/></svg> Expenses</a>@endcan
          @can('accounting.view')<a href="{{ route('cash-book.index') }}" class="nav-link {{ request()->routeIs('cash-book.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/></svg> Cash Book</a>@endcan
          @can('reports.view')<a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15v3M12 10v8M17 6v12"/></svg> Reports</a>@endcan
        </div>
      </div>
      @endcanany
      
      <div class="sb-group {{ (request()->routeIs('users.*','profile.*','settings.*','backup.*')) ? 'open' : '' }}" data-sb-group>
        <button type="button" class="sb-group-btn" data-sb-group-btn aria-expanded="{{ (request()->routeIs('users.*','profile.*','settings.*','backup.*')) ? 'true' : 'false' }}"><span class="sb-chip">S</span> System <svg class="sb-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="sb-group-links">
          @can('users.view')<a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 6.3M18.5 15.4c1.6.7 2.7 2.2 3 4.6"/></svg> Users</a>@endcan
          <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg> My Profile</a>
          @can('settings.view')<a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.9 2.9l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.9-2.9l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.9-2.9l.1.1a1.7 1.7 0 0 0 1.9.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.9 2.9l-.1.1a1.7 1.7 0 0 0-.3 1.9v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.7 1.7 0 0 0-1.4 1z"/></svg> Settings</a>@endcan
          @if(auth()->user()->can('backup.manage') || auth()->user()->hasRole('Super Admin'))<a href="{{ route('backup.index') }}" class="nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg> Backup</a>@endif
        </div>
      </div>
    </nav>
  </aside>
  @endunless
  <div class="min-w-0 flex-1 {{ $hideSidebar ? '' : 'lg:pl-64' }}">
    @unless($hideSidebar)<header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
      <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
          <img src="{{ \App\Models\Setting::logoUrl() }}" class="h-11 w-11 rounded-full object-contain {{ $hideSidebar ? '' : 'lg:hidden' }}" alt="{{ \App\Models\Setting::softwareName() }}">
          <div><h1 class="text-lg font-bold text-[#071f4d]">@yield('title', 'Dashboard')</h1>
          <p class="text-xs text-slate-500">{{ \App\Models\Setting::softwareName() }}</p></div>
        </div>
        <div class="dd-wrap" id="userDropdown">
          <button type="button" class="dd-btn" id="userDropdownBtn" aria-haspopup="true" aria-expanded="false">
            @if(auth()->user()->avatarUrl())<img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="dd-avatar" style="object-fit:cover">@else<span class="dd-avatar">{{ $initials ?: 'U' }}</span>@endif
            <span class="hidden sm:block"><span class="dd-name">{{ auth()->user()->name }}</span><br><span class="dd-role">{{ auth()->user()->getRoleNames()->first() ?? 'User' }} • <span style="color:#94a3b8">●</span> Offline</span></span>
            <span class="dd-chev-wrap"><svg class="dd-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="dd-menu" role="menu">
            <div class="dd-head">
              @if(auth()->user()->avatarUrl())<img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="dd-avatar" style="object-fit:cover">@else<span class="dd-avatar">{{ $initials ?: 'U' }}</span>@endif
              <span class="min-w-0"><span class="dd-name">{{ auth()->user()->name }}</span><br><span class="dd-role">{{ auth()->user()->getRoleNames()->join(', ') }}</span></span>
            </div>
            <a href="{{ route('profile.edit') }}" class="dd-link" role="menuitem"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg> My Profile</a>
            @can('settings.view')<a href="{{ route('settings.index') }}" class="dd-link" role="menuitem"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.9 2.9l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.9-2.9l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.9-2.9l.1.1a1.7 1.7 0 0 0 1.9.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.9 2.9l-.1.1a1.7 1.7 0 0 0-.3 1.9v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.7 1.7 0 0 0-1.4 1z"/></svg> Settings</a>@endcan
            <a href="{{ route('home') }}" class="dd-link" role="menuitem"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg> Homepage</a>
            <div class="dd-sep"></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dd-link danger" role="menuitem"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg> Logout</button></form>
          </div>
        </div>
      </div>
      @unless($hideSidebar)<nav class="flex gap-2 overflow-x-auto px-4 pb-3 lg:hidden">
        <a href="{{ route('dashboard') }}" class="btn-light">Dashboard</a>
        @can('sales.create')<a href="{{ route('sales.create') }}" class="btn-light">POS Sale</a>@endcan
        @can('customers.view')<a href="{{ route('customer-ledger.index') }}" class="btn-light">Customer Ledger</a>@endcan
        @can('warranty.view')<a href="{{ route('warranties.index') }}" class="btn-light">Warranty</a>@endcan
        <details class="m-group" data-m-group><summary class="btn-light">Products &amp; Stock ▾</summary><div class="m-group-links">
            @can('products.view')<a href="{{ route('products.index') }}" class="btn-light">Products</a>@endcan
            @can('inventory.view')<a href="{{ route('inventory.index') }}" class="btn-light">Inventory</a>@endcan
            @can('brands.view')<a href="{{ route('brands.index') }}" class="btn-light">Brands</a>@endcan
            @can('categories.view')<a href="{{ route('categories.index') }}" class="btn-light">Categories</a>@endcan
          </div></details>
        <details class="m-group" data-m-group><summary class="btn-light">Suppliers &amp; Purchases ▾</summary><div class="m-group-links">
            @can('suppliers.view')<a href="{{ route('suppliers.index') }}" class="btn-light">Suppliers</a>@endcan
            @can('purchases.view')<a href="{{ route('purchases.index') }}" class="btn-light">Purchases</a>@endcan
          </div></details>
        <details class="m-group" data-m-group><summary class="btn-light">Customers &amp; Sales ▾</summary><div class="m-group-links">
            @can('customers.view')<a href="{{ route('customers.index') }}" class="btn-light">Customers</a>@endcan
            @can('sales.view')<a href="{{ route('sales.index') }}" class="btn-light">Sales</a>@endcan
          </div></details>
        <details class="m-group" data-m-group><summary class="btn-light">Battery Services ▾</summary><div class="m-group-links">
            @can('exchanges.view')<a href="{{ route('old-batteries.index') }}" class="btn-light">Old Battery Exchange</a>@endcan
          </div></details>
        <details class="m-group" data-m-group><summary class="btn-light">Accounts ▾</summary><div class="m-group-links">
            @can('expenses.view')<a href="{{ route('expenses.index') }}" class="btn-light">Expenses</a>@endcan
            @can('accounting.view')<a href="{{ route('cash-book.index') }}" class="btn-light">Cash Book</a>@endcan
            @can('reports.view')<a href="{{ route('reports.index') }}" class="btn-light">Reports</a>@endcan
          </div></details>
        <details class="m-group" data-m-group><summary class="btn-light">System ▾</summary><div class="m-group-links">
            @can('users.view')<a href="{{ route('users.index') }}" class="btn-light">Users</a>@endcan
            <a href="{{ route('profile.edit') }}" class="btn-light">My Profile</a>
            @can('settings.view')<a href="{{ route('settings.index') }}" class="btn-light">Settings</a>@endcan
            @if(auth()->user()->can('backup.manage') || auth()->user()->hasRole('Super Admin'))<a href="{{ route('backup.index') }}" class="btn-light">Backup</a>@endif
          </div></details>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-light text-red-600">Logout</button></form>
      </nav>@endunless
    </header>@endunless
    <main class="mx-auto {{ $hideSidebar ? 'max-w-[1700px]' : 'max-w-[1500px]' }} p-4 sm:p-6">
      @if(session('success'))<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
<script>
(function(){var w=document.getElementById('userDropdown'),b=document.getElementById('userDropdownBtn');if(!w||!b)return;
b.addEventListener('click',function(e){e.stopPropagation();var o=w.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.addEventListener('click',function(e){if(!w.contains(e.target)){w.classList.remove('open');b.setAttribute('aria-expanded','false');}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){w.classList.remove('open');b.setAttribute('aria-expanded','false');}});})();
</script>

<script>
document.querySelectorAll('[data-image-input]').forEach(function(input){
  input.addEventListener('change', function(){
    var file=input.files&&input.files[0]; if(!file)return;
    var box=input.closest('[data-image-box]'); if(!box)return;
    var preview=box.querySelector('[data-image-preview]');
    var empty=box.querySelector('[data-image-empty]');
    var change=box.querySelector('[data-image-change]');
    preview.src=URL.createObjectURL(file); preview.hidden=false;
    if(empty)empty.hidden=true; if(change)change.hidden=false;
    var field=input.closest('.img-field');
    var remove=field?field.querySelector('input[name=remove_image]'):null;
    if(remove)remove.checked=false;
  });
});
</script>

<script>
/* Sidebar dropdown groups: ek group khule to dusra band; active page wala group server se khula ata hai */
document.querySelectorAll('[data-sb-group-btn]').forEach(function(btn){
  btn.addEventListener('click', function(){
    var group = btn.closest('[data-sb-group]');
    var wasOpen = group.classList.contains('open');
    document.querySelectorAll('[data-sb-group].open').forEach(function(g){
      g.classList.remove('open');
      var b = g.querySelector('[data-sb-group-btn]'); if(b) b.setAttribute('aria-expanded','false');
    });
    if(!wasOpen){ group.classList.add('open'); btn.setAttribute('aria-expanded','true'); }
  });
});
document.querySelectorAll('[data-m-group]').forEach(function(d){
  d.addEventListener('toggle', function(){
    if(d.open) document.querySelectorAll('[data-m-group][open]').forEach(function(o){ if(o!==d) o.open=false; });
  });
});
</script>

<script>
/* Poori software: Enter dabane par agla field (form waqt se pehle submit nahi hoga) */
document.addEventListener('keydown',function(e){
 if(e.key!=='Enter')return;
 var t=e.target;
 if(!t||!t.matches||!t.matches('input,select'))return;
 var type=(t.getAttribute('type')||'text').toLowerCase();
 if(['submit','button','checkbox','radio','file','hidden','image','reset'].indexOf(type)>-1)return;
 e.preventDefault();
 var scope=t.form||document;
 var els=Array.prototype.slice.call(scope.querySelectorAll('input,select,textarea,button[type="submit"],button:not([type])'));
 if(t.form&&t.form.id){Array.prototype.forEach.call(document.querySelectorAll('button[form="'+t.form.id+'"]'),function(b){if(els.indexOf(b)===-1)els.push(b);});}
 var fields=Array.prototype.filter.call(els,function(el){
  var ty=(el.getAttribute('type')||'').toLowerCase();
  return !el.disabled&&el.offsetParent!==null&&['hidden','checkbox','radio','file'].indexOf(ty)===-1;
 });
 var i=fields.indexOf(t);
 var next=fields[i+1];
 if(next){next.focus();if(next.select&&next.tagName==='INPUT')next.select();}
});
</script>

<script>
/* Poori software: dropdown sirf select — field mein type nahi, search list ke andar */
(function(){
function enhance(sel){
 if(!sel||sel.dataset.ssDone||sel.multiple||sel.hasAttribute('data-no-search'))return;
 sel.dataset.ssDone='1';
 var wrap=document.createElement('div');
 wrap.className='search-select'+(sel.disabled?' ss-disabled':'');
 if(sel.getAttribute('style'))wrap.setAttribute('style',sel.getAttribute('style'));
 sel.parentNode.insertBefore(wrap,sel);wrap.appendChild(sel);
 var input=document.createElement('input');
 input.type='text';input.autocomplete='off';input.spellcheck=false;input.readOnly=true;
 input.className=(sel.className||'input')+' ss-input';
 input.disabled=sel.disabled;
 input.setAttribute('role','combobox');input.setAttribute('aria-expanded','false');
 if(sel.id){input.id=sel.id+'-search';var lab=document.querySelector('label[for="'+sel.id+'"]');if(lab)lab.setAttribute('for',input.id);}
 var chev=document.createElement('span');chev.className='ss-chev';chev.textContent='\u2304';chev.setAttribute('aria-hidden','true');
 var list=document.createElement('div');list.className='ss-list';list.hidden=true;list.setAttribute('role','listbox');
 var search=document.createElement('input');search.type='text';search.className='ss-search';search.placeholder='Search karen...';search.autocomplete='off';search.spellcheck=false;search.setAttribute('aria-label','Search');
 var itemsBox=document.createElement('div');itemsBox.className='ss-items';
 list.appendChild(search);list.appendChild(itemsBox);
 wrap.appendChild(input);wrap.appendChild(chev);document.body.appendChild(list);
 var required=sel.required;if(required)sel.required=false;
 function label(){var o=sel.options[sel.selectedIndex];return o?o.text.trim():'';}
 function sync(){input.value=label();}
 sync();
 var origFocus=sel.focus.bind(sel);
 sel.focus=function(){input.focus();};
 var suppressOpen=false;
 function close(){list.hidden=true;input.setAttribute('aria-expanded','false');}
 function open(){if(sel.disabled)return;search.value='';render('');search.focus();}
 function place(){
   var r=input.getBoundingClientRect();
   var w=Math.min(Math.max(r.width,Math.min(320,window.innerWidth-16)),window.innerWidth-16);
   list.style.width=w+'px';
   list.style.left=Math.max(8,Math.min(r.left,window.innerWidth-w-8))+'px';
   var below=window.innerHeight-r.bottom-8, above=r.top-8;
   if(below<180&&above>below){list.style.top='auto';list.style.bottom=(window.innerHeight-r.top+4)+'px';list.style.maxHeight=Math.min(320,above-4)+'px';}
   else{list.style.bottom='auto';list.style.top=(r.bottom+4)+'px';list.style.maxHeight=Math.min(320,Math.max(120,below-4))+'px';}
 }
 window.addEventListener('resize',function(){if(!list.hidden)place();});
 document.addEventListener('scroll',function(){if(!list.hidden)place();},true);
 function pick(opt){
   sel.value=opt.value;sync();close();input.setCustomValidity('');suppressOpen=true;input.focus();setTimeout(function(){suppressOpen=false;},0);
   sel.dispatchEvent(new Event('input',{bubbles:true}));
   sel.dispatchEvent(new Event('change',{bubbles:true}));
 }
 function render(q){
   q=(q||'').trim().toLowerCase();itemsBox.innerHTML='';var shown=0;
   Array.prototype.forEach.call(sel.options,function(o){
     if(o.disabled&&o.value!=='')return;
     if(q&&o.text.toLowerCase().indexOf(q)===-1)return;
     var b=document.createElement('button');b.type='button';b.className='ss-item'+(o.selected?' selected':'');
     b.textContent=o.text.trim();b.setAttribute('role','option');
     b.addEventListener('mousedown',function(e){e.preventDefault();pick(o);});
     itemsBox.appendChild(b);shown++;
   });
   if(!shown){var d=document.createElement('div');d.className='ss-none';d.textContent='Koi option nahi mila';itemsBox.appendChild(d);}
   list.hidden=false;place();input.setAttribute('aria-expanded','true');
 }
 input.addEventListener('focus',function(){sync();if(!suppressOpen)open();});
 input.addEventListener('click',function(){if(list.hidden)open();});
 search.addEventListener('input',function(){input.setCustomValidity('');render(search.value);});
 search.addEventListener('blur',function(){setTimeout(function(){if(!list.contains(document.activeElement)){close();sync();}},120);});
 search.addEventListener('keydown',function(e){
   var items=Array.prototype.slice.call(list.querySelectorAll('.ss-item'));
   var i=items.findIndex(function(x){return x.classList.contains('active');});
   if(e.key==='ArrowDown'||e.key==='ArrowUp'){
     e.preventDefault();if(list.hidden)render(search.value);
     items=Array.prototype.slice.call(list.querySelectorAll('.ss-item'));if(!items.length)return;
     i=e.key==='ArrowDown'?Math.min(i+1,items.length-1):Math.max(i-1,0);
     items.forEach(function(x){x.classList.remove('active');});items[i].classList.add('active');items[i].scrollIntoView({block:'nearest'});
   }else if(e.key==='Enter'&&!list.hidden&&items.length){
     var target=i>=0?items[i]:items[0];
     if(target){e.preventDefault();e.stopPropagation();target.dispatchEvent(new MouseEvent('mousedown',{bubbles:true}));}
   }else if(e.key==='Escape'){close();sync();suppressOpen=true;input.focus();setTimeout(function(){suppressOpen=false;},0);}
 });
 input.addEventListener('keydown',function(e){if(e.key==='ArrowDown'||e.key===' '){e.preventDefault();open();}});
 document.addEventListener('click',function(e){if(!wrap.contains(e.target)&&!list.contains(e.target))close();});
 if(required&&sel.form){
   sel.form.addEventListener('submit',function(e){
     if(!sel.value){e.preventDefault();input.setCustomValidity('Ye field select karen');input.reportValidity();input.focus();}
   });
 }
}
function scan(root){(root||document).querySelectorAll('select').forEach(enhance);}
scan(document);
new MutationObserver(function(muts){
 muts.forEach(function(m){m.addedNodes.forEach(function(n){
   if(n.nodeType!==1)return;
   if(n.tagName==='SELECT')enhance(n);else if(n.querySelectorAll)scan(n);
 });});
}).observe(document.body,{childList:true,subtree:true});
})();
</script>
</body></html>
