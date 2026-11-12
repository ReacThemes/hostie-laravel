@if (session('contact_status'))
    <div role="status" style="background:#e6f4ea;color:#1e6b34;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:15px;">{{ session('contact_status') }}</div>
@endif
@if ($errors->any())
    <div role="alert" style="background:#fdecea;color:#b3261e;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:14px;">
        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
{{-- honeypot: hidden from people, bots fill it in --}}
<div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
    <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
</div>
