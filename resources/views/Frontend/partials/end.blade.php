<!-- AOS Animation Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 50, // Muncul lebih awal saat scroll
        delay: 0,
        anchorPlacement: 'top-bottom', // Animasi dipicu saat bagian atas elemen masuk ke bawah viewport
    });
</script>

@stack('scripts')

{{-- Global Meta Pixel & GTM Event Tracking (WhatsApp Lead + Form Contact) --}}
<script>
document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href*="wa.me"], a[href*="api.whatsapp.com"]');
    if (!link) return;

    var fbclid = new URLSearchParams(location.search).get('fbclid');
    if (fbclid && link.href.indexOf('fbclid') === -1) {
        link.href += (link.href.indexOf('?') === -1 ? '?' : '&') + 'fbclid=' + encodeURIComponent(fbclid);
    }

    if (typeof fbq === 'function') {
        fbq('track', 'Lead', {
            content_name: document.title,
            content_category: 'WhatsApp'
        });
    }
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: 'whatsapp_lead',
        page_title: document.title,
        page_path: location.pathname
    });
}, true);

document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.action) return;
    if (form.action.indexOf('/inquiry/') !== -1 || form.action.indexOf('/guest-booking/store') !== -1) {
        if (typeof fbq === 'function') {
            fbq('track', 'Contact', {
                content_name: document.title,
                content_category: 'Form Submit'
            });
        }
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'contact_submit',
            page_title: document.title,
            page_path: location.pathname
        });
    }
}, true);
</script>
