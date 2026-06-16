// assets/js/main.js - Ana uygulama

class TelefonRehberi {
    constructor() {
        this.contacts = [];
        this.filteredContacts = [];
        this.currentFilter = 'tumu';
        this.searchTimeout = null;
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadContacts();
    }

    setupEventListeners() {
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', (e) => this.handleSearch(e));
        searchInput.addEventListener('focus', () => this.showSuggestions());
        document.addEventListener('click', (e) => this.handleClickOutside(e));

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => this.filterContacts(e));
        });

        document.getElementById('addContactBtn').addEventListener('click', () => this.openAddModal());
        document.querySelector('.close').addEventListener('click', () => this.closeModal());
        document.getElementById('cancelBtn').addEventListener('click', () => this.closeModal());
        document.getElementById('saveBtn').addEventListener('click', () => this.saveContact());
    }

    async loadContacts() {
        try {
            this.showLoading();
            const response = await fetch('api/getContacts.php');
            const data = await response.json();

            if (data.success) {
                this.contacts = data.data;
                this.displayContacts(this.contacts);
            } else {
                this.showError(data.message || 'Veriler yüklenemedi');
            }
        } catch (error) {
            this.showError('Bağlantı hatası: ' + error.message);
        }
    }

    handleSearch(e) {
        const query = e.target.value.trim();

        clearTimeout(this.searchTimeout);

        if (query.length > 0) {
            this.searchTimeout = setTimeout(() => this.performSearch(query), 300);
        } else {
            this.displayContacts(this.contacts);
        }
    }

    async performSearch(query) {
        try {
            const response = await fetch(`api/searchContacts.php?q=${encodeURIComponent(query)}&type=search`);
            const data = await response.json();

            if (data.success) {
                this.displayContacts(data.data);
                this.updateResultsCount(data.data.length);
            } else {
                this.showError(data.message || 'Arama yapılamadı');
            }
        } catch (error) {
            this.showError('Arama hatası: ' + error.message);
        }
    }

    async getSuggestions(query) {
        try {
            const response = await fetch(`api/searchContacts.php?q=${encodeURIComponent(query)}&type=suggest`);
            const data = await response.json();
            return data.success ? data.data : [];
        } catch (error) {
            console.error('Öneriler yüklenemedi:', error);
            return [];
        }
    }

    async showSuggestions() {
        const searchInput = document.getElementById('searchInput');
        const query = searchInput.value.trim();

        if (query.length < 1) return;

        const suggestions = await this.getSuggestions(query);
        const suggestionsDiv = document.getElementById('suggestions');

        if (suggestions.length > 0) {
            suggestionsDiv.innerHTML = suggestions.map(suggestion => `
                <div class="suggestion-item" onclick="app.selectSuggestion('${suggestion.value}')">
                    <div class="suggestion-label">${this.escapeHtml(suggestion.label)}</div>
                </div>
            `).join('');
            suggestionsDiv.classList.add('active');
        } else {
            suggestionsDiv.classList.remove('active');
        }
    }

    selectSuggestion(value) {
        document.getElementById('searchInput').value = value;
        document.getElementById('suggestions').classList.remove('active');
        this.performSearch(value);
    }

    handleClickOutside(e) {
        const searchBox = document.querySelector('.search-box');
        if (searchBox && !searchBox.contains(e.target)) {
            document.getElementById('suggestions').classList.remove('active');
        }
    }

    filterContacts(e) {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        e.target.classList.add('active');

        this.currentFilter = e.target.dataset.filter;

        let filtered = this.contacts;

        if (this.currentFilter === 'aktif') {
            filtered = this.contacts.filter(c => c.durum == 1);
        } else if (this.currentFilter === 'pasif') {
            filtered = this.contacts.filter(c => c.durum == 0);
        }

        this.displayContacts(filtered);
        this.updateResultsCount(filtered.length);
    }

    displayContacts(contacts) {
        const container = document.getElementById('contactsContainer');

        if (!contacts || contacts.length === 0) {
            container.innerHTML = `
                <div style="grid-column: 1 / -1;">
                    <div class="no-results">
                        <div class="no-results-icon">📱</div>
                        <div class="no-results-text">Rehberde kayıt bulunamadı</div>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = contacts.map(contact => `
            <div class="contact-card ${contact.durum == 0 ? 'inactive' : ''}">
                <div class="contact-name">
                    ${this.escapeHtml(contact.ad_soyad)}
                    <span class="status-badge ${contact.durum == 1 ? 'active' : 'inactive'}">
                        ${contact.durum == 1 ? 'Aktif' : 'Pasif'}
                    </span>
                </div>
                <div class="contact-info">
                    <div class="info-row">
                        <span class="info-label">Birim:</span>
                        <span class="info-value">${this.escapeHtml(contact.birim)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Grup:</span>
                        <span class="info-value">${this.escapeHtml(contact.grup)}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tel 1:</span>
                        <span class="info-value"><a href="tel:${contact.telefon1}" class="phone-link">${contact.telefon1}</a></span>
                    </div>
                    ${contact.telefon2 ? `
                    <div class="info-row">
                        <span class="info-label">Tel 2:</span>
                        <span class="info-value"><a href="tel:${contact.telefon2}" class="phone-link">${contact.telefon2}</a></span>
                    </div>
                    ` : ''}
                </div>
                <div class="contact-actions">
                    <button class="action-btn edit-btn" onclick="app.openEditModal(${contact.id})">Düzenle</button>
                    <button class="action-btn toggle-btn ${contact.durum == 1 ? 'deactivate' : ''}" 
                            onclick="app.toggleStatus(${contact.id}, ${contact.durum == 1 ? 0 : 1})">
                        ${contact.durum == 1 ? 'Pasif Al' : 'Aktif Al'}
                    </button>
                </div>
            </div>
        `).join('');
    }

    openAddModal() {
        document.getElementById('formTitle').textContent = 'Yeni Kişi Ekle';
        document.getElementById('contactForm').reset();
        document.getElementById('contactId').value = '';
        document.getElementById('contactModal').classList.add('active');
    }

    openEditModal(id) {
        const contact = this.contacts.find(c => c.id == id);
        if (!contact) return;

        document.getElementById('formTitle').textContent = 'Kişi Bilgilerini Düzenle';
        document.getElementById('contactId').value = contact.id;
        document.getElementById('ad_soyad').value = contact.ad_soyad;
        document.getElementById('birim').value = contact.birim;
        document.getElementById('grup').value = contact.grup;
        document.getElementById('telefon1').value = contact.telefon1;
        document.getElementById('telefon2').value = contact.telefon2 || '';

        document.getElementById('contactModal').classList.add('active');
    }

    closeModal() {
        document.getElementById('contactModal').classList.remove('active');
    }

    async saveContact() {
        const id = document.getElementById('contactId').value;
        const ad_soyad = document.getElementById('ad_soyad').value.trim();
        const birim = document.getElementById('birim').value.trim();
        const grup = document.getElementById('grup').value.trim();
        const telefon1 = document.getElementById('telefon1').value.trim();
        const telefon2 = document.getElementById('telefon2').value.trim();

        if (!ad_soyad || !birim || !telefon1) {
            this.showError('Lütfen zorunlu alanları doldurunuz');
            return;
        }

        const data = { ad_soyad, birim, grup, telefon1, telefon2 };
        const endpoint = id ? 'api/updateContact.php' : 'api/addContact.php';
        const method = id ? 'PUT' : 'POST';

        if (id) {
            data.id = id;
        }

        try {
            const response = await fetch(endpoint, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess(result.message);
                this.closeModal();
                this.loadContacts();
            } else {
                this.showError(result.message || 'İşlem başarısız');
            }
        } catch (error) {
            this.showError('Hata: ' + error.message);
        }
    }

    async toggleStatus(id, newStatus) {
        if (!confirm('Durum değiştirilecek. Emin misiniz?')) return;

        try {
            const response = await fetch('api/toggleStatus.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, durum: newStatus })
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess('Durum başarıyla değiştirildi');
                this.loadContacts();
            } else {
                this.showError(result.message || 'İşlem başarısız');
            }
        } catch (error) {
            this.showError('Hata: ' + error.message);
        }
    }

    updateResultsCount(count) {
        document.getElementById('resultsCount').textContent = `${count} sonuç bulundu`;
    }

    showLoading() {
        document.getElementById('contactsContainer').innerHTML = `
            <div style="grid-column: 1 / -1;">
                <div class="loading">
                    <div class="spinner"></div>
                    <p>Yükleniyor...</p>
                </div>
            </div>
        `;
    }

    showSuccess(message) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-success';
        alert.textContent = message;
        document.querySelector('.main-content').insertBefore(alert, document.querySelector('.search-section'));
        setTimeout(() => alert.remove(), 3000);
    }

    showError(message) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-error';
        alert.textContent = message;
        document.querySelector('.main-content').insertBefore(alert, document.querySelector('.search-section'));
        setTimeout(() => alert.remove(), 3000);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

const app = new TelefonRehberi();
