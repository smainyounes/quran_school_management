@props(['action', 'name'])
<form method="post" action="{{ $action }}" data-confirm="ستتوقف كلمة المرور الحالية لـ {{ $name }} عن العمل، وتظهر لك كلمة جديدة." data-yes-label="أنشئ كلمة مرور">@csrf<button class="quiet">كلمة مرور جديدة</button></form>
