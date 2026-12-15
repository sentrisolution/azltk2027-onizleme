<?php
/**
 * Admin paneldə idarə olunan məzmun növləri.
 * Yeni növ əlavə etmək üçün bura tərif yazmaq kifayətdir (cədvəl quraşdırma zamanı yaranır).
 *
 * Sahə tipləri: text, textarea, lines, html, number, bool, datetime, url, slug, select, link, image, file, code
 */
defined('ROOT') || exit;

$status = ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1];
$sort = ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'];

return [
    'pages' => [
        'label' => 'Səhifələr', 'icon' => 'doc', 'group' => 'content',
        'order' => 'sort, id', 'list' => ['title', 'slug', 'status', 'sort'], 'search' => ['title', 'content'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'required' => true, 'lang' => 'az'],
            ['name' => 'title_en', 'label' => 'Başlıq', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'from' => 'title'],
            ['name' => 'heading', 'label' => 'Məzmunun üstündəki əlavə başlıq (istəyə bağlı)', 'type' => 'text', 'lang' => 'az'],
            ['name' => 'heading_en', 'label' => 'Məzmunun üstündəki əlavə başlıq (istəyə bağlı)', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'content', 'label' => 'Məzmun', 'type' => 'html', 'lang' => 'az'],
            ['name' => 'content_en', 'label' => 'Məzmun', 'type' => 'html', 'lang' => 'en'],
            ['name' => 'show_title', 'label' => 'Əlavə başlığı göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'show_sidebar', 'label' => 'Yan paneli göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'meta_desc', 'label' => 'SEO təsviri', 'type' => 'textarea', 'tab' => 'seo', 'lang' => 'az'],
            ['name' => 'meta_desc_en', 'label' => 'SEO təsviri', 'type' => 'textarea', 'tab' => 'seo', 'lang' => 'en'],
            $status, $sort,
        ],
    ],
    'menu_items' => [
        'label' => 'Menyu', 'icon' => 'menu', 'group' => 'content',
        'order' => 'parent_id, sort, id', 'list' => ['title', 'link', 'parent_id', 'status', 'sort'], 'search' => ['title', 'link'],
        'fields' => [
            ['name' => 'title', 'label' => 'Ad', 'type' => 'text', 'required' => true, 'lang' => 'az'],
            ['name' => 'title_en', 'label' => 'Ad', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'link', 'label' => 'Link', 'type' => 'link'],
            ['name' => 'parent_id', 'label' => 'Üst menyu (alt menyu üçün)', 'type' => 'select', 'table' => 'menu_items', 'display' => 'title', 'no_i18n' => true, 'where' => 'parent_id = 0'],
            ['name' => 'new_tab', 'label' => 'Yeni pəncərədə aç', 'type' => 'bool'],
            $status, $sort,
        ],
    ],
    'slides' => [
        'label' => 'Ana səhifə posterləri', 'icon' => 'image', 'group' => 'home',
        'order' => 'sort, id', 'list' => ['image', 'title', 'status', 'sort'],
        'fields' => [
            ['name' => 'image', 'label' => 'Şəkil (kvadrat, təxminən 1080x1080)', 'type' => 'image', 'required' => true],
            ['name' => 'title', 'label' => 'Ad (alt mətn)', 'type' => 'text', 'lang' => 'az'],
            ['name' => 'title_en', 'label' => 'Ad (alt mətn)', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'link', 'label' => 'Klikləndikdə keçid (istəyə bağlı)', 'type' => 'link'],
            $status, $sort,
        ],
    ],
    'widgets' => [
        'label' => 'Bloklar (düymə, kart, geri sayım)', 'icon' => 'layers', 'group' => 'home',
        'order' => 'sort, id', 'list' => ['title', 'type', 'place', 'status', 'sort'], 'search' => ['title'],
        'fields' => [
            ['name' => 'type', 'label' => 'Blok növü', 'type' => 'select', 'options' => [
                'button' => 'Düymə', 'countdown' => 'Geri sayım (Konqresə qalan müddət)', 'dates' => 'Əhəmiyyətli tarixlər',
                'image' => 'Başlıq + şəkil (kart)', 'html' => 'Sərbəst mətn (HTML)',
            ]],
            ['name' => 'title', 'label' => 'Başlıq / düymə yazısı', 'type' => 'text', 'required' => true, 'lang' => 'az'],
            ['name' => 'title_en', 'label' => 'Başlıq / düymə yazısı', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'image', 'label' => 'Şəkil (kart üçün)', 'type' => 'image'],
            ['name' => 'link', 'label' => 'Link (düymə və kart üçün)', 'type' => 'link'],
            ['name' => 'content', 'label' => 'Mətn (sərbəst blok üçün)', 'type' => 'html', 'mini' => true, 'lang' => 'az'],
            ['name' => 'content_en', 'label' => 'Mətn (sərbəst blok üçün)', 'type' => 'html', 'mini' => true, 'lang' => 'en'],
            ['name' => 'place', 'label' => 'Harada göstərilsin', 'type' => 'select', 'options' => ['all' => 'Bütün səhifələrdə', 'home' => 'Yalnız ana səhifədə', 'inner' => 'Yalnız daxili səhifələrdə']],
            ['name' => 'new_tab', 'label' => 'Linki yeni pəncərədə aç', 'type' => 'bool'],
            $status, $sort,
        ],
    ],
    'dates' => [
        'label' => 'Əhəmiyyətli tarixlər', 'icon' => 'calendar', 'group' => 'home',
        'order' => 'sort, id', 'list' => ['day', 'month', 'text', 'status', 'sort'],
        'fields' => [
            ['name' => 'month', 'label' => 'Ay (qısa, məs. YANVAR)', 'type' => 'text', 'required' => true, 'lang' => 'az'],
            ['name' => 'month_en', 'label' => 'Ay (qısa, məs. JANUARY)', 'type' => 'text', 'lang' => 'en'],
            ['name' => 'day', 'label' => 'Gün (məs. 6)', 'type' => 'text', 'required' => true],
            ['name' => 'text', 'label' => 'Yazı', 'type' => 'text', 'required' => true, 'lang' => 'az'],
            ['name' => 'text_en', 'label' => 'Yazı', 'type' => 'text', 'lang' => 'en'],
            $status, $sort,
        ],
    ],
    'reg_fields' => [
        'label' => 'Qeydiyyat forması', 'icon' => 'edit', 'group' => 'reg',
        'order' => 'sort, id', 'list' => ['label', 'type', 'required', 'status', 'sort'], 'search' => ['label', 'name'],
        'fields' => [
            ['name' => 'label', 'label' => 'Sahənin adı (formada görünən)', 'type' => 'text', 'required' => true],
            ['name' => 'name', 'label' => 'Texniki açar (dəyişməyin, əgər qeydiyyatlar artıq varsa)', 'type' => 'slug', 'from' => 'label'],
            ['name' => 'type', 'label' => 'Sahə növü', 'type' => 'select', 'options' => [
                'text' => 'Qısa mətn', 'email' => 'E-poçt', 'tel' => 'Telefon', 'number' => 'Rəqəm', 'date' => 'Tarix',
                'textarea' => 'Uzun mətn', 'select' => 'Siyahıdan seçim', 'radio' => 'Tək seçim (radio)',
                'checkbox' => 'Çox seçim (checkbox)', 'consent' => 'Razılıq qutusu', 'heading' => 'Bölmə başlığı (sahə deyil)',
            ]],
            ['name' => 'options', 'label' => 'Seçimlər (hər sətirdə bir seçim)', 'type' => 'lines', 'hint' => 'Yalnız "Siyahıdan seçim", "Tək seçim" və "Çox seçim" növləri üçün.'],
            ['name' => 'placeholder', 'label' => 'İpucu mətni (placeholder)', 'type' => 'text'],
            ['name' => 'help', 'label' => 'Sahənin altındakı izah', 'type' => 'text'],
            ['name' => 'width', 'label' => 'En', 'type' => 'select', 'options' => ['half' => 'Yarım en', 'full' => 'Tam en']],
            ['name' => 'required', 'label' => 'Mütləq doldurulmalıdır', 'type' => 'bool'],
            $status, $sort,
        ],
    ],
];
