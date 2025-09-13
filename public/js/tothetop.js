jQuery(document).ready(function($){
    var btn = $('#tothetop-btn');
    btn.hide();

    $(window).scroll(function(){
        if ($(window).scrollTop() > tothetop_settings.scroll_offset) {
            btn.fadeIn();
        } else {
            btn.fadeOut();
        }
    });

    btn.on('click', function(){
        $('html, body').animate({scrollTop:0}, 600);
    });

    // Apply styles dynamically
    function applyStyles() {
        var size = tothetop_settings.size;
        if ($(window).width() <= 480) {
            size = tothetop_settings.mobile_size;
        } else if ($(window).width() <= 768) {
            size = tothetop_settings.tablet_size;
        }
        btn.css({
            'width': size + 'px',
            'height': size + 'px',
            'color': tothetop_settings.color,
            'position': 'fixed',
            'cursor': 'pointer',
            'display': 'flex',
            'align-items': 'center',
            'justify-content': 'center',
            'background': '#fff',
            'border-radius': '50%',
            'box-shadow': '0 2px 6px rgba(0,0,0,0.3)',
            [tothetop_settings.position]: tothetop_settings.offset_x + 'px',
            'bottom': tothetop_settings.offset_y + 'px',
            'z-index': '9999'
        });
    }
    applyStyles();
    $(window).resize(applyStyles);
});
