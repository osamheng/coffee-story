# بيانات محاصيل البُن المستخرجة من `coffee.html`

أدخل كل صف كمنشور من نوع **محاصيل البُن** (`coffee_product`) في لوحة التحكم.

**الحقول المخصصة:** المنطقة · النوع · طريقة التجفيف · الارتفاع (م) · عرض في الصفحة الرئيسية

**الصور:** ارفع الملف من `wp-content/themes/hikayat-albun/assets/images/` وعيّنه كصورة بارزة.

| # | العنوان (Title) | Slug مقترح | المنطقة | النوع | طريقة التجفيف | الارتفاع (م) | الوصف (Excerpt/Content) | ملف الصورة | Featured Origin؟ | menu_order |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Haimi | `haimi` | AlHaima State | specialty coffee | Anaerobic | 2,300 | من أجود أنواع البن اليمني، ينمو في مناطق الحيمتين ويعكس التاريخ والتراث العريق لزراعة البن في اليمن. | `raw-coffee-basket.webp` | نعم (موصى به) | 1 |
| 2 | Harazi | `harazi` | Haraz | specialty coffee | Anaerobic | 1,700–2,300 | بن مختص من منطقة حراز، يجمع بين طريقة التجفيف اللاهوائية ومواصفات المحصول الموضحة هنا. | `unroasted-coffee-beans.webp` | لا | 2 |
| 3 | Matari | `matari` | Bani Matar | specialty coffee | Anaerobic | 1,700–2,300 | أحد أنواع البن اليمني الفاخر، يتميز بجودته العالية ونكهاته الغنية والمعقدة، وينتج في مديرية بني مطر ذات التربة الخصبة والمناخ الفريد. | `green-coffee-beans.webp` | نعم (موصى به) | 3 |
| 4 | Haimi Grade B | `haimi-grade-b` | AlHaima State | specialty coffee | Anaerobic | 2,300 | إصدار بدرجة B من البن الحيمي المختص، وتظهر طريقة معالجته وارتفاعه ضمن مواصفات هذه الدفعة. | `raw-coffee-basket.webp` | لا | 4 |
| 5 | Harazi Grade B | `harazi-grade-b` | Haraz | specialty coffee | Anaerobic | 1,700–2,300 | منطقة حراز تقدّم هذا الصنف بدرجة B ومعالجة لاهوائية، ضمن خيارات البن المختص اليمني. | `unroasted-coffee-beans.webp` | لا | 5 |
| 6 | Fine Coffee | `fine-coffee` | AlHaima State | fine coffee | Natural | 1,700–2,300 | صنف Fine Coffee من منطقة الحيمة، يُعرض بمعالجة طبيعية وبيانات ارتفاع واضحة لكل محصول. | `raw-coffee-basket.webp` | لا | 6 |
| 7 | Tijari Grade A | `tijari-grade-a` | Mix | Commercial | Natural | 1,500–2,000 | صنف تجاري Grade A بمعالجة طبيعية، بخيارات توريد تناسب احتياجات الأسواق والكميات المطلوبة. | `unroasted-coffee-beans.webp` | لا | 7 |
| 8 | Tijari Grade B | `tijari-grade-b` | Mix | Commercial | Natural | 1,500–2,000 | خيار تجاري بدرجة B ومعالجة طبيعية، مع توضيح المنطقة والارتفاع لتسهيل مقارنة الأصناف. | `green-coffee-beans.webp` | لا | 8 |

## ملاحظات الإدخال

1. بعد إضافة أول محصول أو عند تفعيل القالب، افتح **إعدادات → الروابط الدائمة** واضغط حفظ لتصفية قواعد إعادة الكتابة (إن لزم).
2. مسار الأرشيف: `/coffee/` (أرشيف `coffee_product`). أي صفحة قديمة بـ slug = `coffee` تُعاد تسميتها تلقائياً إلى `coffee-overview` لتجنب التعارض.
3. للمحاصيل الظاهرة في الرئيسية: فعّل **عرض في الصفحة الرئيسية (Featured Origin)** — يُفضّل تفعيلها لـ Haimi و Matari (وما شابههما). إن لم يُفعّل أي محصول، تظهر أحدث 3 محاصيل كـ fallback.
4. الترتيب في الأرشيف يعتمد على **ترتيب الصفحة (menu_order)** ثم تاريخ النشر.
