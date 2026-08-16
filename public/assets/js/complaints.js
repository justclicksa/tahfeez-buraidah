document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('validation-form');
    
    // تعريف عناصر الحقول والأخطاء
    const nameInput = document.getElementById('full-name');
    const phoneInput = document.getElementById('contact-number');
    const messageTextarea = document.getElementById('complaint-suggestion');
    const userTypeControl = document.getElementById('user-type-control');

    const errorName = document.getElementById('error-name');
    const errorPhone = document.getElementById('error-phone');
    const errorUsertype = document.getElementById('error-usertype');
    const errorMessage = document.getElementById('error-message');

    /**
     * دالة مساعدة لإظهار الخطأ وتنسيق Bulma is-danger
     * @param {HTMLElement} inputElement - حقل الإدخال
     * @param {HTMLElement} errorElement - وسم الخطأ
     * @param {string} message - رسالة الخطأ
     */
    function showValidationError(inputElement, errorElement, message) {
        inputElement.classList.add('is-danger');
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }

    /**
     * دالة مساعدة لإخفاء الخطأ وإزالة تنسيق Bulma is-danger
     * @param {HTMLElement} inputElement - حقل الإدخال
     * @param {HTMLElement} errorElement - وسم الخطأ
     */
    function clearValidationError(inputElement, errorElement) {
        inputElement.classList.remove('is-danger');
        errorElement.style.display = 'none';
        errorElement.textContent = '';
    }

    /**
     * التحقق من صحة حقل الاسم
     * يتطلب على الأقل 4 أحرف
     */
    function validateName() {
        if (nameInput.value.trim().length < 4) {
            showValidationError(nameInput, errorName, 'الاسم يجب أن يحتوي على 4 أحرف على الأقل.');
            return false;
        }
        clearValidationError(nameInput, errorName);
        return true;
    }

    /**
     * التحقق من صحة حقل رقم التواصل
     * يتطلب أن يكون أرقاماً فقط وطولها بين 9 و 15
     */
    function validatePhone() {
        const phonePattern = /^[0-9]{9,15}$/;
        if (!phonePattern.test(phoneInput.value.trim())) {
            showValidationError(phoneInput, errorPhone, 'الرجاء إدخال رقم هاتف صحيح (9-15 رقماً).');
            return false;
        }
        clearValidationError(phoneInput, errorPhone);
        return true;
    }

    /**
     * التحقق من صحة حقل الشكوى/الاقتراح
     * يتطلب على الأقل 10 أحرف
     */
    function validateMessage() {
        if (messageTextarea.value.trim().length < 10) {
            showValidationError(messageTextarea, errorMessage, 'الرسالة يجب ألا تقل عن 10 أحرف.');
            return false;
        }
        clearValidationError(messageTextarea, errorMessage);
        return true;
    }

    /**
     * التحقق من حقل نوع المستخدم (الراديو)
     * يتطلب اختيار أحد الخيارات
     */
    function validateUserType() {
        // البحث عن أي زر راديو يحمل اسم "user_type" وتم اختياره
        const isChecked = document.querySelector('input[name="user_type"]:checked');
        
        // لا يمكننا إضافة is-danger مباشرة على الـ div لذا سنستخدم رسالة الخطأ فقط
        if (!isChecked) {
            errorUsertype.textContent = 'الرجاء تحديد نوع المستخدم.';
            errorUsertype.style.display = 'block';
            return false;
        }
        clearValidationError(userTypeControl, errorUsertype);
        return true;
    }


    // ربط دوال التحقق بحدث الإرسال للنموذج
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // منع الإرسال التلقائي

        // تشغيل كل دوال التحقق. استخدام && لضمان أن الكل يتم تشغيله قبل الإرسال.
        const isNameValid = validateName();
        const isPhoneValid = validatePhone();
        const isMessageValid = validateMessage();
        const isUserTypeValid = validateUserType();

        // إذا كانت جميع الحقول صحيحة، قم بالإرسال
        if (isNameValid && isPhoneValid && isMessageValid && isUserTypeValid) {
            alert('تم التحقق بنجاح! سيتم إرسال النموذج الآن.');
            //form.submit(); // ألغِ التعليق على هذا السطر للإرسال الفعلي
        } else {
            // يمكننا عرض رسالة عامة هنا إذا فشل التحقق
            console.log('فشل التحقق من صحة النموذج.');
        }
    });

    // إضافة التحقق الفوري (Live Validation) عند خروج المستخدم من الحقل
    nameInput.addEventListener('blur', validateName);
    phoneInput.addEventListener('blur', validatePhone);
    messageTextarea.addEventListener('blur', validateMessage);
    
    // لخيارات الراديو، نتحقق عند أي تغيير
    userTypeControl.addEventListener('change', validateUserType);
});