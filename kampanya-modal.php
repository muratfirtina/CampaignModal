<?php
/**
 * Plugin Name: Kampanya Modal Eklentisi Pro
 * Description: Profesyonel kampanya modalı - Hazır şablonlar, özel arka planlar ve gelişmiş ayarlar
 * Version:     3.2
 * Author:      Murat Fırtına
 */

if (!defined('ABSPATH')) {
    exit;
}

define('KAMPANYA_MODAL_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('KAMPANYA_MODAL_PLUGIN_URL', plugin_dir_url(__FILE__));

include_once KAMPANYA_MODAL_PLUGIN_DIR . 'admin-page.php';

add_action('wp_footer', 'kampanya_modal_html');
add_action('wp_enqueue_scripts', 'kampanya_modal_scripts');

function kampanya_modal_html() {
    // Sayfa kontrolü
    $sayfalar = get_option('kampanya_modal_sayfalar', array());
    if (!empty($sayfalar)) {
        $show = false;

        if (in_array('all', $sayfalar)) {
            $show = true;
        } elseif (is_front_page() && in_array('home', $sayfalar)) {
            $show = true;
        } else {
            foreach ($sayfalar as $page) {
                if (strpos($page, 'page_') === 0) {
                    $page_id = intval(substr($page, 5));
                    if (is_page($page_id)) {
                        $show = true;
                        break;
                    }
                }
            }
        }

        if (!$show) {
            return;
        }
    }

    // Mobil kontrolü
    $sadece_masaustu = get_option('kampanya_sadece_masaustu', 0);
    if ($sadece_masaustu && wp_is_mobile()) {
        return;
    }

    $kampanya_urunler = get_option('kampanya_urunler');
    $kampanya_mesaj = get_option('kampanya_mesaj');
    $arkaplan_secenek = get_option('kampanya_arkaplan_secenek', 'template1');
    $ozel_arkaplan_url = get_option('kampanya_ozel_arkaplan_url', '');
    $gosterim_siklik = get_option('kampanya_gosterim_siklik', 'once');
    $modal_pozisyon = get_option('kampanya_modal_pozisyon', 'center');
    
    // Rozet ayarları
    $rozet_metni = get_option('kampanya_rozet_metni', 'ÜCRETSİZ MONTAJ');
    $rozet_aktif = get_option('kampanya_rozet_aktif', 1);

    if (empty($kampanya_urunler) || empty($kampanya_mesaj)) {
        return;
    }

    // Hazır şablon arka planları
    $sablonlar = array(
        'template1' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template1.svg',
        'template2' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template2.svg',
        'template3' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template3.svg',
        'template4' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template4.svg',
        'template5' => KAMPANYA_MODAL_PLUGIN_URL . 'assets/backgrounds/template5.svg',
    );

    // Arka plan URL'si
    if ($arkaplan_secenek === 'custom' && !empty($ozel_arkaplan_url)) {
        $arkaplan_url = $ozel_arkaplan_url;
    } elseif (isset($sablonlar[$arkaplan_secenek])) {
        $arkaplan_url = $sablonlar[$arkaplan_secenek];
    } else {
        $arkaplan_url = $sablonlar['template1'];
    }

    // Ürün kartlarını oluştur
    $urun_kartlari = '';
    foreach ($kampanya_urunler as $urun_id) {
        $urun = wc_get_product($urun_id);
        if (!$urun) continue;

        $resim_id = $urun->get_image_id();
        $resim_url = wp_get_attachment_image_url($resim_id, 'medium');
        if (!$resim_url) {
            $resim_url = wc_placeholder_img_src();
        }
        
        $link = $urun->get_permalink();
        $fiyat = $urun->get_price();
        $indirimli_fiyat = $urun->get_sale_price();
        $eski_fiyat = $urun->get_regular_price();

        // İndirim oranı hesapla
        $indirim_orani = 0;
        if ($indirimli_fiyat && $eski_fiyat > $indirimli_fiyat) {
            $indirim_orani = round((($eski_fiyat - $indirimli_fiyat) / $eski_fiyat) * 100);
        }

        // Fiyat HTML'i oluştur
        $fiyat_html = '';
        if ($indirimli_fiyat && $eski_fiyat > $indirimli_fiyat) {
            $fiyat_html = '
                <div class="fiyat-container">
                    <div class="indirim-rozet">%' . $indirim_orani . ' İndirim</div>
                    <span class="eski-fiyat">' . wc_price($eski_fiyat) . '</span>
                    <div class="fiyat-kutu">
                        <span class="indirimli-fiyat">' . wc_price($indirimli_fiyat) . '</span>
                    </div>
                </div>
            ';
        } else {
            $fiyat_html = '
                <div class="fiyat-container">
                    <div class="fiyat-kutu">
                        <span class="normal-fiyat">' . wc_price($fiyat) . '</span>
                    </div>
                </div>
            ';
        }

        // Ürün kısa açıklaması
        $urun_aciklama = $urun->get_short_description();
        if (empty($urun_aciklama)) {
            $urun_aciklama = wp_trim_words($urun->get_description(), 10, '...');
        }
        
        // Rozet HTML'i (Admin ayarlarından)
        $rozet_html = '';
        if ($rozet_aktif && !empty($rozet_metni)) {
            $rozet_html = '<div class="ucretsiz-rozet">' . esc_html($rozet_metni) . '</div>';
        }
        
        // Ürün kartını oluştur
        $urun_kartlari .= '
            <div class="urun-card">
                ' . $rozet_html . '
                <a href="' . esc_url($link) . '" class="urun-resim-link">
                    <img src="' . esc_url($resim_url) . '" alt="' . esc_attr($urun->get_name()) . '">
                </a>
                <div class="urun-bilgi">
                    ' . $fiyat_html . '
                    <h4><a href="' . esc_url($link) . '">' . esc_html($urun->get_name()) . '</a></h4>
                    <p class="urun-aciklama">' . wp_kses_post($urun_aciklama) . '</p>
                    <a href="' . esc_url($link) . '" class="urun-detay-btn">Detayları Gör</a>
                </div>
            </div>
        ';
    }

    $pozisyon_class = 'modal-' . esc_attr($modal_pozisyon);

    echo '<div id="kampanya-modal" class="modal-overlay ' . $pozisyon_class . '" style="display:none;">
            <div class="modal-background" style="background-image: url(\'' . esc_url($arkaplan_url) . '\');"></div>
            <div class="modal-content">
                <button class="modal-close" aria-label="Kapat">&times;</button>
                <div class="modal-header">
                    ' . wp_kses_post($kampanya_mesaj) . '
                </div>
                <div class="urun-slider">
                    ' . $urun_kartlari . '
                </div>
                <div class="modal-footer">
                    <label class="bir-daha-gosterme">
                        <input type="checkbox" id="bir-daha-gosterme-checkbox">
                        Bir daha gösterme
                    </label>
                </div>
            </div>
          </div>';
}

function kampanya_modal_scripts() {
    wp_enqueue_style('kampanya-modal-style', KAMPANYA_MODAL_PLUGIN_URL . 'style.css', array(), '3.2');
    wp_enqueue_script('jquery');
    wp_enqueue_script('kampanya-modal-script', KAMPANYA_MODAL_PLUGIN_URL . 'script.js', array('jquery'), '3.2', true);

    $gosterim_siklik = get_option('kampanya_gosterim_siklik', 'once');
    $modal_sure = get_option('kampanya_modal_sure', 0);

    wp_localize_script('kampanya-modal-script', 'kampanyaModal', array(
        'sure' => $modal_sure * 1000,
        'gosterimSiklik' => $gosterim_siklik,
    ));
}
