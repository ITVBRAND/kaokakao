(function () {
    'use strict';

    var toast = document.querySelector('.contact-copy-toast');
    var toastTimer = null;

    function showCopyToast(button) {
        if (!toast) {
            return;
        }

        var rect = button.getBoundingClientRect();
        toast.hidden = false;
        toast.classList.add('is-visible');

        var toastRect = toast.getBoundingClientRect();
        var top = rect.top - toastRect.height - 8;
        var left = rect.left + rect.width / 2 - toastRect.width / 2;

        toast.style.top = Math.max(8, top) + 'px';
        toast.style.left = Math.max(8, Math.min(left, window.innerWidth - toastRect.width - 8)) + 'px';

        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
            toast.hidden = true;
        }, 2000);
    }

    document.querySelectorAll('[data-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
            var text = button.getAttribute('data-copy') || '';

            if (!text) {
                return;
            }

            var onCopied = function () {
                button.classList.add('is-copied');
                showCopyToast(button);

                window.setTimeout(function () {
                    button.classList.remove('is-copied');
                }, 1500);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(onCopied).catch(function () {
                    fallbackCopy(text, onCopied);
                });
                return;
            }

            fallbackCopy(text, onCopied);
        });
    });

    function fallbackCopy(text, callback) {
        var textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'absolute';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);
        textarea.select();

        try {
            document.execCommand('copy');
            callback();
        } catch (e) {
            // noop
        }

        document.body.removeChild(textarea);
    }
})();
