jQuery('.mobile-nav ').click(function () {
    jQuery('body').toggleClass('open-menu');
    jQuery('.nav-section-title').toggleClass('d-none');
});

jQuery('.closeIcn > span, .overlay ').click(function () {
    jQuery('body').removeClass('open-menu');
});

jQuery('.search-toggle ').click(function () {
    jQuery('body').toggleClass('search-open');
});

//---side-nav-active------
$('.sidebar-list-item .list-unstyled > li > a').click(function () {
    $(this).parent('.sidebar-list-item .list-unstyled > li').toggleClass('active');
    $(this).parent('.sidebar-list-item .list-unstyled > li').siblings().removeClass('active');
    $(this).parent('.sidebar-list-item .list-unstyled > li').siblings().children('.sidebar-list-item .list-unstyled > li > ul').slideUp();
    $(this).parent('.sidebar-list-item .list-unstyled > li').children('.sidebar-list-item .list-unstyled > li ul').slideToggle();
});


$(".disableInput").on('keydown', function (event) {
    event.preventDefault();
})







