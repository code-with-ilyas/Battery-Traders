@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="form-page">
  <div class="form-head"><div><h2 class="form-title">Company Settings</h2><p class="form-sub">Ye maloomat homepage, invoices aur reports par nazar ati hain — sab ek hi screen par</p></div>@can('settings.edit')<div class="form-actions"><a href="{{ route('dashboard') }}" class="btn-cancel-red">Cancel</a><button type="submit" form="settingsForm" class="btn-primary btn-sm"><x-btn-icon name="check"/> Save Settings</button></div>@endcan</div>
    @cannot('settings.edit')
      <p class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Aap settings dekh sakte hain, change sirf Super Admin kar sakta hai.</p>
    @endcannot
    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" id="settingsForm" class="form-card form-grid form-cols-4">
      @csrf @method('PUT')
      <div class="form-span-2" style="display:flex;align-items:center;gap:12px;background:linear-gradient(120deg,#041a33,#06332e);border-radius:14px;padding:10px 14px;flex-wrap:wrap">
        <img id="logoPreview" src="{{ \App\Models\Setting::logoUrl() }}" alt="Software Logo" style="width:56px;height:56px;border-radius:9999px;object-fit:contain;background:#fff;box-shadow:0 0 0 3px rgba(52,211,153,.6)">
        <div style="min-width:220px;flex:1">
          <p style="color:#fff;font-weight:800;font-size:15px">{{ $settings['software_name'] }}</p>
          <p style="color:#a7c4e2;font-size:12.5px;margin:3px 0 9px">Software ka logo yahan se change karen — sidebar, homepage aur login page par nazar ayega. PNG/JPG/SVG, max 5 MB, square logo best hai.</p>
          @can('settings.edit')
          <label for="logo" style="display:inline-flex;align-items:center;gap:7px;background:#10b981;color:#fff;font-weight:700;font-size:13px;border-radius:10px;padding:8px 14px;cursor:pointer">Logo Upload Karen</label>
          <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="hidden">
          @if(!empty($settings['company_logo']))
            <label style="color:#a7c4e2;font-size:12.5px;display:inline-flex;gap:6px;align-items:center;margin-left:12px;cursor:pointer"><input type="checkbox" name="remove_logo" value="1"> Logo remove (default SBT)</label>
          @endif
          @endcan
        </div>
      </div>
      <div class="form-span-2" style="display:flex;align-items:center;gap:12px;background:linear-gradient(120deg,#041a33,#06332e);border-radius:14px;padding:10px 14px;flex-wrap:wrap">
        <img id="faviconPreview" src="{{ \App\Models\Setting::faviconUrl() }}" alt="Favicon" style="width:44px;height:44px;border-radius:9999px;object-fit:contain;background:#fff;box-shadow:0 0 0 3px rgba(52,211,153,.6)">
        <div style="min-width:180px;flex:1">
          <p style="color:#fff;font-weight:800;font-size:15px">Favicon (Browser Tab Icon)</p>
          <p style="color:#a7c4e2;font-size:12.5px;margin:3px 0 9px">Browser tab wala chota icon yahan se upload karen — login, homepage aur dashboard teeno par nazar ayega. PNG/SVG/ICO, max 2 MB, square/circle icon best hai. Upload na ho to default circle SBT icon ayega.</p>
          @can('settings.edit')
          <label for="favicon" style="display:inline-flex;align-items:center;gap:7px;background:#10b981;color:#fff;font-weight:700;font-size:13px;border-radius:10px;padding:8px 14px;cursor:pointer">Favicon Upload Karen</label>
          <input id="favicon" name="favicon" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,image/x-icon,.ico" class="hidden">
          @if(!empty($settings['company_favicon']))
            <label style="color:#a7c4e2;font-size:12.5px;display:inline-flex;gap:6px;align-items:center;margin-left:12px;cursor:pointer"><input type="checkbox" name="remove_favicon" value="1"> Favicon remove (default circle SBT)</label>
          @endif
          @endcan
        </div>
      </div>
      <div><label class="label" for="software_name">Software Name</label><input id="software_name" name="software_name" type="text" value="{{ old('software_name', $settings['software_name']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="software_subtitle">Software Subtitle</label><input id="software_subtitle" name="software_subtitle" type="text" value="{{ old('software_subtitle', $settings['software_subtitle']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_name">Company Name</label><input id="company_name" name="company_name" type="text" value="{{ old('company_name', $settings['company_name']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_tagline">Tagline</label><input id="company_tagline" name="company_tagline" type="text" value="{{ old('company_tagline', $settings['company_tagline']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_address">Address</label><input id="company_address" name="company_address" type="text" dir="auto" style="unicode-bidi:isolate" value="{{ old('company_address', $settings['company_address']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_phone">Phone</label><input id="company_phone" name="company_phone" type="text" value="{{ old('company_phone', $settings['company_phone']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_whatsapp">WhatsApp</label><input id="company_whatsapp" name="company_whatsapp" type="text" value="{{ old('company_whatsapp', $settings['company_whatsapp']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="company_email">Email</label><input id="company_email" name="company_email" type="email" value="{{ old('company_email', $settings['company_email']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="bank_name">Bank Name</label><input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $settings['bank_name'] ?? '') }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="bank_account_title">Bank Account Title</label><input id="bank_account_title" name="bank_account_title" type="text" value="{{ old('bank_account_title', $settings['bank_account_title'] ?? '') }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="bank_iban">Bank IBAN</label><input id="bank_iban" name="bank_iban" type="text" value="{{ old('bank_iban', $settings['bank_iban'] ?? '') }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="currency">Currency</label><input id="currency" name="currency" type="text" value="{{ old('currency', $settings['currency']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="invoice_prefix">Invoice Prefix</label><input id="invoice_prefix" name="invoice_prefix" type="text" value="{{ old('invoice_prefix', $settings['invoice_prefix']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="tax_percent">Tax Percent (%)</label><input id="tax_percent" name="tax_percent" type="number" value="{{ old('tax_percent', $settings['tax_percent']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="default_warranty_months">Default Warranty (Months)</label><input id="default_warranty_months" name="default_warranty_months" type="number" value="{{ old('default_warranty_months', $settings['default_warranty_months']) }}" class="input" @cannot('settings.edit') disabled @endcannot></div>
      <div><label class="label" for="date_format">Date Format</label>
        <select id="date_format" name="date_format" class="input" @cannot('settings.edit') disabled @endcannot>
          @foreach(['d-m-Y' => 'DD-MM-YYYY', 'Y-m-d' => 'YYYY-MM-DD', 'd/m/Y' => 'DD/MM/YYYY'] as $value => $label)
            <option value="{{ $value }}" @selected(old('date_format', $settings['date_format']) === $value)>{{ $label }}</option>
          @endforeach
        </select></div>
    </form>
</div>
<script>
var logoInput=document.getElementById('logo');
if(logoInput){logoInput.addEventListener('change',function(e){var f=e.target.files[0];if(f){document.getElementById('logoPreview').src=URL.createObjectURL(f);}});}
var faviconInput=document.getElementById('favicon');
if(faviconInput){faviconInput.addEventListener('change',function(e){var f=e.target.files[0];if(f){document.getElementById('faviconPreview').src=URL.createObjectURL(f);}});}
</script>
@endsection
