function toggleDarkMode() {
    // الوصول لجسم الصفحة مباشرة
    var body = document.body;
    
    // إضافة أو حذف كلاس الوضع الليلي
    body.classList.toggle("dark-mode-active");
    
    // تغيير نص الزر عشان تعرف إنه انضغط
    var btn = document.querySelector("button");
    if (body.classList.contains("dark-mode-active")) {
        btn.innerText = "Light Mode";
    } else {
        btn.innerText = "Dark Mode";
    }
}