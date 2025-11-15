<?php

add_action('admin_menu', 'kampanya_modal_menu');
add_action('admin_enqueue_scripts', 'kampanya_modal_admin_scripts');

function kampanya_modal_menu() {
    add_menu_page(
        'Kampanya Modal Pro',
        'Kampanya Modal',
        'manage_options',
        'kampanya-modal',
        'kampanya_modal_ayarlar',
        'dashicons-megaphone'
    );
}

function kampanya_modal_admin_scripts($hook) {
    if ('toplevel_page_kampanya-modal' !== $hook) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_style('kampanya-modal-admin', KAMPANYA_MODAL_PLUGIN_URL . 'assets/admin-style.css', array(), '3.2');
    wp_enqueue_script('kampanya-modal-admin', KAMPANYA_MODAL_PLUGIN_URL . 'assets/admin-script.js', array('jquery'), '3.2', true);
}

function kampanya_modal_ayarlar() {
    $success_message = '';
    
    // Form submit kontrolü - REQUEST kullanarak daha güvenilir
    if (isset($_REQUEST['kampanya_modal_submit']) && $_REQUEST['kampanya_modal_submit'] == '1') {
        // Nonce doğrulama
        if (!isset($_REQUEST['kampanya_modal_nonce']) || !wp_verify_nonce($_REQUEST['kampanya_modal_nonce'], 'kampanya_modal_save')) {
            wp_die('Güvenlik kontrolü başarısız!');
        }
        
        // Verileri al ve kaydet
        $urunler = isset($_POST['urunler']) ? array_map('intval', $_POST['urunler']) : [];
        $mesaj = isset($_POST['kampanya_mesaj']) ? wp_kses_post($_POST['kampanya_mesaj']) : '';
        $sure = isset($_POST['modal_sure']) ? intval($_POST['modal_sure']) : 0;
        $sayfalar = isset($_POST['modal_sayfalar']) ? $_POST['modal_sayfalar'] : array();
        $sadece_masaustu = isset($_POST['sadece_masaustu']) ? 1 : 0;
        $arkaplan_secenek = isset($_POST['arkaplan_secenek']) ? sanitize_text_field($_POST['arkaplan_secenek']) : 'template1';
        $ozel_arkaplan_url = isset($_POST['ozel_arkaplan_url']) ? esc_url_raw($_POST['ozel_arkaplan_url']) : '';
        $gosterim_siklik = isset($_POST['gosterim_siklik']) ? sanitize_text_field($_POST['gosterim_siklik']) : 'once';
        $modal_pozisyon = isset($_POST['modal_pozisyon']) ? sanitize_text_field($_POST['modal_pozisyon']) : 'center';
        $rozet_metni = isset($_POST['rozet_metni']) ? sanitize_text_field($_POST['rozet_metni']) : 'ÜCRETSİZ MONTAJ';
        $rozet_aktif = isset($_POST['rozet_aktif']) ? 1 : 0;
        $card_design = isset($_POST['card_design']) ? sanitize_text_field($_POST['card_design']) : 'classic';
        $plugin_language = isset($_POST['plugin_language']) ? sanitize_text_field($_POST['plugin_language']) : 'en';

        // Badge designs
        $badge_designs = isset($_POST['badge_designs']) ? $_POST['badge_designs'] : array();
        $sanitized_badges = array();
        foreach ($badge_designs as $badge) {
            if (!empty($badge['text'])) {
                $sanitized_badges[] = array(
                    'text' => sanitize_text_field($badge['text']),
                    'style' => sanitize_text_field($badge['style'])
                );
            }
        }

        // Product badge assignments
        $product_badges = isset($_POST['product_badges']) ? array_map('sanitize_text_field', $_POST['product_badges']) : array();

        // Hepsini tek seferde kaydet
        update_option('kampanya_urunler', $urunler);
        update_option('kampanya_mesaj', $mesaj);
        update_option('kampanya_modal_sure', $sure);
        update_option('kampanya_modal_sayfalar', $sayfalar);
        update_option('kampanya_sadece_masaustu', $sadece_masaustu);
        update_option('kampanya_arkaplan_secenek', $arkaplan_secenek);
        update_option('kampanya_ozel_arkaplan_url', $ozel_arkaplan_url);
        update_option('kampanya_gosterim_siklik', $gosterim_siklik);
        update_option('kampanya_modal_pozisyon', $modal_pozisyon);
        update_option('kampanya_rozet_metni', $rozet_metni);
        update_option('kampanya_rozet_aktif', $rozet_aktif);
        update_option('kampanya_badge_designs', $sanitized_badges);
        update_option('kampanya_product_badges', $product_badges);
        update_option('kampanya_card_design', $card_design);
        update_option('kampanya_plugin_language', $plugin_language);

        $success_message = '<div class="notice notice-success is-dismissible"><p><strong>✓ Ayarlar başarıyla kaydedildi!</strong> (Tarih: ' . current_time('H:i:s') . ')</p></div>';
    }

    // Ayarları oku
    $secili_urunler = get_option('kampanya_urunler', []);
    $kampanya_mesaj = get_option('kampanya_mesaj', '<div style="text-align: center;"><h2 style="font-size: 42px; color: #FFF; margin: 0 0 15px; text-shadow: 3px 3px 10px rgba(0,0,0,0.6); font-weight: 800;">⭐ EFSANE KASIM ⭐</h2><p style="font-size: 48px; color: #FFD700; font-weight: 900; margin: 15px 0; text-shadow: 4px 4px 12px rgba(0,0,0,0.7);">Şimdi Alışveriş Zamanı!</p></div>');
    $modal_sure = get_option('kampanya_modal_sure', 0);
    $secili_sayfalar = get_option('kampanya_modal_sayfalar', array('all'));
    $sadece_masaustu = get_option('kampanya_sadece_masaustu', 0);
    $arkaplan_secenek = get_option('kampanya_arkaplan_secenek', 'template1');
    $ozel_arkaplan_url = get_option('kampanya_ozel_arkaplan_url', '');
    $gosterim_siklik = get_option('kampanya_gosterim_siklik', 'once');
    $modal_pozisyon = get_option('kampanya_modal_pozisyon', 'center');
    $rozet_metni = get_option('kampanya_rozet_metni', 'ÜCRETSİZ MONTAJ');
    $rozet_aktif = get_option('kampanya_rozet_aktif', 1);
    $badge_designs = get_option('kampanya_badge_designs', array());
    $product_badges = get_option('kampanya_product_badges', array());
    $card_design = get_option('kampanya_card_design', 'classic');
    $plugin_language = get_option('kampanya_plugin_language', 'en');

    // Simple translation function
    function km_translate($key) {
        $lang = get_option('kampanya_plugin_language', 'en');
        $translations = array(
            'en' => array(
                'dont_show_again' => "Don't show again",
                'details_btn' => 'View Details',
            ),
            'tr' => array(
                'dont_show_again' => 'Bir daha gösterme',
                'details_btn' => 'Detayları Gör',
            )
        );
        return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
    }

    $urunler = wc_get_products(array('limit' => -1));
    $sayfalar = get_pages();

    // Hazır şablonlar
    $sablonlar = array(
        'template1' => array(
            'name' => 'Turuncu Gradient - Efsane Kasım',
            'preview' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template1.svg',
            'description' => 'Sıcak turuncu tonlarında dinamik tasarım'
        ),
        'template2' => array(
            'name' => 'Kırmızı Işıltı - İndirim Kodu',
            'preview' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template2.svg',
            'description' => 'Dikkat çekici kırmızı tonlarında tasarım'
        ),
        'template3' => array(
            'name' => 'Mavi Professional',
            'preview' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template3.svg',
            'description' => 'Profesyonel mavi gradient tasarım'
        ),
        'template4' => array(
            'name' => 'Mor Lüks',
            'preview' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template4.svg',
            'description' => 'Zarif mor tonlarında premium tasarım'
        ),
        'template5' => array(
            'name' => 'Yeşil Fresh',
            'preview' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template5.svg',
            'description' => 'Taze yeşil tonlarında modern tasarım'
        ),
    );

    echo $success_message;
    ?>
    <div class="wrap kampanya-modal-admin">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1 style="margin: 0;">🎯 Campaign Modal Settings</h1>
                <p class="description">Create and customize professional campaign modals</p>
            </div>
            <div class="language-switcher">
                <label for="plugin_language_selector" style="font-weight: 600; margin-right: 10px;">🌐 Language:</label>
                <select id="plugin_language_selector" name="temp_language" style="padding: 8px 12px; font-size: 14px; border-radius: 4px;">
                    <option value="en" <?php selected($plugin_language, 'en'); ?>>English</option>
                    <option value="tr" <?php selected($plugin_language, 'tr'); ?>>Türkçe</option>
                </select>
            </div>
        </div>

        <form method="post" action="<?php echo admin_url('admin.php?page=kampanya-modal'); ?>" id="kampanya-modal-form">
            <input type="hidden" name="kampanya_modal_nonce" value="<?php echo wp_create_nonce('kampanya_modal_save'); ?>" />
            <input type="hidden" name="kampanya_modal_submit" value="1" />
            <input type="hidden" name="plugin_language" id="plugin_language_hidden" value="<?php echo esc_attr($plugin_language); ?>" />

            <div class="kampanya-tabs">
                <button type="button" class="tab-button active" data-tab="genel">📋 Genel Ayarlar</button>
                <button type="button" class="tab-button" data-tab="tasarim">🎨 Tasarım & Şablonlar</button>
                <button type="button" class="tab-button" data-tab="urunler">🛍️ Ürün Seçimi</button>
                <button type="button" class="tab-button" data-tab="gosterim">⚙️ Gösterim Ayarları</button>
            </div>

            <!-- GENEL AYARLAR -->
            <div class="tab-content active" id="genel">
                <div class="kampanya-card">
                    <h2>📝 Kampanya Mesajı</h2>
                    <p class="description">Zengin metin editörü ile kampanyanızı düzenleyin</p>
                    <?php
                    wp_editor($kampanya_mesaj, 'kampanya_mesaj', array(
                        'textarea_name' => 'kampanya_mesaj',
                        'media_buttons' => true,
                        'teeny' => false,
                        'textarea_rows' => 10,
                        'quicktags' => true,
                        'tinymce' => array(
                            'toolbar1' => 'formatselect,bold,italic,underline,strikethrough,forecolor,backcolor,alignleft,aligncenter,alignright,bullist,numlist,link,unlink',
                            'toolbar2' => 'undo,redo,removeformat,wp_adv',
                        )
                    ));
                    ?>
                    
                    <div class="mesaj-ornekleri">
                        <h3>💡 Hazır Mesaj Şablonları:</h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 15px;">
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 42px; color: #FFF; margin: 0 0 15px; text-shadow: 3px 3px 10px rgba(0,0,0,0.6); font-weight: 800; letter-spacing: 1px;">⭐ EFSANE KASIM ⭐</h2><p style="font-size: 24px; color: #FFF; font-weight: bold; margin: 0; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);">21-30 KASIM</p><p style="font-size: 48px; color: #FFD700; font-weight: 900; margin: 15px 0; text-shadow: 4px 4px 12px rgba(0,0,0,0.7);">Şimdi Alışveriş Zamanı!</p></div>'>Efsane Kasım</button>
                            
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 36px; color: #FFF; margin: 0 0 20px; text-shadow: 3px 3px 8px rgba(0,0,0,0.5); font-weight: 800;">🔥 MÜTHİŞ KASIM FIRSATLARI 🔥</h2><p style="font-size: 48px; color: #FFD700; font-weight: 900; margin: 0; text-shadow: 4px 4px 10px rgba(0,0,0,0.6);">26%</p><p style="font-size: 22px; color: #FFF; font-weight: bold; margin: 10px 0 0; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);"> A VARAN İNDİRİM</p></div>'>Müthiş Kasım</button>
                            
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 32px; color: #FFF; margin: 0 0 20px; text-shadow: 2px 2px 8px rgba(0,0,0,0.4); font-weight: 700;">🎁 İLK ALIŞVERİŞİNİZE ÖZEL 🎁</h2><div style="background: linear-gradient(135deg, rgba(255,215,0,0.3), rgba(255,107,53,0.3)); padding: 25px; border-radius: 20px; display: inline-block; margin: 15px 0; border: 3px solid rgba(255,215,0,0.5);"><p style="font-size: 18px; color: #FFF; margin: 0 0 10px; font-weight: 600;">İNDİRİM KODU</p><p style="font-size: 52px; color: #FFD700; font-weight: 900; margin: 0; letter-spacing: 4px; text-shadow: 3px 3px 8px rgba(0,0,0,0.6);">SELAM100</p></div><p style="font-size: 22px; color: #FFF; font-weight: bold; margin: 20px 0 0; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);">İlk alışverişinize özel <span style="color: #FFD700; font-size: 28px;">100 TL indirim!</span></p></div>'>İndirim Kodu</button>
                            
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 34px; color: #FFF; margin: 0 0 15px; text-shadow: 3px 3px 8px rgba(0,0,0,0.5); font-weight: 800;">📍 SEZON FIRSATLARI 📍</h2><p style="font-size: 52px; color: #FF3366; font-weight: 900; margin: 15px 0; text-shadow: 4px 4px 12px rgba(0,0,0,0.7); letter-spacing: 2px;">BÜYÜK İNDİRİM</p><p style="font-size: 38px; color: #FFD700; font-weight: 900; margin: 0; text-shadow: 3px 3px 10px rgba(0,0,0,0.6);">%70 E VARAN</p></div>'>Sezon Fırsatları</button>
                            
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 40px; color: #FFF; margin: 0 0 15px; text-shadow: 3px 3px 10px rgba(0,0,0,0.6); font-weight: 800;">💎 PREMIUM KOLEKSİYONU 💎</h2><p style="font-size: 22px; color: #FFF; margin: 0 0 10px; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);">Seçili premium ürünlerde</p><p style="font-size: 54px; color: #FFD700; font-weight: 900; margin: 10px 0; text-shadow: 4px 4px 12px rgba(0,0,0,0.7);">%25 İNDİRİM</p><p style="font-size: 16px; color: #FFF; margin: 15px 0 0; font-style: italic; text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">Stoklar tükenene kadar</p></div>'>Premium</button>
                            
                            <button type="button" class="button mesaj-yukle" data-mesaj='<div style="text-align: center;"><h2 style="font-size: 36px; color: #FFF; margin: 0 0 15px; text-shadow: 3px 3px 8px rgba(0,0,0,0.5); font-weight: 800;">⚡ FLAŞ İNDİRİM ⚡</h2><p style="font-size: 24px; color: #FFD700; font-weight: bold; margin: 0 0 20px; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);">SADECE BUGÜN!</p><p style="font-size: 46px; color: #FF3366; font-weight: 900; margin: 0; text-shadow: 4px 4px 10px rgba(0,0,0,0.7);">SON 24 SAAT</p><p style="font-size: 20px; color: #FFF; margin: 15px 0 0; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);">Kaçırma bu fırsatı!</p></div>'>Flaş İndirim</button>
                        </div>
                    </div>
                </div>

                <!-- YENİ: ROZET TASARIMLARI -->
                <div class="kampanya-card">
                    <h2>🏷️ Rozet Tasarımları</h2>
                    <p class="description">Farklı rozet tasarımları oluşturun. Her ürüne farklı bir rozet atayabilirsiniz.</p>

                    <div id="badge-designs-container">
                        <?php
                        if (empty($badge_designs)) {
                            $badge_designs = array(
                                array('text' => 'FREE SHIPPING', 'style' => 'pink'),
                                array('text' => 'NEW', 'style' => 'blue'),
                                array('text' => 'SALE', 'style' => 'red')
                            );
                        }
                        foreach ($badge_designs as $index => $badge):
                        ?>
                        <div class="badge-design-item" data-index="<?php echo $index; ?>">
                            <div class="badge-preview badge-style-<?php echo esc_attr($badge['style']); ?>">
                                <?php echo esc_html($badge['text']); ?>
                            </div>
                            <div class="badge-controls">
                                <input type="text"
                                       name="badge_designs[<?php echo $index; ?>][text]"
                                       value="<?php echo esc_attr($badge['text']); ?>"
                                       placeholder="Badge text"
                                       class="badge-text-input">
                                <select name="badge_designs[<?php echo $index; ?>][style]" class="badge-style-select">
                                    <option value="pink" <?php selected($badge['style'], 'pink'); ?>>Pink Gradient</option>
                                    <option value="blue" <?php selected($badge['style'], 'blue'); ?>>Blue Gradient</option>
                                    <option value="red" <?php selected($badge['style'], 'red'); ?>>Red Gradient</option>
                                    <option value="green" <?php selected($badge['style'], 'green'); ?>>Green Gradient</option>
                                    <option value="purple" <?php selected($badge['style'], 'purple'); ?>>Purple Gradient</option>
                                    <option value="gold" <?php selected($badge['style'], 'gold'); ?>>Gold Gradient</option>
                                    <option value="orange" <?php selected($badge['style'], 'orange'); ?>>Orange Gradient</option>
                                </select>
                                <button type="button" class="button remove-badge">
                                    <span class="dashicons dashicons-trash"></span>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="button button-secondary" id="add-badge-design">
                        <span class="dashicons dashicons-plus-alt"></span> Add New Badge Design
                    </button>
                </div>
            </div>

            <!-- TASARIM & ŞABLONLAR -->
            <div class="tab-content" id="tasarim">
                <div class="kampanya-card">
                    <h2>🎨 Arka Plan Seçimi</h2>
                    <p class="description">Hazır şablonlardan birini seçin veya kendi tasarımınızı yükleyin</p>
                    
                    <div class="sablon-secici">
                        <?php foreach ($sablonlar as $key => $sablon): ?>
                            <label class="sablon-item <?php echo $arkaplan_secenek === $key ? 'active' : ''; ?>">
                                <input type="radio" name="arkaplan_secenek" value="<?php echo esc_attr($key); ?>" <?php checked($arkaplan_secenek, $key); ?>>
                                <div class="sablon-preview">
                                    <img src="<?php echo esc_url($sablon['preview']); ?>" alt="<?php echo esc_attr($sablon['name']); ?>">
                                    <div class="sablon-overlay">
                                        <span class="sablon-check">✓</span>
                                    </div>
                                </div>
                                <div class="sablon-info">
                                    <strong><?php echo esc_html($sablon['name']); ?></strong>
                                    <small><?php echo esc_html($sablon['description']); ?></small>
                                </div>
                            </label>
                        <?php endforeach; ?>

                        <label class="sablon-item sablon-custom <?php echo $arkaplan_secenek === 'custom' ? 'active' : ''; ?>">
                            <input type="radio" name="arkaplan_secenek" value="custom" <?php checked($arkaplan_secenek, 'custom'); ?>>
                            <div class="sablon-preview">
                                <?php if (!empty($ozel_arkaplan_url)): ?>
                                    <img src="<?php echo esc_url($ozel_arkaplan_url); ?>" alt="Özel Arka Plan">
                                <?php else: ?>
                                    <div class="upload-placeholder">
                                        <span class="dashicons dashicons-upload"></span>
                                        <p>Özel Arka Plan Yükle</p>
                                    </div>
                                <?php endif; ?>
                                <div class="sablon-overlay">
                                    <span class="sablon-check">✓</span>
                                </div>
                            </div>
                            <div class="sablon-info">
                                <strong>Özel Tasarım</strong>
                                <small>Kendi arka planınızı yükleyin</small>
                            </div>
                        </label>
                    </div>

                    <div class="ozel-arkaplan-yukle" style="<?php echo $arkaplan_secenek === 'custom' ? '' : 'display:none;'; ?>">
                        <h3>📤 Özel Arka Plan Yükle</h3>
                        <div class="upload-container">
                            <input type="text" name="ozel_arkaplan_url" id="ozel_arkaplan_url" value="<?php echo esc_attr($ozel_arkaplan_url); ?>" placeholder="Arka plan URL'si" readonly>
                            <button type="button" class="button button-primary" id="upload_image_button">
                                <span class="dashicons dashicons-format-image"></span> Görsel Seç
                            </button>
                        </div>
                        <p class="description">Önerilen boyut: 1920x1080 px (JPG, PNG)</p>
                    </div>
                </div>

                <div class="kampanya-card">
                    <h2>📍 Modal Pozisyonu</h2>
                    <div class="pozisyon-secici">
                        <label>
                            <input type="radio" name="modal_pozisyon" value="top" <?php checked($modal_pozisyon, 'top'); ?>>
                            <span class="pozisyon-item">
                                <span class="dashicons dashicons-arrow-up-alt"></span>
                                <strong>Üst</strong>
                            </span>
                        </label>
                        <label>
                            <input type="radio" name="modal_pozisyon" value="center" <?php checked($modal_pozisyon, 'center'); ?>>
                            <span class="pozisyon-item">
                                <span class="dashicons dashicons-admin-site"></span>
                                <strong>Orta</strong>
                            </span>
                        </label>
                        <label>
                            <input type="radio" name="modal_pozisyon" value="bottom" <?php checked($modal_pozisyon, 'bottom'); ?>>
                            <span class="pozisyon-item">
                                <span class="dashicons dashicons-arrow-down-alt"></span>
                                <strong>Alt</strong>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="kampanya-card">
                    <h2>🎴 Product Card Design</h2>
                    <p class="description">Choose a professional design style for your product cards</p>

                    <div class="card-design-selector">
                        <label class="card-design-option <?php echo $card_design === 'classic' ? 'active' : ''; ?>">
                            <input type="radio" name="card_design" value="classic" <?php checked($card_design, 'classic'); ?>>
                            <div class="card-design-preview">
                                <div class="preview-badge">Classic</div>
                                <div class="preview-image"></div>
                                <div class="preview-price">$99</div>
                                <div class="preview-title">Product Name</div>
                                <div class="preview-button">Details</div>
                            </div>
                            <strong>Classic Gold</strong>
                            <small>Professional with gold price box and clean layout</small>
                        </label>

                        <label class="card-design-option <?php echo $card_design === 'modern' ? 'active' : ''; ?>">
                            <input type="radio" name="card_design" value="modern" <?php checked($card_design, 'modern'); ?>>
                            <div class="card-design-preview modern-preview">
                                <div class="preview-badge">Modern</div>
                                <div class="preview-image"></div>
                                <div class="preview-price">$99</div>
                                <div class="preview-title">Product Name</div>
                                <div class="preview-button">Details</div>
                            </div>
                            <strong>Modern Minimal</strong>
                            <small>Clean and minimal with subtle shadows</small>
                        </label>

                        <label class="card-design-option <?php echo $card_design === 'bold' ? 'active' : ''; ?>">
                            <input type="radio" name="card_design" value="bold" <?php checked($card_design, 'bold'); ?>>
                            <div class="card-design-preview bold-preview">
                                <div class="preview-badge">Bold</div>
                                <div class="preview-image"></div>
                                <div class="preview-price">$99</div>
                                <div class="preview-title">Product Name</div>
                                <div class="preview-button">Details</div>
                            </div>
                            <strong>Bold & Colorful</strong>
                            <small>Vibrant design with eye-catching elements</small>
                        </label>

                        <label class="card-design-option <?php echo $card_design === 'elegant' ? 'active' : ''; ?>">
                            <input type="radio" name="card_design" value="elegant" <?php checked($card_design, 'elegant'); ?>>
                            <div class="card-design-preview elegant-preview">
                                <div class="preview-badge">Elegant</div>
                                <div class="preview-image"></div>
                                <div class="preview-price">$99</div>
                                <div class="preview-title">Product Name</div>
                                <div class="preview-button">Details</div>
                            </div>
                            <strong>Elegant Glass</strong>
                            <small>Sophisticated with glassmorphism effects</small>
                        </label>

                        <label class="card-design-option <?php echo $card_design === 'ecommerce' ? 'active' : ''; ?>">
                            <input type="radio" name="card_design" value="ecommerce" <?php checked($card_design, 'ecommerce'); ?>>
                            <div class="card-design-preview ecommerce-preview">
                                <div class="preview-badge">Pro</div>
                                <div class="preview-image"></div>
                                <div class="preview-price">$99</div>
                                <div class="preview-title">Product Name</div>
                                <div class="preview-button">Add to Cart</div>
                            </div>
                            <strong>E-commerce Pro</strong>
                            <small>Professional e-commerce style with action buttons</small>
                        </label>
                    </div>
                </div>
            </div>

            <!-- ÜRÜN SEÇİMİ -->
            <div class="tab-content" id="urunler">
                <div class="kampanya-card">
                    <h2>🛍️ Kampanya Ürünleri</h2>
                    <p class="description">Kampanyada gösterilecek ürünleri seçin ve her birine farklı rozet atayın</p>

                    <div class="urun-secici">
                        <?php foreach ($urunler as $urun):
                            $resim_id = $urun->get_image_id();
                            $resim_url = wp_get_attachment_image_url($resim_id, 'thumbnail');
                            $secili = in_array($urun->get_id(), $secili_urunler);
                            $assigned_badge = isset($product_badges[$urun->get_id()]) ? $product_badges[$urun->get_id()] : '';
                            ?>
                            <div class="urun-item <?php echo $secili ? 'selected' : ''; ?>" data-product-id="<?php echo $urun->get_id(); ?>">
                                <input type="checkbox" name="urunler[]" value="<?php echo $urun->get_id(); ?>" <?php checked($secili); ?> class="urun-checkbox">
                                <div class="urun-card-admin">
                                    <?php if ($resim_url): ?>
                                        <img src="<?php echo esc_url($resim_url); ?>" alt="<?php echo esc_attr($urun->get_name()); ?>">
                                    <?php else: ?>
                                        <div class="no-image">
                                            <span class="dashicons dashicons-format-image"></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="urun-info">
                                        <strong><?php echo esc_html($urun->get_name()); ?></strong>
                                        <span class="urun-fiyat"><?php echo $urun->get_price_html(); ?></span>
                                    </div>
                                    <span class="urun-check">✓</span>
                                </div>
                                <div class="urun-badge-selector" style="<?php echo $secili ? '' : 'display:none;'; ?>">
                                    <label>Select Badge:</label>
                                    <select name="product_badges[<?php echo $urun->get_id(); ?>]" class="product-badge-select">
                                        <option value="">No Badge</option>
                                        <?php foreach ($badge_designs as $index => $badge): ?>
                                            <option value="<?php echo $index; ?>" <?php selected($assigned_badge, (string)$index); ?>>
                                                <?php echo esc_html($badge['text']) . ' (' . ucfirst($badge['style']) . ')'; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- GÖSTERİM AYARLARI -->
            <div class="tab-content" id="gosterim">
                <div class="kampanya-card">
                    <h2>⏱️ Gösterim Süresi</h2>
                    <p class="description">Modal kaç saniye sonra otomatik kapansın? (0 = Otomatik kapanma yok)</p>
                    <input type="number" name="modal_sure" value="<?php echo esc_attr($modal_sure); ?>" min="0" max="60" class="regular-text">
                    <span class="unit">saniye</span>
                </div>

                <div class="kampanya-card">
                    <h2>🔄 Gösterim Sıklığı</h2>
                    <p class="description">Modal kullanıcılara nasıl gösterilsin?</p>
                    <div class="siklik-secici">
                        <label class="siklik-item <?php echo $gosterim_siklik === 'always' ? 'active' : ''; ?>">
                            <input type="radio" name="gosterim_siklik" value="always" <?php checked($gosterim_siklik, 'always'); ?>>
                            <div class="siklik-content">
                                <span class="dashicons dashicons-update"></span>
                                <strong>Her Ziyarette Göster</strong>
                                <small>Kullanıcı her sayfayı yenilediğinde modal gösterilir. Kullanıcı "Bir daha gösterme" seçeneğini işaretleyebilir.</small>
                            </div>
                        </label>
                        <label class="siklik-item <?php echo $gosterim_siklik === 'once' ? 'active' : ''; ?>">
                            <input type="radio" name="gosterim_siklik" value="once" <?php checked($gosterim_siklik, 'once'); ?>>
                            <div class="siklik-content">
                                <span class="dashicons dashicons-saved"></span>
                                <strong>Sadece Bir Kez Göster</strong>
                                <small>Modal sadece ilk ziyarette gösterilir ve bir daha gösterilmez.</small>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="kampanya-card">
                    <h2>📱 Cihaz Ayarları</h2>
                    <label class="toggle-switch">
                        <input type="checkbox" name="sadece_masaustu" value="1" <?php checked($sadece_masaustu); ?>>
                        <span class="toggle-slider"></span>
                        <span class="toggle-label">Sadece masaüstü cihazlarda göster (Mobilde gizle)</span>
                    </label>
                </div>

                <div class="kampanya-card">
                    <h2>📄 Gösterilecek Sayfalar</h2>
                    <p class="description">Modal hangi sayfalarda görünsün?</p>
                    <div class="sayfa-secici">
                        <label>
                            <input type="checkbox" name="modal_sayfalar[]" value="all" <?php checked(in_array('all', $secili_sayfalar)); ?>>
                            <strong>Tüm Sayfalar</strong>
                        </label>
                        <label>
                            <input type="checkbox" name="modal_sayfalar[]" value="home" <?php checked(in_array('home', $secili_sayfalar)); ?>>
                            <strong>Anasayfa</strong>
                        </label>
                        <?php foreach ($sayfalar as $sayfa): ?>
                            <label>
                                <input type="checkbox" name="modal_sayfalar[]" value="page_<?php echo $sayfa->ID; ?>" <?php checked(in_array('page_' . $sayfa->ID, $secili_sayfalar)); ?>>
                                <?php echo esc_html($sayfa->post_title); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="kampanya-footer">
                <button type="submit" class="button button-primary button-hero">
                    <span class="dashicons dashicons-yes"></span> Ayarları Kaydet
                </button>
                <a href="<?php echo home_url(); ?>?kampanya_debug=1" class="button button-secondary" target="_blank">
                    <span class="dashicons dashicons-visibility"></span> Debug Önizleme
                </a>
            </div>
        </form>
    </div>
    <?php
}
