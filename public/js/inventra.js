/* ==========================================================================
   Inventra — Client-Side UI Helpers (Sidebar Drawer & Delete Confirmation)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile sidebar toggle
    const sidebar = document.getElementById('invSidebar');
    const overlay = document.getElementById('invSidebarOverlay');
    const toggleBtn = document.getElementById('invSidebarToggle');
    const closeBtn = document.getElementById('invSidebarClose');

    function openSidebar() {
        if (!sidebar || !overlay) return;
        sidebar.classList.add('show');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar || !overlay) return;
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // 2. Reusable Delete Confirmation Modal
    const deleteModalEl = document.getElementById('invDeleteModal');
    if (deleteModalEl) {
        deleteModalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const actionUrl = trigger.getAttribute('data-delete-url') || '#';
            const itemName = trigger.getAttribute('data-delete-name') || 'data ini';
            const itemType = trigger.getAttribute('data-delete-type') || 'Data';

            const form = deleteModalEl.querySelector('#invDeleteForm');
            const nameSlot = deleteModalEl.querySelector('#invDeleteItemName');
            const typeSlot = deleteModalEl.querySelector('#invDeleteItemType');

            if (form) form.setAttribute('action', actionUrl);
            if (nameSlot) nameSlot.textContent = itemName;
            if (typeSlot) typeSlot.textContent = itemType;
        });
    }

    // 3. Initialize Bootstrap tooltips
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipTriggers.forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }
});
