// Apotek Samudra Farma — Interactive UI Helpers (Lucide CDN + Modals + Filters + Screening)
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // 1. Modal Overlay open/close
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-modal-open');
            const modal = document.getElementById(id);
            if (modal) modal.classList.add('open');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.modal-backdrop')?.classList.remove('open');
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.open').forEach((m) => m.classList.remove('open'));
        }
    });

    // 2. Live Filter Chips + Search on Katalog Obat / Artikel
    const chips = document.querySelectorAll('[data-filter-chip]');
    const searchInput = document.querySelector('[data-live-search]');
    const items = document.querySelectorAll('[data-filter-item]');

    if (items.length > 0) {
        let activeCat = 'all';

        const applyFilter = () => {
            const q = (searchInput?.value || '').trim().toLowerCase();
            items.forEach((el) => {
                const cat = (el.getAttribute('data-category') || '').toLowerCase();
                const text = (el.getAttribute('data-search') || el.textContent || '').toLowerCase();
                const matchCat = activeCat === 'all' || cat === activeCat;
                const matchQ = !q || text.includes(q);
                el.style.display = matchCat && matchQ ? '' : 'none';
            });
        };

        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                chips.forEach((c) => c.classList.remove('active'));
                chip.classList.add('active');
                activeCat = (chip.getAttribute('data-filter-chip') || 'all').toLowerCase();
                applyFilter();
            });
        });

        searchInput?.addEventListener('input', applyFilter);
    }

    // 3. Gateway Screening Toggle on Konsultasi Form (data-requires-screening="1")
    const serviceSelect = document.getElementById('service_type');
    const screeningBox = document.getElementById('gateway-screening-box');
    const redFlagAlert = document.getElementById('redflag-alert');
    const submitBtn = document.getElementById('consult-submit-btn');

    if (serviceSelect && screeningBox) {
        const defaultSubmitText = submitBtn?.dataset.defaultLabel || submitBtn?.textContent || 'Kirim Permintaan Konsultasi';

        const updateScreening = () => {
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const isSwamed = selectedOption?.dataset.requiresScreening === '1' || serviceSelect.value === 'swamedikasi';
            screeningBox.style.display = isSwamed ? 'block' : 'none';
            const checkedCount = isSwamed
                ? screeningBox.querySelectorAll('input[type="checkbox"]:checked').length
                : 0;
            if (redFlagAlert) {
                redFlagAlert.classList.toggle('show', checkedCount > 0);
            }
            if (submitBtn) {
                submitBtn.textContent = checkedCount > 0
                    ? 'Simpan & Lihat Arahan Rujukan Medis'
                    : defaultSubmitText;
            }
        };

        serviceSelect.addEventListener('change', updateScreening);
        screeningBox.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
            cb.addEventListener('change', updateScreening);
        });
        updateScreening();
    }
});
