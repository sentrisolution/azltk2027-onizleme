<?php
/**
 * Admin paneldəki "Parametrlər" bölməsinin sahələri. Dəyərlər setting('key') ilə oxunur.
 */
defined('ROOT') || exit;

return [
    'general' => [
        'label' => 'Ümumi',
        'fields' => [
            ['name' => 'site_name', 'label' => 'Sayt adı (brauzer başlığı)', 'type' => 'text'],
            ['name' => 'logo', 'label' => 'Loqo', 'type' => 'image'],
            ['name' => 'favicon', 'label' => 'Favicon (kvadrat şəkil)', 'type' => 'image'],
            ['name' => 'apple_touch_icon', 'label' => 'Apple touch ikonu (180x180 PNG)', 'type' => 'image'],
        ],
    ],
    'event' => [
        'label' => 'Konqres',
        'fields' => [
            ['name' => 'event_start', 'label' => 'Konqresin başlama vaxtı (geri sayım üçün)', 'type' => 'datetime'],
            ['name' => 'event_dates_text', 'label' => 'Tarix yazısı (məs. 30 aprel-2 may 2027)', 'type' => 'text'],
            ['name' => 'event_venue', 'label' => 'Məkan', 'type' => 'text'],
            ['name' => 'dates_title', 'label' => '"Əhəmiyyətli tarixlər" bölməsinin başlığı', 'type' => 'text'],
        ],
    ],
    'home' => [
        'label' => 'Ana səhifə',
        'fields' => [
            ['name' => 'hero_eyebrow', 'label' => 'Əsas başlığın üstündəki yazı', 'type' => 'text'],
            ['name' => 'hero_title', 'label' => 'Əsas başlıq', 'type' => 'text'],
            ['name' => 'hero_note', 'label' => 'Tarix və məkanın altındakı qeyd', 'type' => 'textarea'],
            ['name' => 'hero_image_1', 'label' => 'Əsas hissənin fon şəkli 1 (şəkillər növbə ilə dəyişir, təxminən 1920x1280)', 'type' => 'image'],
            ['name' => 'hero_image_2', 'label' => 'Fon şəkli 2', 'type' => 'image'],
            ['name' => 'hero_image_3', 'label' => 'Fon şəkli 3', 'type' => 'image'],
            ['name' => 'hero_credit', 'label' => 'Fon şəkillərinin müəllif qeydi (küncdə kiçik yazı)', 'type' => 'text'],
            ['name' => 'home_page_id', 'label' => 'Qısa dəvət hissəsində göstəriləcək səhifə (ilk şəkil və ilk 2 abzas götürülür)', 'type' => 'select', 'table' => 'pages', 'display' => 'title', 'no_i18n' => true],
            ['name' => 'welcome_sign_name', 'label' => 'Dəvətin müəllifi', 'type' => 'text'],
            ['name' => 'welcome_sign_role', 'label' => 'Müəllifin vəzifəsi', 'type' => 'text'],
            ['name' => 'about_title', 'label' => '"Konqres haqqında" başlığı', 'type' => 'text'],
            ['name' => 'about_text', 'label' => '"Konqres haqqında" mətni', 'type' => 'html', 'mini' => true],
            ['name' => 'about_facts', 'label' => 'Rəqəmlər (hər sətirdə: Rəqəm | izah)', 'type' => 'lines'],
            ['name' => 'about_image', 'label' => '"Konqres haqqında" şəkli', 'type' => 'image'],
            ['name' => 'about_image_caption', 'label' => 'Şəklin altındakı yazı', 'type' => 'text'],
            ['name' => 'slides_title', 'label' => 'Posterlər bölməsinin başlığı', 'type' => 'text'],
            ['name' => 'cards_title', 'label' => 'Materiallar bölməsinin başlığı', 'type' => 'text'],
        ],
    ],
    'english' => [
        'label' => 'İngilis versiyası',
        'fields' => [
            ['name' => 'logo_en', 'label' => 'İngiliscə loqo (boş qalsa əsas loqo göstərilir)', 'type' => 'image'],
            ['name' => 'meta_desc_en', 'label' => 'Ana səhifə SEO təsviri', 'type' => 'textarea'],
            ['name' => 'hero_eyebrow_en', 'label' => 'Əsas başlığın üstündəki yazı', 'type' => 'text'],
            ['name' => 'hero_title_en', 'label' => 'Əsas başlıq', 'type' => 'text'],
            ['name' => 'event_dates_text_en', 'label' => 'Tarix yazısı', 'type' => 'text'],
            ['name' => 'event_venue_en', 'label' => 'Məkan', 'type' => 'text'],
            ['name' => 'hero_note_en', 'label' => 'Tarix və məkanın altındakı qeyd', 'type' => 'textarea'],
            ['name' => 'dates_title_en', 'label' => '"Əhəmiyyətli tarixlər" başlığı', 'type' => 'text'],
            ['name' => 'welcome_sign_name_en', 'label' => 'Dəvətin müəllifi', 'type' => 'text'],
            ['name' => 'welcome_sign_role_en', 'label' => 'Müəllifin vəzifəsi', 'type' => 'text'],
            ['name' => 'about_title_en', 'label' => '"Konqres haqqında" başlığı', 'type' => 'text'],
            ['name' => 'about_text_en', 'label' => '"Konqres haqqında" mətni', 'type' => 'html', 'mini' => true],
            ['name' => 'about_facts_en', 'label' => 'Rəqəmlər (hər sətirdə: Rəqəm | izah)', 'type' => 'lines'],
            ['name' => 'about_image_caption_en', 'label' => 'Şəklin altındakı yazı', 'type' => 'text'],
            ['name' => 'slides_title_en', 'label' => 'Posterlər bölməsinin başlığı', 'type' => 'text'],
            ['name' => 'cards_title_en', 'label' => 'Materiallar bölməsinin başlığı', 'type' => 'text'],
            ['name' => 'footer_about_title_en', 'label' => 'Footer: birinci sütun başlığı', 'type' => 'text'],
            ['name' => 'footer_about_en', 'label' => 'Footer: birinci sütun mətni', 'type' => 'html', 'mini' => true],
            ['name' => 'footer_links_title_en', 'label' => 'Footer: ikinci sütun başlığı', 'type' => 'text'],
            ['name' => 'footer_links_en', 'label' => 'Footer: faydalı keçidlər (hər sətirdə: Ad | https://link)', 'type' => 'lines'],
            ['name' => 'footer_contact_title_en', 'label' => 'Footer: əlaqə sütununun başlığı', 'type' => 'text'],
            ['name' => 'footer_contact_en', 'label' => 'Footer: əlaqə mətni', 'type' => 'html', 'mini' => true],
            ['name' => 'copyright_en', 'label' => 'Copyright mətni', 'type' => 'text'],
        ],
    ],
    'footer' => [
        'label' => 'Footer',
        'fields' => [
            ['name' => 'footer_about_title', 'label' => 'Birinci sütun başlığı', 'type' => 'text'],
            ['name' => 'footer_about', 'label' => 'Birinci sütun mətni', 'type' => 'html', 'mini' => true],
            ['name' => 'footer_links_title', 'label' => 'İkinci sütun başlığı', 'type' => 'text'],
            ['name' => 'footer_links', 'label' => 'Faydalı keçidlər (hər sətirdə: Ad | https://link)', 'type' => 'lines'],
            ['name' => 'footer_social_title', 'label' => 'Üçüncü sütun başlığı', 'type' => 'text'],
            ['name' => 'facebook', 'label' => 'Facebook', 'type' => 'url'],
            ['name' => 'linkedin', 'label' => 'LinkedIn', 'type' => 'url'],
            ['name' => 'instagram', 'label' => 'Instagram', 'type' => 'url'],
            ['name' => 'twitter', 'label' => 'X (Twitter)', 'type' => 'url'],
            ['name' => 'youtube', 'label' => 'YouTube', 'type' => 'url'],
            ['name' => 'footer_contact_title', 'label' => 'Dördüncü sütun başlığı', 'type' => 'text'],
            ['name' => 'footer_contact', 'label' => 'Dördüncü sütun mətni (əlaqə)', 'type' => 'html', 'mini' => true],
            ['name' => 'copyright', 'label' => 'Copyright mətni', 'type' => 'text'],
        ],
    ],
    'seo' => [
        'label' => 'SEO və kodlar',
        'fields' => [
            ['name' => 'meta_desc', 'label' => 'Ana səhifə SEO təsviri', 'type' => 'textarea'],
            ['name' => 'og_image', 'label' => 'Sosial paylaşım şəkli', 'type' => 'image'],
            ['name' => 'head_code', 'label' => '&lt;head&gt; daxilinə əlavə kod (Google Analytics və s.)', 'type' => 'code'],
            ['name' => 'body_code', 'label' => '&lt;/body&gt; öncəsi əlavə kod', 'type' => 'code'],
        ],
    ],
];
