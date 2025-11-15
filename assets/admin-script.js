jQuery(document).ready(function($) {
    'use strict';

    // ====================================
    // TAB SİSTEMİ
    // ====================================
    
    $('.tab-button').click(function() {
        var tab = $(this).data('tab');
        
        $('.tab-button').removeClass('active');
        $(this).addClass('active');
        
        $('.tab-content').removeClass('active');
        $('#' + tab).addClass('active');
        
        // Tab değişimini localStorage'a kaydet
        localStorage.setItem('kampanya_modal_active_tab', tab);
    });
    
    // Son aktif tab'ı geri yükle
    var lastTab = localStorage.getItem('kampanya_modal_active_tab');
    if (lastTab) {
        $('.tab-button[data-tab="' + lastTab + '"]').click();
    }

    // ====================================
    // MESAJ ÖRNEKLERİNİ YÜKLEME
    // ====================================
    
    $('.mesaj-yukle').click(function() {
        var mesaj = $(this).data('mesaj');
        
        // TinyMCE varsa onu kullan, yoksa textarea'ya yaz
        if (typeof tinyMCE !== 'undefined' && tinyMCE.get('kampanya_mesaj')) {
            tinyMCE.get('kampanya_mesaj').setContent(mesaj);
        } else {
            $('#kampanya_mesaj').val(mesaj);
        }
        
        // Kullanıcıya bilgi ver
        $(this).text('✓ Yüklendi').addClass('button-primary');
        setTimeout(() => {
            $(this).removeClass('button-primary');
            var originalText = $(this).parent().find('.mesaj-yukle').eq($(this).index()).text();
            // Orijinal metni geri getir
        }, 1500);
    });

    // ====================================
    // ARKA PLAN SEÇİMİ
    // ====================================
    
    $('.sablon-item').click(function() {
        $('.sablon-item').removeClass('active');
        $(this).addClass('active');
        
        var value = $(this).find('input[type="radio"]').val();
        
        if (value === 'custom') {
            $('.ozel-arkaplan-yukle').slideDown(300);
        } else {
            $('.ozel-arkaplan-yukle').slideUp(300);
        }
    });
    
    // Sayfa yüklendiğinde custom seçiliyse göster
    if ($('input[name="arkaplan_secenek"]:checked').val() === 'custom') {
        $('.ozel-arkaplan-yukle').show();
    }

    // ====================================
    // MEDYA KÜTÜPHANESI
    // ====================================
    
    var customUploader;
    
    $('#upload_image_button').click(function(e) {
        e.preventDefault();
        
        // Medya kütüphanesi zaten açıksa kapat
        if (customUploader) {
            customUploader.open();
            return;
        }
        
        // Yeni medya kütüphanesi oluştur
        customUploader = wp.media({
            title: 'Arka Plan Görseli Seç',
            button: {
                text: 'Görseli Kullan'
            },
            multiple: false,
            library: {
                type: 'image'
            }
        });
        
        // Görsel seçildiğinde
        customUploader.on('select', function() {
            var attachment = customUploader.state().get('selection').first().toJSON();
            $('#ozel_arkaplan_url').val(attachment.url);
            
            // Önizleme güncelle
            var preview = $('.sablon-custom .sablon-preview');
            preview.html('<img src="' + attachment.url + '" alt="Özel Arka Plan"><div class="sablon-overlay"><span class="sablon-check">✓</span></div>');
            
            // Custom seçeneğini işaretle
            $('input[name="arkaplan_secenek"][value="custom"]').prop('checked', true).trigger('change');
            $('.sablon-item').removeClass('active');
            $('.sablon-custom').addClass('active');
        });
        
        customUploader.open();
    });

    // ====================================
    // BADGE MANAGEMENT
    // ====================================

    var badgeIndex = $('#badge-designs-container .badge-design-item').length;

    // Add new badge design
    $('#add-badge-design').click(function() {
        var newBadge = `
            <div class="badge-design-item" data-index="${badgeIndex}">
                <div class="badge-preview badge-style-pink">
                    NEW BADGE
                </div>
                <div class="badge-controls">
                    <input type="text"
                           name="badge_designs[${badgeIndex}][text]"
                           value="NEW BADGE"
                           placeholder="Badge text"
                           class="badge-text-input">
                    <select name="badge_designs[${badgeIndex}][style]" class="badge-style-select">
                        <option value="pink" selected>Pink Gradient</option>
                        <option value="blue">Blue Gradient</option>
                        <option value="red">Red Gradient</option>
                        <option value="green">Green Gradient</option>
                        <option value="purple">Purple Gradient</option>
                        <option value="gold">Gold Gradient</option>
                        <option value="orange">Orange Gradient</option>
                    </select>
                    <button type="button" class="button remove-badge">
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
            </div>
        `;
        $('#badge-designs-container').append(newBadge);
        badgeIndex++;
        updateProductBadgeOptions();
    });

    // Remove badge design
    $(document).on('click', '.remove-badge', function() {
        if (confirm('Are you sure you want to remove this badge?')) {
            $(this).closest('.badge-design-item').remove();
            updateProductBadgeOptions();
        }
    });

    // Update badge preview when text changes
    $(document).on('input', '.badge-text-input', function() {
        var text = $(this).val() || 'BADGE';
        $(this).closest('.badge-design-item').find('.badge-preview').text(text);
        updateProductBadgeOptions();
    });

    // Update badge preview when style changes
    $(document).on('change', '.badge-style-select', function() {
        var style = $(this).val();
        var preview = $(this).closest('.badge-design-item').find('.badge-preview');
        preview.removeClass().addClass('badge-preview badge-style-' + style);
        updateProductBadgeOptions();
    });

    // Update product badge options dropdown
    function updateProductBadgeOptions() {
        var options = '<option value="">No Badge</option>';
        $('.badge-design-item').each(function(index) {
            var text = $(this).find('.badge-text-input').val();
            var style = $(this).find('.badge-style-select').val();
            options += `<option value="${index}">${text} (${style.charAt(0).toUpperCase() + style.slice(1)})</option>`;
        });
        $('.product-badge-select').html(options);
    }

    // ====================================
    // ÜRÜN SEÇİMİ
    // ====================================

    $('.urun-item').click(function(e) {
        if ($(e.target).is('input[type="checkbox"], select, option')) return;

        var checkbox = $(this).find('.urun-checkbox');
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    });

    $(document).on('change', '.urun-checkbox', function() {
        var $item = $(this).closest('.urun-item');
        var $badgeSelector = $item.find('.urun-badge-selector');

        if ($(this).is(':checked')) {
            $item.addClass('selected');
            $badgeSelector.slideDown(200);
        } else {
            $item.removeClass('selected');
            $badgeSelector.slideUp(200);
        }
    });

    // ====================================
    // SIKLIK SEÇİMİ
    // ====================================

    $('.siklik-item').click(function() {
        $('.siklik-item').removeClass('active');
        $(this).addClass('active');
    });

    // ====================================
    // CARD DESIGN SEÇİMİ
    // ====================================

    $('.card-design-option').click(function() {
        $('.card-design-option').removeClass('active');
        $(this).addClass('active');
    });

    // ====================================
    // FORM VALİDASYONU
    // ====================================
    
    $('#kampanya-modal-form').submit(function(e) {
        var errors = [];
        
        // En az bir ürün seçilmiş mi?
        if ($('input[name="urunler[]"]:checked').length === 0) {
            errors.push('Lütfen en az bir ürün seçin.');
        }
        
        // Kampanya mesajı boş mu?
        var mesaj = '';
        if (typeof tinyMCE !== 'undefined' && tinyMCE.get('kampanya_mesaj')) {
            mesaj = tinyMCE.get('kampanya_mesaj').getContent();
        } else {
            mesaj = $('#kampanya_mesaj').val();
        }
        
        if (!mesaj || mesaj.trim() === '') {
            errors.push('Lütfen kampanya mesajı girin.');
        }
        
        // Custom arka plan seçilmişse URL kontrol et
        if ($('input[name="arkaplan_secenek"]:checked').val() === 'custom') {
            var customUrl = $('#ozel_arkaplan_url').val();
            if (!customUrl || customUrl.trim() === '') {
                errors.push('Özel arka plan seçtiniz ancak görsel yüklemediniz.');
            }
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            alert('Lütfen aşağıdaki hataları düzeltin:\n\n' + errors.join('\n'));
            return false;
        }
        
        // Form gönderilirken loading göster
        $(this).find('.button-primary').prop('disabled', true).html('<span class="dashicons dashicons-update-alt" style="animation: spin 1s linear infinite;"></span> Kaydediliyor...');
    });

    // ====================================
    // KEYBOARD SHORTCUTs
    // ====================================
    
    $(document).keydown(function(e) {
        // Ctrl/Cmd + S ile kaydet
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            $('#kampanya-modal-form').submit();
        }
        
        // Ctrl/Cmd + 1-4 ile tab değiştir
        if (e.ctrlKey || e.metaKey) {
            var tabIndex = parseInt(e.key);
            if (tabIndex >= 1 && tabIndex <= 4) {
                e.preventDefault();
                $('.tab-button').eq(tabIndex - 1).click();
            }
        }
    });

    // ====================================
    // ÖNCE YÜKLENMİŞ ÜRÜN KARTLARINI İŞARETLE
    // ====================================
    
    $('.urun-item input[type="checkbox"]:checked').each(function() {
        $(this).closest('.urun-item').addClass('selected');
    });

    // ====================================
    // TOOLTIP (İsteğe bağlı)
    // ====================================
    
    $('[data-tooltip]').hover(
        function() {
            var tooltip = $('<div class="kampanya-tooltip"></div>').text($(this).data('tooltip'));
            $('body').append(tooltip);
            var offset = $(this).offset();
            tooltip.css({
                top: offset.top - tooltip.outerHeight() - 5,
                left: offset.left + ($(this).outerWidth() / 2) - (tooltip.outerWidth() / 2)
            });
        },
        function() {
            $('.kampanya-tooltip').remove();
        }
    );

    // ====================================
    // ANIMASYON EKLE
    // ====================================
    
    var style = document.createElement('style');
    style.innerHTML = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .kampanya-tooltip {
            position: absolute;
            background: #1d2327;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            z-index: 99999;
            white-space: nowrap;
            pointer-events: none;
        }
    `;
    document.head.appendChild(style);

    // ====================================
    // LANGUAGE SWITCHER
    // ====================================

    $('#plugin_language_selector').change(function() {
        var selectedLang = $(this).val();
        $('#plugin_language_hidden').val(selectedLang);
        // Auto-save the form to apply language change
        $('#kampanya-modal-form').submit();
    });

    // ====================================
    // CONSOLE LOG
    // ====================================

    console.log('Kampanya Modal Admin Panel yüklendi ✓');
    console.log('Keyboard shortcuts:');
    console.log('  Ctrl/Cmd + S: Kaydet');
    console.log('  Ctrl/Cmd + 1-4: Tab değiştir');
});
