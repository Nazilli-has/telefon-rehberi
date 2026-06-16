<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SAYFA_BASLIK; ?> - <?php echo KURUM_ADI; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?php echo SAYFA_BASLIK; ?></h1>
            <p><?php echo KURUM_ADI; ?></p>
        </div>

        <div class="main-content">
            <div class="search-section">
                <div class="search-box">
                    <input type="text" id="searchInput" class="search-input" placeholder="Ad, Soyad, Birim, Telefon ile arayın..." autocomplete="off">
                    <span class="search-icon">🔍</span>
                    <div id="suggestions" class="suggestions"></div>
                </div>
            </div>

            <div class="filters">
                <button class="filter-btn active" data-filter="tumu">Tümü</button>
                <button class="filter-btn" data-filter="aktif">Aktif</button>
                <button class="filter-btn" data-filter="pasif">Pasif</button>
            </div>

            <div class="results-header">
                <span class="results-count" id="resultsCount">Yükleniyor...</span>
                <button class="add-btn" id="addContactBtn">➕ Yeni Kişi Ekle</button>
            </div>

            <div class="contacts-grid" id="contactsContainer">
                <div class="loading">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p><?php echo KURUM_ADI; ?> | Telefon Rehberi v<?php echo SURUM; ?> | Yönetici: <?php echo YONETICI_ADI; ?> (<?php echo YONETICI_UNVAN; ?>)</p>
        </div>
    </div>

    <!-- Modal -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="formTitle">Yeni Kişi Ekle</div>
            <form id="contactForm">
                <input type="hidden" id="contactId">
                
                <div class="form-group">
                    <label for="ad_soyad">Ad Soyad *</label>
                    <input type="text" id="ad_soyad" required>
                </div>

                <div class="form-group">
                    <label for="birim">Birim *</label>
                    <input type="text" id="birim" required>
                </div>

                <div class="form-group">
                    <label for="grup">Grup</label>
                    <select id="grup">
                        <option value="Diğer">Diğer</option>
                        <option value="Yönetim">Yönetim</option>
                        <option value="Sağlık Personeli">Sağlık Personeli</option>
                        <option value="İdari Personel">İdari Personel</option>
                        <option value="Bilgi İşlem">Bilgi İşlem</option>
                        <option value="Maliye">Maliye</option>
                        <option value="Halkla İlişkiler">Halkla İlişkiler</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="telefon1">Dahili Telefon 1 *</label>
                    <input type="text" id="telefon1" required>
                </div>

                <div class="form-group">
                    <label for="telefon2">Dahili Telefon 2</label>
                    <input type="text" id="telefon2">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-primary" id="saveBtn">Kaydet</button>
                    <button type="button" class="btn btn-secondary" id="cancelBtn">İptal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>