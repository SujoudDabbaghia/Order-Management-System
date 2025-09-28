# Product & Order Management System

##  الهدف
مشروع لإدارة المنتجات والطلبات باستخدام PHP و MySQL مع تطبيق أنماط التصميم (Design Patterns) لتحسين هيكل الكود وقابليته للتوسع.

---

##  أنماط التصميم المطبقة

### 1. Repository Pattern
- **الوصف:** يعزل منطق التعامل مع قاعدة البيانات في طبقة مستقلة.
- **التطبيق:**  
  - `ProductRepository.php` و `OrderRepository.php` يحتويان جميع أوامر SQL.  
  - الـ Controllers تستدعي الـ Repositories بدل كتابة SQL مباشر.

### 2. Service Pattern
- **الوصف:** يضع منطق العمل (Business Logic) في طبقة خاصة.
- **التطبيق:**  
  - `OrderService.php` مسؤول عن حساب السعر الكلي والتحقق من الكميات قبل إنشاء الطلب.  
  - الـ Controller يستدعي الـ Service فقط.

### 3. Observer Pattern
- **الوصف:** تنفيذ أكشنات تلقائية عند وقوع حدث.
- **التطبيق:**  
  - عند إنشاء طلب جديد (`OrderCreatedEvent`) يتم إعلام `InventoryObserver` لتقليل الكمية، و`NotificationObserver` لإشعار الأدمن.  

### 4. Facade Pattern
- **الوصف:** واجهة موحدة وبسيطة لمجموعة وظائف معقدة.
- **التطبيق:**  
  - `ProductFacade.php` يقدم دوال مثل `getProductDetails($id)` التي تستخدم Repository + Service داخليًا وتعيد البيانات للـ Controller بشكل مباشر.  

### 5. Singleton Pattern
- **الوصف:** يضمن وجود نسخة واحدة فقط من كائن معين طوال فترة عمل النظام.
- **التطبيق:**  
  - `Database.php` يستخدم Singleton لإنشاء اتصال واحد فقط بقاعدة البيانات عبر `Database::getInstance()->getConnection()`.

---

##  الفائدة
- **Repository + Service** → فصل المسؤوليات (SRP).  
- **Observer** → جعل النظام مرن وسهل التوسعة (إضافة Observers جدد بدون تغيير الكود الأساسي).  
- **Facade** → واجهة بسيطة تخفي التعقيد.  
- **Singleton** → موارد أقل واتصال ثابت بقاعدة البيانات.

---
