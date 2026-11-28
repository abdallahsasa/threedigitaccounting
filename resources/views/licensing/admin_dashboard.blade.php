<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة إدارة الاشتراكات | Three Digit Software</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-800 min-h-screen font-sans">
  <div class="max-w-7xl mx-auto p-4 md:p-6 space-y-6">

    <!-- Top Bar -->
    <div class="bg-slate-800 text-white p-5 rounded-2xl border border-slate-700 flex flex-wrap justify-between items-center gap-4">
      <div>
        <h1 class="text-xl font-bold text-blue-400">Three Digit Software - إدارة الاشتراكات والحوالات</h1>
        <p class="text-xs text-slate-400 mt-1">
          طلبات بانتظار التفعيل: <strong class="text-amber-400">{{ $pendingCount }}</strong> |
          اشتراكات فعّالة: <strong class="text-emerald-400">{{ $activeCount }}</strong>
        </p>
      </div>
      <div class="flex gap-2 items-center">
        <a href="{{ route('public.form') }}" target="_blank" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-xs font-bold">
          فتح واجهة الزبائن ↗
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="px-3 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-xs font-bold cursor-pointer">
            تسجيل خروج
          </button>
        </form>
      </div>
    </div>

    @if (session('success'))
      <div class="p-3 bg-emerald-500/20 border border-emerald-500 text-emerald-200 rounded-xl text-xs font-bold text-center">
        {{ session('success') }}
      </div>
    @endif

    <!-- إصدار مفتاح مباشر من الإدارة -->
    <details class="bg-white rounded-2xl shadow p-4">
      <summary class="font-bold text-sm text-blue-700 cursor-pointer">+ إصدار مفتاح مباشر لزبون (بدون انتظار فورم الزبائن)</summary>
      <form method="POST" action="{{ route('admin.direct') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 mt-4 pt-3 border-t">
        @csrf
        <input name="store_name" required placeholder="اسم المحل" class="border rounded-lg p-2 text-xs" />
        <input name="customer_name" required placeholder="اسم الزبون" class="border rounded-lg p-2 text-xs" />
        <input name="customer_phone" required placeholder="رقم الهاتف" class="border rounded-lg p-2 text-xs" />
        <input name="machine_id" required placeholder="Device ID" dir="ltr" class="border rounded-lg p-2 text-xs font-mono uppercase" />
        <input name="transfer_number" required placeholder="رقم الحوالة" dir="ltr" class="border rounded-lg p-2 text-xs font-mono" />
        <div class="flex gap-2">
          <select name="plan_type" class="border rounded-lg p-2 text-xs flex-1">
            <option value="MONTHLY">شهري</option>
            <option value="YEARLY" selected>سنوي</option>
            <option value="LIFETIME">دائم</option>
          </select>
          <button type="submit" class="px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-bold cursor-pointer">توليد</button>
        </div>
      </form>
    </details>

    <!-- جدول المشتركين والحوالات -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
      <form method="GET" action="{{ route('admin.dashboard') }}" class="p-4 border-b flex flex-wrap justify-between items-center gap-3">
        <span class="font-bold text-slate-700">سجل الطلبات والمشتركين والحوالات</span>
        <div class="flex gap-2">
          <input name="q" value="{{ request('q') }}" type="text" placeholder="بحث باسم المحل، الزبون، الكود أو الحوالة..."
                 class="border border-slate-300 rounded-lg px-3 py-1.5 text-sm w-72 outline-none focus:ring-2 focus:ring-blue-500" />
          <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-bold cursor-pointer">بحث</button>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-xs md:text-sm">
          <thead class="bg-slate-50 border-b text-slate-600 text-xs">
            <tr>
              <th class="p-3 text-start">اسم المحل</th>
              <th class="p-3 text-start">الزبون / الهاتف</th>
              <th class="p-3 text-start">كود الجهاز</th>
              <th class="p-3 text-start">رقم الحوالة</th>
              <th class="p-3 text-center">الاشتراك</th>
              <th class="p-3 text-center">تاريخ التسجيل</th>
              <th class="p-3 text-center">تاريخ الانتهاء</th>
              <th class="p-3 text-center">الحالة</th>
              <th class="p-3 text-start">مفتاح التفعيل</th>
              <th class="p-3 text-center">إجراءات</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($records as $r)
              <tr class="hover:bg-slate-50">
                <td class="p-3 font-bold">{{ $r->store_name }}</td>
                <td class="p-3">
                  <div>{{ $r->customer_name }}</div>
                  <div class="text-[11px] text-slate-400" dir="ltr">{{ $r->customer_phone }}</div>
                </td>
                <td class="p-3 font-mono text-xs">{{ $r->machine_id }}</td>
                <td class="p-3 font-mono text-xs font-bold text-amber-700">{{ $r->transfer_number }}</td>
                <td class="p-3 text-center">
                  <span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded font-bold text-xs">{{ $r->plan_label }}</span>
                </td>
                <td class="p-3 text-center text-xs text-slate-500">{{ $r->reg_date ?? $r->created_at->format('Y-m-d') }}</td>
                <td class="p-3 text-center text-xs font-bold">{{ $r->expiry_date === 'LIFETIME' ? 'مدى الحياة' : ($r->expiry_date ?? '-') }}</td>
                <td class="p-3 text-center">
                  @if ($r->status === 'PENDING')
                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-xs font-bold">بانتظار التفعيل</span>
                  @elseif ($r->is_expired)
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-xs font-bold">منتهي</span>
                  @else
                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded text-xs font-bold">فعّال</span>
                  @endif
                </td>
                <td class="p-3 font-mono text-[11px] text-blue-700" dir="ltr">
                  {{ $r->activation_key ?? '---' }}
                </td>
                <td class="p-3 text-center">
                  <div class="flex items-center justify-center gap-1">
                    @if ($r->status === 'PENDING')
                      <form method="POST" action="{{ route('admin.approve', $r->id) }}">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-bold cursor-pointer">
                          تفعيل وإصدار
                        </button>
                      </form>
                    @else
                      <button onclick="navigator.clipboard.writeText('{{ $r->activation_key }}'); alert('تم نسخ المفتاح!')"
                              class="px-2 py-1 bg-slate-100 hover:bg-slate-200 rounded text-xs font-bold cursor-pointer">
                        نسخ
                      </button>
                      @php
                        $phone = preg_replace('/[^0-9]/', '', $r->customer_phone);
                        $replyMsg = urlencode("مرحباً {$r->customer_name}، تم تفعيل اشتراك ({$r->store_name}) بنجاح!\nمفتاح التفعيل الخاص بك:\n{$r->activation_key}\nتاريخ الانتهاء: {$r->expiry_date}");
                      @endphp
                      <a href="https://wa.me/{{ $phone }}?text={{ $replyMsg }}" target="_blank"
                         class="px-2 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded text-xs font-bold">
                        واتساب
                      </a>
                    @endif
                    <form method="POST" action="{{ route('admin.delete', $r->id) }}" onsubmit="return confirm('حذف هذا السجل؟')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-2 py-1 text-red-500 hover:bg-red-50 rounded text-xs cursor-pointer">✕</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="p-8 text-center text-slate-400">لا توجد طلبات مسجلة بعد.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
