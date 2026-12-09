document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            mobileDrawer.classList.toggle('hidden');
        });
    }

    const searchToggle = document.getElementById('search-toggle');
    const searchPanel = document.getElementById('header-search-panel');
    const searchInput = document.getElementById('live-search-input');
    const searchResults = document.getElementById('live-search-results');

    if (searchToggle && searchPanel) {
        searchToggle.addEventListener('click', () => {
            searchPanel.classList.toggle('hidden');
            if (!searchPanel.classList.contains('hidden') && searchInput) {
                searchInput.focus();
            }
        });
    }

    if (searchInput && searchResults) {
        let debounceTimer = null;

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim();
            clearTimeout(debounceTimer);

            if (q.length < 2) {
                searchResults.innerHTML = '';
                searchResults.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    const response = await fetch(`/api/cari?q=${encodeURIComponent(q)}`, {
                        headers: { Accept: 'application/json' },
                    });
                    if (!response.ok) return;
                    const data = await response.json();

                    if (!data.items || data.items.length === 0) {
                        searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-500">Tidak ada berita yang cocok.</div>';
                        searchResults.classList.remove('hidden');
                        return;
                    }

                    searchResults.innerHTML = data.items
                        .map(
                            (item) => `
                                <a href="${item.url}" class="block px-4 py-2.5 hover:bg-slate-50 border-b border-slate-100 last:border-0">
                                    <div class="text-xs font-semibold text-red-700">${item.category ?? 'Berita'} &bull; ${item.published_at ?? ''}</div>
                                    <div class="text-sm font-medium text-slate-900 line-clamp-1">${item.title}</div>
                                </a>
                            `
                        )
                        .join('');
                    searchResults.classList.remove('hidden');
                } catch {
                    searchResults.classList.add('hidden');
                }
            }, 250);
        });

        document.addEventListener('click', (event) => {
            if (searchPanel && !searchPanel.contains(event.target) && !searchToggle?.contains(event.target)) {
                searchResults.classList.add('hidden');
            }
        });
    }

    document.querySelectorAll('[data-copy-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-copy-url') || window.location.href;
            try {
                await navigator.clipboard.writeText(url);
                const label = button.querySelector('[data-copy-label]');
                if (label) {
                    const original = label.textContent;
                    label.textContent = 'Tautan Disalin!';
                    setTimeout(() => {
                        label.textContent = original;
                    }, 2000);
                }
            } catch {
                // Clipboard unavailable
            }
        });
    });
});
