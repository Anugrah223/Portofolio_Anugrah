const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#primary-navigation');

if (menuButton instanceof HTMLButtonElement && navigation instanceof HTMLElement) {
    const setMenuOpen = (isOpen) => {
        menuButton.setAttribute('aria-expanded', String(isOpen));
        navigation.classList.toggle('is-open', isOpen);
        menuButton.querySelector('.sr-only').textContent = isOpen ? 'Tutup navigasi' : 'Buka navigasi';
    };

    menuButton.addEventListener('click', () => {
        setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setMenuOpen(false);
        }
    });
}

const currentYear = document.querySelector('[data-current-year]');

if (currentYear) {
    currentYear.textContent = String(new Date().getFullYear());
}

const themeToggle = document.querySelector('[data-theme-toggle]');
const themeColor = document.querySelector('[data-theme-color]');
const darkModePreference = window.matchMedia('(prefers-color-scheme: dark)');

const applyTheme = (theme, shouldPersist = false) => {
    document.documentElement.dataset.theme = theme;

    const label = theme === 'dark' ? 'Gunakan tema terang' : 'Gunakan tema gelap';

    if (themeToggle instanceof HTMLButtonElement) {
        themeToggle.setAttribute('aria-label', label);
        themeToggle.title = label;
    }

    if (themeColor) {
        themeColor.setAttribute('content', theme === 'dark' ? '#11121c' : '#f5f6fb');
    }

    if (shouldPersist) {
        localStorage.setItem('anugrah-portfolio-theme', theme);
    }
};

if (themeToggle instanceof HTMLButtonElement) {
    applyTheme(document.documentElement.dataset.theme || (darkModePreference.matches ? 'dark' : 'light'));

    themeToggle.addEventListener('click', () => {
        applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark', true);
    });

    darkModePreference.addEventListener('change', (event) => {
        const savedTheme = localStorage.getItem('anugrah-portfolio-theme');

        if (savedTheme !== 'dark' && savedTheme !== 'light') {
            applyTheme(event.matches ? 'dark' : 'light');
        }
    });
}

const detailDialog = document.querySelector('[data-detail-dialog]');

if (detailDialog instanceof HTMLDialogElement) {
    const detailType = detailDialog.querySelector('[data-detail-type]');
    const detailTitle = detailDialog.querySelector('[data-detail-title]');
    const detailFacts = detailDialog.querySelector('[data-detail-facts]');
    const detailSummary = detailDialog.querySelector('[data-detail-summary]');
    const detailTechnologies = detailDialog.querySelector('[data-detail-technologies]');
    const detailResponsibilities = detailDialog.querySelector('[data-detail-responsibilities]');
    const detailDocuments = detailDialog.querySelector('[data-detail-documents]');
    const detailDocumentNote = detailDialog.querySelector('[data-detail-document-note]');
    const detailError = detailDialog.querySelector('[data-detail-error]');
    const closeButton = detailDialog.querySelector('[data-detail-close]');

    const createDetailFact = (label, value) => {
        if (!value) {
            return null;
        }

        const fact = document.createElement('span');
        fact.className = 'detail-fact';
        fact.textContent = value;
        fact.setAttribute('aria-label', `${label}: ${value}`);

        return fact;
    };

    document.querySelectorAll('[data-detail-url]').forEach((trigger) => {
        if (!(trigger instanceof HTMLButtonElement)) {
            return;
        }

        trigger.addEventListener('click', async () => {
            detailDialog.showModal();
            detailType.textContent = 'Memuat detail';
            detailTitle.textContent = 'Mohon tunggu…';
            detailSummary.textContent = '';
            detailFacts.replaceChildren();
            detailTechnologies.replaceChildren();
            detailResponsibilities.replaceChildren();
            detailDocuments.replaceChildren();
            detailDocumentNote.textContent = '';
            detailError.hidden = true;

            try {
                const response = await fetch(trigger.dataset.detailUrl, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Detail tidak dapat dimuat (HTTP ${response.status}).`);
                }

                const detail = await response.json();

                detailType.textContent = detail.type === 'projects' ? 'PROYEK' : 'PENGALAMAN KERJA';
                detailTitle.textContent = detail.title;
                detailSummary.textContent = detail.summary;
                detailFacts.replaceChildren(...[
                    createDetailFact('Periode', detail.period),
                    createDetailFact('Lokasi', detail.location),
                    createDetailFact('Instansi', detail.organization),
                    createDetailFact('Status', detail.employment_type),
                    createDetailFact('Peran', detail.role),
                ].filter(Boolean));

                detail.technologies?.forEach((technology) => {
                    const tag = document.createElement('span');
                    tag.className = 'detail-technology';
                    tag.textContent = technology;
                    detailTechnologies.append(tag);
                });

                detail.responsibilities.forEach((responsibility) => {
                    const item = document.createElement('li');
                    item.textContent = responsibility;
                    detailResponsibilities.append(item);
                });

                if (detail.documentation.length > 0) {
                    detail.documentation.forEach((documentFile) => {
                        const item = document.createElement('li');
                        const link = document.createElement('a');
                        link.href = documentFile.url;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        link.textContent = documentFile.name;
                        item.append(link);
                        detailDocuments.append(item);
                    });
                } else {
                    detailDocumentNote.textContent = `Dokumentasi belum tersedia. File PDF atau gambar dapat ditambahkan ke folder: ${detail.documentation_folder}`;
                }
            } catch (error) {
                detailType.textContent = 'Terjadi kesalahan';
                detailTitle.textContent = 'Detail tidak tersedia';
                detailError.textContent = error instanceof Error ? error.message : 'Terjadi kesalahan saat memuat detail.';
                detailError.hidden = false;
            }
        });
    });

    if (closeButton instanceof HTMLButtonElement) {
        closeButton.addEventListener('click', () => detailDialog.close());
    }

    detailDialog.addEventListener('click', (event) => {
        if (event.target === detailDialog) {
            detailDialog.close();
        }
    });
}
