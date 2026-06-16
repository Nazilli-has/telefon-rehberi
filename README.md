# 📱 Telefon Rehberi

Nazilli Devlet Hastanesi için geliştirilen kurum içi telefon rehberi uygulaması.

## 🎯 Özellikler

- ✅ **Gelişmiş Arama** - Ad, soyad, birim, telefon numarasıyla arama
- ✅ **Arama Önerileri** - Google'daki gibi otomatik tamamlama
- ✅ **Filtreleme** - Aktif/Pasif duruma göre filtreleme
- ✅ **Yetkilendirme** - IP bazlı erişim kontrol
- ✅ **CRUD İşlemleri** - Ekleme, güncelleme, silme (yetkili IP'ler)
- ✅ **Responsive Design** - Mobil ve desktop uyumlu
- ✅ **Türkçe Desteği** - Tam Türkçe arayüz

## 📋 Gereksinimler

- PHP 7.4+
- MySQL 5.7+
- Web sunucusu (Apache, Nginx vb.)

## 🚀 Kurulum

### 1. Veritabanı Hazırlama

```sql
CREATE DATABASE telefon_rehberi CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;

USE telefon_rehberi;

CREATE TABLE `kisiler` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ad_soyad` varchar(255) DEFAULT NULL,
  `birim` varchar(255) DEFAULT NULL,
  `grup` varchar(50) DEFAULT 'Diğer',
  `telefon1` varchar(20) NOT NULL,
  `telefon2` varchar(20) DEFAULT NULL,
  `durum` tinyint(1) DEFAULT 1 COMMENT '1: Aktif, 0: Pasif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ekleyen_ip` varchar(45) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
```

### 2. Dosyaları Yükleme

```bash
git clone https://github.com/Nazilli-has/telefon-rehberi.git
cd telefon-rehberi
```

### 3. Config Dosyasını Düzenleme

`config/config.php` dosyasını açıp veritabanı bilgilerinizi güncelleyin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'şifreniz');
define('DB_NAME', 'telefon_rehberi');
```

### 4. Yetkilendirme Ayarı

Düzenleme, silme vb. işlemler için izin verilecek IP adreslerini belirleyin:

```php
define('YETKILI_IPLER', '127.0.0.1,::1,10.9.56.50,10.9.56.51');
```

## 📊 API Endpoints

### GET `/api/getContacts.php`
Tüm kişileri listeler.

**Yanıt:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "ad_soyad": "Ahmet Yılmaz",
      "birim": "Bilgi İşlem",
      "grup": "İdari Personel",
      "telefon1": "1234",
      "telefon2": "5678",
      "durum": 1
    }
  ],
  "total": 1
}
```

### GET `/api/searchContacts.php?q=arama+terimi`
Kişileri arar.

**Parametreler:**
- `q` (string): Arama terimi
- `type` (string): 'search' veya 'suggest' (varsayılan: 'search')

### POST `/api/addContact.php`
Yeni kişi ekler (yetkili IP'ler için).

**İstek Gövdesi:**
```json
{
  "ad_soyad": "Fatih Karakuş",
  "birim": "Muhasebe",
  "grup": "İdari Personel",
  "telefon1": "2000",
  "telefon2": "2001"
}
```

### PUT `/api/updateContact.php`
Kişi bilgilerini günceller (yetkili IP'ler için).

**İstek Gövdesi:**
```json
{
  "id": 1,
  "ad_soyad": "Fatih Karakuş",
  "birim": "Muhasebe",
  "grup": "İdari Personel",
  "telefon1": "2000",
  "telefon2": "2001"
}
```

### PUT `/api/toggleStatus.php`
Kişinin durumunu değiştirir (yetkili IP'ler için).

**İstek Gövdesi:**
```json
{
  "id": 1,
  "durum": 0
}
```

## 🔒 Güvenlik

- **IP Yetkilendirmesi**: Ekleme, güncelleme, silme işlemleri sadece belirtilen IP adreslerinden yapılabilir
- **SQL Injection Koruması**: Hazırlı deyimler (prepared statements) kullanılır
- **XSS Koruması**: Kullanıcı girişleri kaçırılır
- **CORS**: API'ye erişim kontrolü sağlanır

## 📝 Notlar

- İlk kurulumda `logs/` dizini otomatik olarak oluşturulur
- Tüm işlem logları `logs/actions.log` dosyasında tutulur
- Veritabanında silinen veriler `deleted_at` alanında işaretlenir

## 👤 Yönetici

- **Ad**: Levent AKKAYA
- **Unvan**: Bilgi İşlem
- **Kurum**: Nazilli Devlet Hastanesi

## 📄 Versiyon

**v2.1.1**

## 📧 İletişim

Sorunlar ve öneriler için lütfen GitHub Issues'de açıklama yapınız.
