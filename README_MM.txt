BIZTRACK - BUSINESS EXPENSE TRACKING SYSTEM
===========================================

ဒီ Project သည် လုပ်ငန်းတစ်ခု၏ ဝင်ငွေ၊ ထွက်ငွေများကို မှတ်တမ်းတင်ပြီး
လစဉ်/ရက်အလိုက် စာရင်းနှင့် Report ကြည့်နိုင်သော PHP + MySQL Web App ဖြစ်သည်။

အသုံးပြုထားသော နည်းပညာ
- PHP (PDO)
- MySQL
- HTML / CSS / JavaScript
- Chart.js (Dashboard chart အတွက် CDN)

လိုအပ်ချက်
- WampServer သို့မဟုတ် XAMPP
- PHP 7.4+ (PHP 8.x အကြံပြု)
- MySQL / MariaDB
- Browser

INSTALL လုပ်နည်း (WampServer)
1. ZIP ကို Extract လုပ်ပါ။
2. business_expense_tracking_system folder ကို WampServer ၏ www folder ထဲကူးပါ။
   ဥပမာ: C:\wamp64\www\business_expense_tracking_system
3. WampServer ကို Start လုပ်ပါ။ Apache နှင့် MySQL အစိမ်းရောင်ဖြစ်ပါစေ။
4. Browser မှ http://localhost/phpmyadmin ကိုဖွင့်ပါ။
5. Import ကိုနှိပ်ပြီး project ထဲက database/business_expense.sql ကိုရွေးကာ Go နှိပ်ပါ။
   SQL က business_expense database နှင့် tables များကို ဖန်တီးပေးမည်။
6. config/database.php ကိုဖွင့်ပါ။
   $host = 'localhost';
   $db   = 'business_expense';
   $user = 'root';
   $pass = '';
   မိမိ MySQL password ရှိပါက $pass တွင်ထည့်ပါ။
7. Browser မှ
   http://localhost/business_expense_tracking_system/setup.php
   ကိုဖွင့်ပါ။
8. ပထမဆုံး Admin အမည်၊ Email၊ Password (အနည်းဆုံး 8 လုံး) ထည့်ပြီး Create account လုပ်ပါ။
9. Login ဝင်ရန် http://localhost/business_expense_tracking_system/login.php
10. Setup ပြီးပါက setup.php ကို delete လုပ်ပါ (သို့) setup_done.php ဟု rename လုပ်ထားပါ။

အသုံးပြုပုံ
- Dashboard: လက်ရှိလ ဝင်ငွေ၊ ထွက်ငွေ၊ အသားတင်လက်ကျန်နှင့် Chart
- Transactions: ဝင်ငွေ/ထွက်ငွေ အသစ်ထည့်၊ ပြင်၊ ဖျက်၊ ရှာဖွေ၊ Filter
- Categories: Income / Expense အမျိုးအစားအသစ်ထည့်
- Reports: ရက်စွဲအပိုင်းအခြားရွေးပြီး Category breakdown နှင့် transaction detail ကြည့်၊ Print

Database အဓိက Tables
1. admins - Admin login အချက်အလက်
2. categories - Income / Expense အမျိုးအစားများ
3. transactions - ငွေဝင်ငွေထွက်မှတ်တမ်း

သတိပြုရန်
- Demo/Internship project အတွက် ရေးထားခြင်းဖြစ်သည်။
- Production သုံးမည်ဆိုပါက HTTPS, database backup, role permissions,
  audit log, stronger deployment configuration နှင့် testing ထပ်ဖြည့်ပါ။
- Chart.js နှင့် Google Fonts သည် အင်တာနက်ရှိမှ load ဖြစ်မည်။ အင်တာနက်မရှိလည်း
  အဓိက PHP function များကို သုံးနိုင်သော်လည်း chart/font များ မပေါ်နိုင်ပါ။


SECURITY FEATURES
-----------------
1. Secure Login: password_hash/password_verify, failed login ၅ ကြိမ်/၁၅ မိနစ် ကန့်သတ်ခြင်း၊ session_regenerate_id။
2. Prepared Statement: PDO prepare/execute နှင့် emulated prepares ပိတ်ထားခြင်း။
3. Session: strict mode, HttpOnly, SameSite; HTTPS တွင် Secure cookie။
4. User Permission:
   - Admin: အားလုံးလုပ်နိုင်သည်။
   - Accountant: Transaction ကြည့်/ထည့်/ပြင် နှင့် Report ကြည့်နိုင်သည်။
   - Viewer: Transaction နှင့် Report ကိုသာ ကြည့်နိုင်သည်။
   - Admin က Manage users မှ user အသစ်ဖန်တီးနိုင်သည်။
5. Database Security: Password hash, InnoDB foreign key, unique constraints, indexes, utf8mb4။

စမ်းသပ်ရန်
---------
Admin ဖြင့်ဝင်ပြီး Manage users မှ Accountant နှင့် Viewer account ဖန်တီးပါ။
Viewer သည် ဖတ်ရှုနိုင်သော်လည်း ထည့်/ပြင်/ဖျက် မလုပ်နိုင်ရပါ။
Accountant သည် Transaction ထည့်/ပြင်နိုင်သော်လည်း ဖျက်ခြင်းနှင့် Categories ကို မလုပ်နိုင်ရပါ။
Admin သည် အားလုံးလုပ်နိုင်ရပါမည်။

Database ကို production သုံးရာတွင် root account မသုံးဘဲ အခွင့်အရေးအနည်းဆုံးရှိသော MySQL user
ဖန်တီးပါ။ DB password ကို public GitHub ထဲမတင်ပါနှင့်။ HTTPS, backups, audit log နှင့်
server hardening လိုအပ်ပါသည်။

ဤ project သည် Internship/Learning demo ဖြစ်ပြီး production security အာမခံချက်မဟုတ်ပါ။
SQL schema အသစ်ကို import လုပ်ပါ။ အရင် database ရှိပြီးသားဆိုပါက backup ယူပြီးမှ update လုပ်ပါ။
Setup ပြီးပါက setup.php ကို ဖျက်ပါ။


အရင် version ရှိပြီးသား Database ကို Update လုပ်မယ်ဆိုရင်
---------------------------------------------------------
အရင်ဆုံး phpMyAdmin မှ Export လုပ်ပြီး database backup ယူပါ။
ပြီးရင် database/security_update_existing_db.sql ကို Import လုပ်ပါ။
ဒီ migration file ကို တစ်ကြိမ်သာ run လုပ်ပါ။ Fresh install ဆိုရင်
business_expense.sql ကိုသာ import လုပ်ပါ။
