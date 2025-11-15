jQuery(document).ready(function($) {
    'use strict';

    var cookieName = 'kampanya_modal_gosterildi';
    var gosterimSiklik = kampanyaModal.gosterimSiklik; // 'always' veya 'once'
    var modalSure = kampanyaModal.sure; // Otomatik kapanma süresi (ms)
    var birDahaGostermeChecked = false;

    // Debug log
    console.log('Kampanya Modal Başlatıldı');
    console.log('Gösterim Sıklığı:', gosterimSiklik);
    console.log('Modal Süresi:', modalSure / 1000, 'saniye');
    console.log('Mevcut Cookie:', getCookie(cookieName));

    // Gösterim kontrolü
    var modalGoster = false;

    if (gosterimSiklik === 'always') {
        // Her zaman göster modunda, sadece kullanıcı "bir daha gösterme"yi işaretleyip kapattıysa gösterme
        var kullaniciKapatti = getCookie(cookieName + '_user_closed');
        if (!kullaniciKapatti) {
            modalGoster = true;
        } else {
            console.log('Kullanıcı "bir daha gösterme"yi işaretlemiş, modal gösterilmiyor');
        }
    } else if (gosterimSiklik === 'once') {
        // Sadece bir kez göster modunda, cookie varsa gösterme
        if (!getCookie(cookieName)) {
            modalGoster = true;
        } else {
            console.log('Modal daha önce gösterilmiş (once modu), tekrar gösterilmiyor');
        }
    }

    if (!modalGoster) {
        return;
    }

    // Modalı göster
    $('#kampanya-modal').fadeIn(500);
    console.log('Modal gösteriliyor...');

    // Otomatik kapanma ve countdown
    var autoCloseTimer;
    var countdownInterval;
    var remainingSeconds = modalSure / 1000;

    if (modalSure > 0) {
        // Countdown güncelleme
        countdownInterval = setInterval(function() {
            remainingSeconds--;
            $('#countdown-seconds').text(remainingSeconds);

            if (remainingSeconds <= 0) {
                clearInterval(countdownInterval);
            }
        }, 1000);

        // Otomatik kapanma
        autoCloseTimer = setTimeout(function() {
            console.log('Modal otomatik kapatılıyor...');
            clearInterval(countdownInterval);
            kapat(false);
        }, modalSure);
    }

    // "Bir daha gösterme" checkbox değişimi
    $('#bir-daha-gosterme-checkbox').change(function() {
        birDahaGostermeChecked = $(this).is(':checked');
        console.log('Bir daha gösterme:', birDahaGostermeChecked);

        // Checkbox işaretlendiğinde otomatik kapanma timer'ını iptal et
        if (birDahaGostermeChecked && autoCloseTimer) {
            clearTimeout(autoCloseTimer);
            clearInterval(countdownInterval);
            $('#modal-countdown').fadeOut(300);
            console.log('Otomatik kapanma timer iptal edildi');
        }
    });

    // Kapatma butonuna tıklama
    $('.modal-close').click(function() {
        if (autoCloseTimer) clearTimeout(autoCloseTimer);
        if (countdownInterval) clearInterval(countdownInterval);
        kapat(birDahaGostermeChecked);
    });

    // Overlay dışına tıklama
    $('.modal-overlay').click(function(e) {
        if (e.target === this) {
            if (autoCloseTimer) clearTimeout(autoCloseTimer);
            if (countdownInterval) clearInterval(countdownInterval);
            kapat(birDahaGostermeChecked);
        }
    });

    // ESC tuşu ile kapatma
    $(document).keyup(function(e) {
        if (e.key === "Escape" && $('#kampanya-modal').is(':visible')) {
            if (autoCloseTimer) clearTimeout(autoCloseTimer);
            if (countdownInterval) clearInterval(countdownInterval);
            kapat(birDahaGostermeChecked);
        }
    });

    /**
     * Modalı kapat ve cookie yönetimini yap
     * @param {boolean} kullaniciKapatmakIstiyor - Kullanıcı "bir daha gösterme"yi işaretledi mi?
     */
    function kapat(kullaniciKapatmakIstiyor) {
        console.log('Modal kapatılıyor...');
        console.log('Kullanıcı bir daha gösterme istedi:', kullaniciKapatmakIstiyor);
        console.log('Gösterim Modu:', gosterimSiklik);

        $('#kampanya-modal').fadeOut(400, function() {
            if (gosterimSiklik === 'always') {
                // "Her zaman göster" modunda
                if (kullaniciKapatmakIstiyor) {
                    // Kullanıcı "bir daha gösterme"yi işaretlediyse kalıcı cookie kaydet
                    setCookie(cookieName + '_user_closed', 'true', 365);
                    console.log('Kullanıcı tercihi kaydedildi (bir daha gösterilmeyecek)');
                } else {
                    // Normal kapatma, cookie kaydetme (bir sonraki sayfada tekrar gösterilecek)
                    console.log('Normal kapatma - Modal bir sonraki sayfada tekrar gösterilecek');
                }
            } else if (gosterimSiklik === 'once') {
                // "Sadece bir kez göster" modunda her zaman cookie kaydet
                setCookie(cookieName, 'true', 365);
                console.log('Cookie kaydedildi (sadece bir kez göster modu)');
                
                if (kullaniciKapatmakIstiyor) {
                    // Ekstra bir işaret koy
                    setCookie(cookieName + '_user_closed', 'true', 365);
                    console.log('Kullanıcı tercihi de kaydedildi');
                }
            }
        });
    }

    /**
     * Cookie okuma fonksiyonu
     */
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    /**
     * Cookie kaydetme fonksiyonu
     */
    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
        console.log('Cookie ayarlandı:', name, '=', value);
    }

    /**
     * Cookie silme fonksiyonu (debug için)
     */
    function deleteCookie(name) {
        document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        console.log('Cookie silindi:', name);
    }

    /**
     * Tüm kampanya cookie'lerini sil (debug için)
     */
    function deleteAllKampanyaCookies() {
        deleteCookie(cookieName);
        deleteCookie(cookieName + '_user_closed');
        console.log('Tüm kampanya cookie\'leri silindi');
    }

    // Debug modu - URL'de ?kampanya_debug=1 varsa
    if (window.location.search.indexOf('kampanya_debug=1') !== -1) {
        console.log('========================================');
        console.log('KAMPANYA MODAL DEBUG MODU');
        console.log('========================================');
        console.log('Gösterim Sıklığı:', gosterimSiklik);
        console.log('Modal Süresi:', modalSure / 1000, 'saniye');
        console.log('Cookie (gosterildi):', getCookie(cookieName));
        console.log('Cookie (user_closed):', getCookie(cookieName + '_user_closed'));
        console.log('========================================');
        console.log('Cookie\'leri temizlemek için: deleteAllKampanyaCookies()');
        console.log('========================================');
        
        // Global fonksiyon olarak tanımla
        window.deleteAllKampanyaCookies = deleteAllKampanyaCookies;
    }
});
