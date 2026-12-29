(function () {
    const formatRupiah = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');

    // Close modals
    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.bc-modal')?.classList.remove('open');
        });
    });

    document.querySelectorAll('.bc-modal').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('open');
            }
        });
    });

    // Open Add modals
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.modalOpen);
            if (target) target.classList.add('open');
        });
    });

    // Populate and open Edit Menu modal
    document.querySelectorAll('[data-edit-menu]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-edit-menu');
            if (!modal) return;
            const form = modal.querySelector('form');
            form.action = btn.dataset.action;
            form.querySelector('[name="name"]').value = btn.dataset.name;
            form.querySelector('[name="category_id"]').value = btn.dataset.categoryId;
            form.querySelector('[name="price"]').value = btn.dataset.price;
            modal.classList.add('open');
        });
    });

    // Populate and open Edit Category modal
    document.querySelectorAll('[data-edit-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-edit-category');
            if (!modal) return;
            const form = modal.querySelector('form');
            form.action = btn.dataset.action;
            form.querySelector('[name="name"]').value = btn.dataset.name;
            form.querySelector('[name="description"]').value = btn.dataset.description;
            modal.classList.add('open');
        });
    });

    // Populate and open Update Stock modal
    document.querySelectorAll('[data-edit-stock]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-edit-stock');
            if (!modal) return;
            const form = modal.querySelector('form');
            form.action = btn.dataset.action;
            modal.querySelector('[data-stock-title]').textContent = 'Atur Stok ' + btn.dataset.name;
            form.querySelector('[name="stock"]').value = btn.dataset.stock;
            modal.classList.add('open');
        });
    });

    // Populate and open Edit User modal
    document.querySelectorAll('[data-edit-user]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-edit-user');
            if (!modal) return;
            const form = modal.querySelector('form');
            form.action = btn.dataset.action;
            form.querySelector('[name="name"]').value = btn.dataset.name;
            form.querySelector('[name="username"]').value = btn.dataset.username;
            form.querySelector('[name="role"]').value = btn.dataset.role;
            form.querySelector('[name="password"]').value = '';
            modal.classList.add('open');
        });
    });

    // Live change calculation on kasir/transaksi
    const paidInput = document.getElementById('paid_amount');
    const changeEl = document.getElementById('change_display');
    const totalEl = document.getElementById('total_amount_value');
    if (paidInput && changeEl && totalEl) {
        const total = Number(totalEl.dataset.total || 0);
        const updateChange = () => {
            const paid = Number(paidInput.value || 0);
            changeEl.value = formatRupiah(Math.max(0, paid - total));
        };
        paidInput.addEventListener('input', updateChange);
        updateChange();
    }

    // Demo account quick-fill on login page
    document.querySelectorAll('[data-demo-role]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const role = btn.dataset.demoRole;
            const form = document.getElementById('login-form');
            if (!form) return;
            form.querySelector('[name="username"]').value = role;
            form.querySelector('[name="password"]').value = role + '123';
            form.querySelector('[name="role"]').value = role;
            form.submit();
        });
    });

    // Flash alert dismiss
    document.querySelectorAll('.alert-close').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('.alert-box')?.remove());
    });
})();
