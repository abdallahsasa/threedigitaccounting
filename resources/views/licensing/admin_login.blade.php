<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تسجيل دخول الإدارة | Three Digit Software</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans">
  <form method="POST" action="{{ route('admin.login') }}" class="bg-white p-8 rounded-2xl shadow-2xl max-w-sm w-full space-y-4">
    @csrf
    <h2 class="text-xl font-bold text-center text-slate-800">لوحة إدارة التراخيص</h2>
    <p class="text-xs text-center text-slate-500">Three Digit Software Admin</p>

    @if ($errors->any())
      <div class="p-2.5 bg-red-50 text-red-600 text-xs rounded-lg text-center font-bold">
        {{ $errors->first() }}
      </div>
    @endif

    <input type="password" name="password" required autofocus placeholder="كلمة مرور الإدارة"
           class="w-full border border-slate-300 rounded-xl p-3 text-sm outline-none focus:ring-2 focus:ring-blue-500" />
    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl cursor-pointer">
      دخول للوحة التحكم
    </button>
  </form>
</body>
</html>
