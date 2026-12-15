# AZLTK & LAB EXPO 2027: sayt + admin panel (PHP)

AZLTK & LAB EXPO 2027 (6-8 may 2027, Baku Marriott Hotel Boulevard) saytının tam idarə olunan PHP + MySQL versiyası. Rənglər 2027 broşürünə uyğundur. Statik önizləmə: https://azltk2027.sentri.az/

## Quraşdırma (shared hosting, cPanel)
Bu qovluğun (`php-sayt/`) bütün məzmununu (`.htaccess` faylları daxil) `public_html`-ə yükləyin. Sonra iki yoldan birini seçin.

### A yolu: phpMyAdmin ilə (tövsiyə olunur)
1. cPanel > **MySQL Databases**: baza və istifadəçi yaradın, istifadəçiyə bazada **ALL PRIVILEGES** verin.
2. **phpMyAdmin** açın, yeni bazanı seçin > **Import** > `database.sql` faylını seçin > **Import** (kodlaşma utf-8).
   Bütün cədvəllər (səhifələr, menyu, posterlər, bloklar, tarixlər, qeydiyyat forması, parametrlər, media, istifadəçilər) məzmunla birlikdə yaranır.
3. `config.sample.php` faylının adını `config.php` edin, içində baza adını, istifadəçini və şifrəni yazın.
4. `install/` qovluğunu silin.
5. Admin panel: `https://SAYT/admin/` (ilkin giriş məlumatı Sentri-dən alınır). İlk girişdən sonra **İstifadəçilər** bölməsində e-poçtu və şifrəni dəyişin.

### B yolu: quraşdırma sihirbazı ilə
1. MySQL bazası və istifadəçi yaradın.
2. `https://SAYT/install/` açın, baza və admin məlumatlarını yazın, "Quraşdır" düyməsini basın (`config.php` özü yaranır).
3. `install/` qovluğunu silin. Admin panel: `https://SAYT/admin/`

Tələblər: PHP 7.4+ (8.x tövsiyə), PDO MySQL, mbstring, fileinfo, Apache mod_rewrite.
SSL aktivdirsə, kökdəki `.htaccess`-də HTTPS yönləndirməsini aktiv edin.

`database.sql` faylı `install/seed.json`-dan yaradılır; məzmun dəyişəndə ikisi də yenilənməlidir.

## Admin paneldən idarə olunanlar
- **Qeydiyyatlar**: siyahı, axtarış, status (Yeni, Təsdiqlənib, Ödənilib, Ləğv edilib), kurs və iştirak növünə görə filtr, admin qeydi, Excel (CSV) ixracı.
- **Qeydiyyat forması**: sahələri əlavə et, sil, sırala; növ (mətn, e-poçt, telefon, siyahı, radio, checkbox, razılıq, bölmə başlığı), mütləqlik, en.
- **Parametrlər / Qeydiyyat**: formu aç, bağla; son tarix; iştirakçı limiti; nömrə prefiksi (AZLTK27-0001); təkrar e-poçt qadağası; bildiriş e-poçtu; iştirakçıya təsdiq məktubu.
- **Səhifələr** (redaktorla), **Menyu** (alt menyularla), **Ana səhifə slayderi**, **Sağ panel blokları** (düymə, geri sayım, əhəmiyyətli tarixlər, şəkilli kart, sərbəst mətn), **Əhəmiyyətli tarixlər**.
- **Parametrlər**: loqo, banner, favicon, Apple ikonu, geri sayım tarixi, footer sütunları, sosial şəbəkələr, copyright, SEO, Analytics kodu.
- **Media** kitabxanası, **İstifadəçilər**.

Menyudan kurs qeydiyyatına link: `/qeydiyyat?sec=Biokimya+kursu` (həmin kurs formada əvvəlcədən seçilmiş olur).

## Struktur
- `index.php`: router (`/`, `/qeydiyyat`, `/{slug}`), `app/`: nüvə, `templates/`: dizayn
- `admin/`: admin panel, `install/`: quraşdırma + köçürülmüş məzmun (`seed.json`)
- `assets/`: CSS, JS, `uploads/kohne/`: köhnə saytdan köçürülmüş şəkillər

## Təhlükəsizlik
CSRF qoruması, prepared statements, parol hash-ləmə, giriş cəhdlərinin limiti, `uploads/`-da skript icrasının qadağası,
qeydiyyatda bot qoruması (honeypot, vaxt yoxlaması, IP limiti), redaktor HTML-inin təmizlənməsi.
