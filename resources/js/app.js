/**
 * Yatika DMS — Shared JavaScript helpers
 *
 * Loaded globally via Vite (@vite in layouts/app.blade.php).
 * jQuery and SweetAlert2 are loaded from CDN before this file,
 * so they are available as globals ($, Swal).
 */

/* -----------------------------------------------------------------------
 * Notification helpers
 * --------------------------------------------------------------------- */

/**
 * Show a SweetAlert2 success toast (auto-dismisses after 3 s).
 * Styled with the active DaisyUI theme's success color.
 *
 * @param {string} message
 */
window.showSuccessToast = function (message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: 'var(--color-success)',
        color: 'var(--color-success-content)',
        iconColor: 'var(--color-success-content)',
    });
};

/**
 * Show a SweetAlert2 error toast (auto-dismisses after 5 s).
 * Styled with the active DaisyUI theme's error color.
 *
 * @param {string} message
 */
window.showErrorToast = function (message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: message,
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        background: 'var(--color-error)',
        color: 'var(--color-error-content)',
        iconColor: 'var(--color-error-content)',
    });
};

/**
 * Show a SweetAlert2 warning toast (auto-dismisses after 4 s).
 * Styled with the active DaisyUI theme's warning color.
 *
 * @param {string} message
 */
window.showWarningToast = function (message) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'warning',
        title: message,
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        background: 'var(--color-warning)',
        color: 'var(--color-warning-content)',
        iconColor: 'var(--color-warning-content)',
    });
};

/**
 * Insert a DaisyUI inline alert into a container element.
 *
 * @param {string} containerId  - The id of the container element (without #)
 * @param {string} message      - The message to display
 * @param {'success'|'error'|'warning'|'info'} type - Alert type
 */
window.showInlineAlert = function (containerId, message, type) {
    var icons = {
        success: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        error:   '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        warning: '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        info:    '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    };

    var safeType = ['success', 'error', 'warning', 'info'].indexOf(type) !== -1 ? type : 'info';
    var icon = icons[safeType] || icons.info;
    var safeMessage = $('<span>').text(message).html();

    var html = '<div role="alert" class="alert alert-' + safeType + '">' +
        icon +
        '<span>' + safeMessage + '</span>' +
        '</div>';

    $('#' + containerId).html(html).removeClass('hidden');
};

/**
 * Categorize an AJAX error into a human-readable message.
 * Covers server errors, network timeouts, and validation failures.
 *
 * @param {jqXHR} xhr
 * @returns {string}
 */
window.categorizeAjaxError = function (xhr) {
    if (xhr.status === 0 || xhr.statusText === 'timeout') {
        return 'Network timeout. Please check your connection and try again.';
    }
    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
        var firstField = Object.keys(xhr.responseJSON.errors)[0];
        return 'Validation failure: ' + xhr.responseJSON.errors[firstField][0];
    }
    if (xhr.status >= 500) {
        return 'Server error. Please try again later.';
    }
    if (xhr.responseJSON && xhr.responseJSON.message) {
        return xhr.responseJSON.message;
    }
    return 'An unexpected error occurred. Please try again.';
};
