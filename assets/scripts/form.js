(function () {
    'use strict';

    var config = window.kaokakaoForm || {};

    function formatPhoneNumber(rawValue) {
        var digits = rawValue.replace(/\D/g, '');

        if (digits.length === 0) {
            return '';
        }

        if (digits[0] === '8') {
            digits = '7' + digits.slice(1);
        } else if (digits[0] !== '7') {
            digits = '7' + digits;
        }

        if (digits.length > 11) {
            digits = digits.slice(0, 11);
        }

        var rest = digits.slice(1);
        var formatted = '+7';

        if (rest.length > 0) formatted += ' ' + rest.slice(0, 3);
        if (rest.length > 3) formatted += ' ' + rest.slice(3, 6);
        if (rest.length > 6) formatted += ' ' + rest.slice(6, 8);
        if (rest.length > 8) formatted += '-' + rest.slice(8, 10);

        return formatted.trim();
    }

    function initKaokakaoForm(form, options) {
        options = options || {};

        var submitBtn = form.querySelector('[data-form-submit]');
        var messageEl = form.querySelector('[data-form-message]');
        var errorName = form.querySelector('.error-name');
        var errorEmail = form.querySelector('.error-email');
        var errorPhone = form.querySelector('.error-phone');
        var errorAgree = form.querySelector('.error-agree');
        var nameInput = form.querySelector('input[name="name"]');
        var emailInput = form.querySelector('input[name="email"]');
        var phoneInput = form.querySelector('input[name="phone"]');
        var agreePrivacyInput = form.querySelector('input[name="agree_privacy"]');
        var botcheckInput = form.querySelector('input[name="botcheck"]');
        var submitTextDefault = options.submitTextDefault || 'Отправить';
        var isSubmitting = false;

        function clearErrors() {
            if (errorName) errorName.textContent = '';
            if (errorEmail) errorEmail.textContent = '';
            if (errorPhone) errorPhone.textContent = '';
            if (errorAgree) errorAgree.textContent = '';
            hideMessage();
        }

        function showMessage(text, type) {
            if (!messageEl) return;
            messageEl.textContent = text;
            messageEl.hidden = false;
            messageEl.classList.remove('is-success', 'is-error');
            messageEl.classList.add(type === 'success' ? 'is-success' : 'is-error');
        }

        function hideMessage() {
            if (!messageEl) return;
            messageEl.hidden = true;
            messageEl.textContent = '';
            messageEl.classList.remove('is-success', 'is-error');
        }

        function setFieldErrors(errors) {
            if (!errors) return;

            if (errors.name && errorName) errorName.textContent = errors.name;
            if (errors.email && errorEmail) errorEmail.textContent = errors.email;
            if (errors.phone && errorPhone) errorPhone.textContent = errors.phone;
            if (errors.agree && errorAgree) errorAgree.textContent = errors.agree;
        }

        function validateForm() {
            var isValid = true;
            clearErrors();

            var nameValue = nameInput ? nameInput.value.trim() : '';
            var emailValue = emailInput ? emailInput.value.trim() : '';
            var phoneValue = phoneInput ? phoneInput.value.trim() : '';
            var emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            var phoneRegex = /^\+7 \d{3} \d{3} \d{2}-\d{2}$/;

            if (!nameValue) {
                if (errorName) errorName.textContent = 'ФИО обязательно для заполнения';
                isValid = false;
            } else if (/[a-zA-Z]/.test(nameValue)) {
                if (errorName) errorName.textContent = 'ФИО не должно содержать латинские буквы';
                isValid = false;
            } else if (!/^[а-яА-ЯёЁ\s\-]+$/.test(nameValue)) {
                if (errorName) errorName.textContent = 'Используйте только кириллицу, пробелы и дефисы';
                isValid = false;
            }

            if (!emailValue) {
                if (errorEmail) errorEmail.textContent = 'Почта обязательна';
                isValid = false;
            } else if (!emailRegex.test(emailValue)) {
                if (errorEmail) errorEmail.textContent = 'Введите корректный email';
                isValid = false;
            }

            if (!phoneValue) {
                if (errorPhone) errorPhone.textContent = 'Номер телефона обязателен';
                isValid = false;
            } else if (!phoneRegex.test(phoneValue)) {
                if (errorPhone) errorPhone.textContent = 'Формат: +7 800 555 35-55';
                isValid = false;
            }

            if (!agreePrivacyInput || !agreePrivacyInput.checked) {
                if (errorAgree) errorAgree.textContent = 'Необходимо согласие на обработку персональных данных';
                isValid = false;
            }

            if (botcheckInput && botcheckInput.value !== '') {
                isValid = false;
            }

            return isValid;
        }

        function setSubmitting(state) {
            isSubmitting = state;

            if (submitBtn) {
                submitBtn.disabled = state;
                submitBtn.textContent = state ? 'Отправка...' : submitTextDefault;
            }
        }

        function resetForm() {
            form.reset();
            clearErrors();
        }

        function submitForm() {
            if (isSubmitting || !validateForm()) {
                return;
            }

            setSubmitting(true);

            var formData = new FormData(form);
            formData.append('action', 'kaokakao_submit_form');
            formData.append('nonce', config.nonce || '');
            formData.append('page_url', window.location.href);

            var xhr = new XMLHttpRequest();
            xhr.open('POST', config.ajaxurl || '/wp-admin/admin-ajax.php', true);

            xhr.onload = function () {
                setSubmitting(false);

                var response;
                try {
                    response = JSON.parse(xhr.responseText);
                } catch (e) {
                    showMessage('Ошибка сервера. Попробуйте позже.', 'error');
                    return;
                }

                if (response.success) {
                    showMessage(response.data.message || 'Заявка отправлена!', 'success');
                    resetForm();
                } else if (response.data && response.data.errors) {
                    setFieldErrors(response.data.errors);
                } else {
                    showMessage((response.data && response.data.message) || 'Не удалось отправить заявку.', 'error');
                }
            };

            xhr.onerror = function () {
                setSubmitting(false);
                showMessage('Ошибка сети. Проверьте подключение.', 'error');
            };

            xhr.send(formData);
        }

        if (phoneInput) {
            phoneInput.addEventListener('input', function (e) {
                var input = e.target;
                var oldValue = input.value;
                var newValue = formatPhoneNumber(oldValue);

                if (newValue !== oldValue) {
                    var cursorPos = input.selectionStart;
                    input.value = newValue;
                    var delta = newValue.length - oldValue.length;
                    input.setSelectionRange(cursorPos + delta, cursorPos + delta);
                }
            });

            phoneInput.addEventListener('blur', function (e) {
                var input = e.target;
                var digits = input.value.replace(/\D/g, '');

                if (digits.length === 0) {
                    input.value = '';
                    return;
                }

                input.value = formatPhoneNumber(digits);
            });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm();
        });

        return {
            clearErrors: clearErrors,
            hideMessage: hideMessage,
            setSource: function (source) {
                var sourceInput = form.querySelector('input[name="form_source"]');
                if (sourceInput) sourceInput.value = source || '';
            },
            setProductName: function (productName) {
                var productInput = form.querySelector('input[name="product_name"]');
                if (productInput) productInput.value = productName || '';
            },
            focusName: function () {
                if (nameInput) nameInput.focus();
            },
        };
    }

    var modal = document.getElementById('global-form-modal');
    var modalForm = document.getElementById('global-contact-form');
    var modalHandler = null;
    var lastFocusedElement = null;

    document.querySelectorAll('form.global-form[data-kaokakao-form], form.global-form#global-contact-form').forEach(function (form) {
        var isModalForm = form.id === 'global-contact-form';
        var handler = initKaokakaoForm(form, {
            submitTextDefault: isModalForm ? 'Подтвердить' : 'Отправить',
        });

        if (isModalForm) {
            modalHandler = handler;
        }
    });

    if (modal && modalHandler) {
        var titleEl = modal.querySelector('[data-form-title-default]');

        function openModal(options) {
            options = options || {};

            modalHandler.clearErrors();
            modalHandler.hideMessage();

            if (titleEl && options.title) {
                titleEl.textContent = options.title;
            } else if (titleEl) {
                titleEl.textContent = 'Оставить заявку';
            }

            modalHandler.setSource(options.source || '');
            modalHandler.setProductName(options.productName || '');

            lastFocusedElement = document.activeElement;
            modal.classList.add('form-modal--open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('form-modal-open');
            modalHandler.focusName();
        }

        function closeModal() {
            modal.classList.remove('form-modal--open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('form-modal-open');

            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }

        modal.querySelectorAll('[data-form-close]').forEach(function (el) {
            el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('form-modal--open')) {
                closeModal();
            }
        });

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.js-open-form, .js-modal-contact');

            if (!trigger) {
                return;
            }

            e.preventDefault();

            openModal({
                title: trigger.getAttribute('data-form-title') || '',
                source: trigger.getAttribute('data-form-source') || '',
                productName: trigger.getAttribute('data-product-name') || '',
            });
        });
    }
})();
