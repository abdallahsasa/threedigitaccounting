<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Three Digit Software | طلب تفعيل اشتراك</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-800 min-h-screen flex flex-col justify-between items-center p-4 md:p-8 font-sans">

  <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden my-auto">
    <div class="bg-slate-800 text-white p-6 text-center border-b border-slate-700">
      <h1 class="text-2xl font-bold text-blue-400">Three Digit Software</h1>
      <p class="text-xs text-slate-300 mt-1">بوابة تفعيل اشتراك نظام إدارة محلات الموبايل والصيانة</p>
    </div>

    <div class="p-6 md:p-8">
      @if (session('submitted'))
        @php
          $sub = session('submitted');
          $waMsg = urlencode("مرحباً Three Digit Software، أرسلت طلب تفعيل:\nالمحل: {$sub->store_name}\nالاسم: {$sub->customer_name}\nكود الجهاز: {$sub->machine_id}\nرقم الحوالة: {$sub->transfer_number}\nالاشتراك: {$sub->plan_label}");
        @endphp
        <div class="text-center space-y-4 py-4">
          <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl font-bold">✓</div>
          <h2 class="text-xl font-bold text-slate-800">تم استلام طلب التفعيل بنجاح!</h2>
          <p class="text-sm text-slate-600">
            جاري التحقق من رقم الحوالة وإصدار مفتاح التفعيل الخاص بجهازك. يمكنك تسريع التفعيل عبر إرسال تأكيد على واتساب:
          </p>
          <a href="https://wa.me/{{ config('licensing.company_whatsapp') }}?text={{ $waMsg }}" target="_blank"
             class="inline-block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
            إرسال تأكيد عبر واتساب الآن
          </a>
          <a href="{{ route('public.form') }}" class="block text-xs text-blue-600 hover:underline pt-2">إرسال طلب آخر</a>
        </div>
      @else
        @if ($errors->any())
          <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-xl text-xs space-y-1">
            @foreach ($errors->all() as $err)
              <div>• {{ $err }}</div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('public.submit') }}" class="space-y-4">
          @csrf
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">اسم المحل *</label>
              <input name="store_name" value="{{ old('store_name') }}" required type="text" placeholder="مثال: موبايل الشام" class="w-full border border-slate-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">اسم الزبون *</label>
              <input name="customer_name" value="{{ old('customer_name') }}" required type="text" placeholder="الاسم الكامل" class="w-full border border-slate-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">رقم الهاتف / واتساب *</label>
              <input name="customer_phone" value="{{ old('customer_phone') }}" required type="tel" dir="ltr" placeholder="09XXXXXXXX" class="w-full border border-slate-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">رقم الحوالة المالية *</label>
              <input name="transfer_number" value="{{ old('transfer_number') }}" required type="text" dir="ltr" placeholder="رقم إشعار الحوالة" class="w-full border border-slate-300 rounded-xl p-3 text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">الكود الظاهر في البرنامج (Device ID) *</label>
            <input name="machine_id" value="{{ old('machine_id') }}" required type="text" dir="ltr" placeholder="مثال: A8F39C12B401" class="w-full border border-slate-300 rounded-xl p-3 text-sm font-mono uppercase bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none" />
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">نوع الاشتراك المطلوب *</label>
            <div class="grid grid-cols-3 gap-3">
              <label class="cursor-pointer">
                <input type="radio" name="plan_type" value="MONTHLY" class="peer hidden" />
                <div class="p-3 text-center rounded-xl border border-slate-300 text-xs md:text-sm font-bold peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition">
                  شهري (30 يوم)
                </div>
              </label>
              <label class="cursor-pointer">
                <input type="radio" name="plan_type" value="YEARLY" checked class="peer hidden" />
                <div class="p-3 text-center rounded-xl border border-slate-300 text-xs md:text-sm font-bold peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition">
                  سنوي (365 يوم)
                </div>
              </label>
              <label class="cursor-pointer">
                <input type="radio" name="plan_type" value="LIFETIME" class="peer hidden" />
                <div class="p-3 text-center rounded-xl border border-slate-300 text-xs md:text-sm font-bold peer-checked:bg-amber-600 peer-checked:text-white peer-checked:border-amber-600 transition">
                  دائم (مدى الحياة)
                </div>
              </label>
            </div>
          </div>

          <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition cursor-pointer">
            إرسال طلب التفعيل
          </button>
        </form>
      @endif
    </div>
  </div>

  <footer class="text-slate-400 text-xs text-center pt-4">
    Powered by <a href="https://threedigitsoftware.com" target="_blank" class="text-blue-400 hover:underline">threedigitsoftware.com</a>
  </footer>
</body>
</html>
