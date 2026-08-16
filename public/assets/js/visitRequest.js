document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('visit-form-validation');
    
    // تعريف عناصر الحقول
    const nameInput = document.getElementById('visitor-name');
    const phoneInput = document.getElementById('contact-phone');
    const emailInput = document.getElementById('visitor-email');
    const orgInput = document.getElementById('visitor-organization');
    const purposeTextarea = document.getElementById('visit-purpose');

    // تعريف عناصر الأخطاء
    const errorName = document.getElementById('error-visitor-name');
    const errorPhone = document.getElementById('error-contact-phone');
    const errorEmail = document.getElementById('error-visitor-email');
    const errorOrg = document.getElementById('error-visitor-org');
    const errorPurpose = document.getElementById('error-visit-purpose');

    /**
     * دالة مساعدة لإظهار الخطأ وتطبيق تنسيق Bulma is-danger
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

    // --- دوال التحقق الخاصة بكل حقل ---

    function validateName() {
        if (nameInput.value.trim().length < 5) {
            showValidationError(nameInput, errorName, 'الاسم يجب أن يحتوي على 5 أحرف على الأقل.');
            return false;
        }
        clearValidationError(nameInput, errorName);
        return true;
    }

    function validatePhone() {
        // التحقق من أن القيمة أرقام فقط وبطول بين 9 و 15
        const phonePattern = /^[0-9]{9,15}$/;
        if (!phonePattern.test(phoneInput.value.trim())) {
            showValidationError(phoneInput, errorPhone, 'الرجاء إدخال رقم هاتف صحيح (9-15 رقماً).');
            return false;
        }
        clearValidationError(phoneInput, errorPhone);
        return true;
    }

    function validateEmail() {
        // تعبير نمطي بسيط للتحقق من تنسيق البريد الإلكتروني
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 
        if (!emailPattern.test(emailInput.value.trim())) {
            showValidationError(emailInput, errorEmail, 'الرجاء إدخال بريد إلكتروني صالح.');
            return false;
        }
        clearValidationError(emailInput, errorEmail);
        return true;
    }

    function validateOrganization() {
        if (orgInput.value.trim().length < 3) {
            showValidationError(orgInput, errorOrg, 'الرجاء تحديد اسم الجهة بشكل واضح (3 أحرف على الأقل).');
            return false;
        }
        clearValidationError(orgInput, errorOrg);
        return true;
    }

    function validatePurpose() {
        if (purposeTextarea.value.trim().length < 20) {
            showValidationError(purposeTextarea, errorPurpose, 'الرجاء شرح هدف الزيارة بالتفصيل (20 حرفاً على الأقل).');
            return false;
        }
        clearValidationError(purposeTextarea, errorPurpose);
        return true;
    }

    // --- معالج حدث الإرسال ---

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // منع الإرسال التلقائي

        // تشغيل كل دوال التحقق
        const isNameValid = validateName();
        const isPhoneValid = validatePhone();
        const isEmailValid = validateEmail();
        const isOrgValid = validateOrganization();
        const isPurposeValid = validatePurpose();

        // إذا كانت جميع الحقول صحيحة، قم بالإرسال
        if (isNameValid && isPhoneValid && isEmailValid && isOrgValid && isPurposeValid) {
            alert('تم التحقق بنجاح! سيتم إرسال طلب الزيارة الآن.');
            //form.submit(); // ألغِ التعليق على هذا السطر للإرسال الفعلي
        } else {
            console.log('فشل التحقق من صحة النموذج.');
        }
    });

    // --- التحقق الفوري (Live Validation) عند الخروج من الحقل ---
    nameInput.addEventListener('blur', validateName);
    phoneInput.addEventListener('blur', validatePhone);
    emailInput.addEventListener('blur', validateEmail);
    orgInput.addEventListener('blur', validateOrganization);
    purposeTextarea.addEventListener('blur', validatePurpose);
});