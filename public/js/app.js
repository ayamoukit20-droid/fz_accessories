/**
 * FZ Accessories - Interactive Storefront & Admin Scripts
 */

document.addEventListener('DOMContentLoaded', function () {
    // Quantity increment / decrement
    document.querySelectorAll('.qty-btn').forEach(button => {
        button.addEventListener('click', function () {
            const isPlus = this.classList.contains('qty-plus') || this.innerText.trim() === '+';
            const input = this.closest('.quantity-control') ? this.closest('.quantity-control').querySelector('.qty-input') : null;
            if (input) {
                let val = parseInt(input.value) || 1;
                if (isPlus) {
                    val++;
                } else if (val > 1) {
                    val--;
                }
                input.value = val;
                
                // If in Cart table, auto submit update form if data-auto-submit is set
                const form = this.closest('form');
                if (form && form.dataset.autoSubmit === 'true') {
                    form.submit();
                }
            }
        });
    });

    // Gallery Thumbnail Switcher on Product Show page
    document.querySelectorAll('.thumb-item').forEach(thumb => {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const targetSrc = this.dataset.src;
            const mainImg = document.getElementById('mainProductImg');
            if (mainImg && targetSrc) {
                mainImg.src = targetSrc;
            }
        });
    });

    // Mobile Admin Sidebar Toggle
    const sidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', function () {
            adminSidebar.classList.toggle('show');
        });
    }

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            }
        }, 5000);
    });
});
