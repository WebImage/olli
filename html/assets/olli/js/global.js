ModalWindow = function($container) {
    this.$container = $container;
    this.$overlay = null;
}
ModalWindow.prototype.getOverlay = function() {
    var $body = $('body');
    if (!this.$overlay) {
        this.$overlay = $('<div />')
            .addClass('overlay')
            .css({
                backgroundColor: '#fff',
                opacity: 0.8,
                display: 'none',
                position:'absolute',
                left: 0,
                top: 0,
                width: $(window).width(),
                height: $(window).height()
            });
    }
    $body.append(this.$overlay);
    return this.$overlay;
}
ModalWindow.prototype.show = function() {
    this.getOverlay().show();

    var $container = this.$container;
    var $body = $('body');
    $container.css({
        visible: 'visible',
        position: 'absolute',
        backgroundColor: '#f00'
    });
    $body.append($container);

    this.layout();
    $container.show();
    $(window).on('resize', $.proxy(this.layout, this));
}
ModalWindow.prototype.hide = function() {
    this.$container.hide();
    this.$overlay.remove();
    $(window).off('resize', $.proxy(this.layout, this));
}
ModalWindow.prototype.layout = function() {
    this.$overlay.css({
        width: $(window).width(),
        height: $(window).height()
    });
    var l = (this.$container.outerWidth(true) > $(window).width()) ? 0     :     Math.round(($(window).width()/2) - (this.$container.outerWidth(true)/2));
    var t = (this.$container.outerHeight(true) > $(window).height()) ? 0   :     Math.round(($(window).height()/2) - (this.$container.outerHeight(true)/2));
    this.$container.css({
        left: l,
        top: t
    });
}

function createModalFromContainer($obj) {
    return new ModalWindow($obj);
}
// $(document).ready(function() {
//     var $container = $('<div />').text('Hello Test').css({display: 'none', border:'1px solid #000', width:500, padding:'50px'});
//     createModalFromContainer($container).show().hide();
// });