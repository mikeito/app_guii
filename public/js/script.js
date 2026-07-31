$(document).ready(function () {
    var $wrapper = $('.main-wrapper'); var $slimScrolls = $('.slimscroll'); var $pageWrapper = $('.page-wrapper'); feather.replace(); $(window).resize(function () { if ($('.page-wrapper').length > 0) { var height = $(window).height(); $(".page-wrapper").css("min-height", height); } }); $('body').append('<div class="sidebar-overlay"></div>'); $(document).on('click', '#mobile_btn', function () { $wrapper.toggleClass('slide-nav'); $('.sidebar-overlay').toggleClass('opened'); $('html').addClass('menu-opened'); $('#task_window').removeClass('opened'); return false; }); $(".sidebar-overlay").on("click", function () { $('html').removeClass('menu-opened'); $(this).removeClass('opened'); $wrapper.removeClass('slide-nav'); $('.sidebar-overlay').removeClass('opened'); $('#task_window').removeClass('opened'); }); $(document).on("click", ".hideset", function () { $(this).parent().parent().parent().hide(); }); $(document).on("click", ".delete-set", function () { $(this).parent().parent().hide(); }); if ($('.product-slide').length > 0) { $('.product-slide').owlCarousel({ items: 1, margin: 30, dots: false, nav: true, loop: false, responsiveClass: true, responsive: { 0: { items: 1 }, 800: { items: 1 }, 1170: { items: 1 } } }); }
    if ($('.owl-product').length > 0) { var owl = $('.owl-product'); owl.owlCarousel({ margin: 10, dots: false, nav: true, loop: false, touchDrag: false, mouseDrag: false, responsive: { 0: { items: 2 }, 768: { items: 4 }, 1170: { items: 8 } } }); }
    // if ($('.datanew').length > 0) { $('.datanew').DataTable({ "bFilter": true, "sDom": 'fBtlpi', 'pagingType': 'numbers', "ordering": true, "language": { search: ' ', sLengthMenu: '_MENU_', searchPlaceholder: "Search...", info: "_START_ - _END_ of _TOTAL_ items", }, initComplete: (settings, json) => { $('.dataTables_filter').appendTo('#tableSearch'); $('.dataTables_filter').appendTo('.search-input'); }, }); }
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader(); reader.onload = function (e) { $('#blah').attr('src', e.target.result); }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imgInp").change(function () { readURL(this); }); if ($('.datatable').length > 0) { $('.datatable').DataTable({ "bFilter": false }); }
    setTimeout(function () { $('#global-loader'); setTimeout(function () { $("#global-loader").fadeOut("slow"); }, 100); }, 500); if ($('.datetimepicker').length > 0) { $('.datetimepicker').datetimepicker({ format: 'DD-MM-YYYY', icons: { up: "fas fa-angle-up", down: "fas fa-angle-down", next: 'fas fa-angle-right', previous: 'fas fa-angle-left' } }); }
    if ($('.toggle-password').length > 0) { $(document).on('click', '.toggle-password', function () { $(this).toggleClass("fa-eye fa-eye-slash"); var input = $(".pass-input"); if (input.attr("type") == "password") { input.attr("type", "text"); } else { input.attr("type", "password"); } }); }
    if ($('.toggle-passwords').length > 0) { $(document).on('click', '.toggle-passwords', function () { $(this).toggleClass("fa-eye fa-eye-slash"); var input = $(".pass-inputs"); if (input.attr("type") == "password") { input.attr("type", "text"); } else { input.attr("type", "password"); } }); }
    if ($('.toggle-passworda').length > 0) { $(document).on('click', '.toggle-passworda', function () { $(this).toggleClass("fa-eye fa-eye-slash"); var input = $(".pass-inputs"); if (input.attr("type") == "password") { input.attr("type", "text"); } else { input.attr("type", "password"); } }); }
    if ($('.select').length > 0) { $('.select').select2({ minimumResultsForSearch: -1, width: '100%' }); }
    if ($('.counter').length > 0) { $('.counter').counterUp({ delay: 20, time: 2000 }); }
    if ($('#timer-countdown').length > 0) { $('#timer-countdown').countdown({ from: 180, to: 0, movingUnit: 1000, timerEnd: undefined, outputPattern: '$day Day $hour : $minute : $second', autostart: true }); }
    if ($('#timer-countup').length > 0) { $('#timer-countup').countdown({ from: 0, to: 180 }); }
    if ($('#timer-countinbetween').length > 0) { $('#timer-countinbetween').countdown({ from: 30, to: 20 }); }
    if ($('#timer-countercallback').length > 0) { $('#timer-countercallback').countdown({ from: 10, to: 0, timerEnd: function () { this.css({ 'text-decoration': 'line-through' }).animate({ 'opacity': .5 }, 500); } }); }
    if ($('#timer-outputpattern').length > 0) { $('#timer-outputpattern').countdown({ outputPattern: '$day Days $hour Hour $minute Min $second Sec..', from: 60 * 60 * 24 * 3 }); }
    if ($('#summernote').length > 0) { $('#summernote').summernote({ height: 300, minHeight: null, maxHeight: null, focus: true }); }
    if ($slimScrolls.length > 0) { $slimScrolls.slimScroll({ height: 'auto', width: '100%', position: 'right', size: '7px', color: '#ccc', wheelStep: 10, touchScrollStep: 100 }); var wHeight = $(window).height() - 60; $slimScrolls.height(wHeight); $('.sidebar .slimScrollDiv').height(wHeight); $(window).resize(function () { var rHeight = $(window).height() - 60; $slimScrolls.height(rHeight); $('.sidebar .slimScrollDiv').height(rHeight); }); }
    var Sidemenu = function () { this.$menuItem = $('#sidebar-menu a'); }; function init() {
        var $this = Sidemenu; $('#sidebar-menu a').on('click', function (e) {
            if ($(this).parent().hasClass('submenu')) { e.preventDefault(); }
            if (!$(this).hasClass('subdrop')) { $('ul', $(this).parents('ul:first')).slideUp(250); $('a', $(this).parents('ul:first')).removeClass('subdrop'); $(this).next('ul').slideDown(350); $(this).addClass('subdrop'); } else if ($(this).hasClass('subdrop')) { $(this).removeClass('subdrop'); $(this).next('ul').slideUp(350); }
        }); $('#sidebar-menu ul li.submenu a.active').parents('li:last').children('a:first').addClass('active').trigger('click');
    }
    init(); $(document).on('mouseover', function (e) {
        e.stopPropagation(); if ($('body').hasClass('mini-sidebar') && $('#toggle_btn').is(':visible')) {
            var targ = $(e.target).closest('.sidebar, .header-left').length; if (targ) { $('body').addClass('expand-menu'); $('.subdrop + ul').slideDown(); } else { $('body').removeClass('expand-menu'); $('.subdrop + ul').slideUp(); }
            return false;
        }
    }); $(document).on('click', '#toggle_btn', function () {
        if ($('body').hasClass('mini-sidebar')) { $('body').removeClass('mini-sidebar'); $(this).addClass('active'); $('.subdrop + ul').slideDown(); localStorage.setItem('screenModeNightTokenState', 'night'); setTimeout(function () { $("body").removeClass("mini-sidebar"); $(".header-left").addClass("active"); }, 100); } else { $('body').addClass('mini-sidebar'); $(this).removeClass('active'); $('.subdrop + ul').slideUp(); localStorage.removeItem('screenModeNightTokenState', 'night'); setTimeout(function () { $("body").addClass("mini-sidebar"); $(".header-left").removeClass("active"); }, 100); }
        return false;
    }); if (localStorage.getItem('screenModeNightTokenState') == 'night') { setTimeout(function () { $("body").removeClass("mini-sidebar"); $(".header-left").addClass("active"); }, 100); }
    $('.submenus').on('click', function () { $('body').addClass('sidebarrightmenu'); }); $('#searchdiv').on('click', function () { $('.searchinputs').addClass('show'); }); $('.search-addon span').on('click', function () { $('.searchinputs').removeClass('show'); }); $(document).on('click', '#filter_search', function () { $('#filter_inputs').slideToggle("slow"); }); $(document).on('click', '#filter_search1', function () { $('#filter_inputs1').slideToggle("slow"); }); $(document).on('click', '#filter_search2', function () { $('#filter_inputs2').slideToggle("slow"); }); $(document).on('click', '#filter_search', function () { $('#filter_search').toggleClass("setclose"); }); $(document).on("click", ".productset", function () { $(this).toggleClass("active"); }); $('.inc.button').click(function () { var $this = $(this), $input = $this.prev('input'), $parent = $input.closest('div'), newValue = parseInt($input.val()) + 1; $parent.find('.inc').addClass('a' + newValue); $input.val(newValue); newValue += newValue; }); $('.dec.button').click(function () { var $this = $(this), $input = $this.next('input'), $parent = $input.closest('div'), newValue = parseInt($input.val()) - 1; console.log($parent); $parent.find('.inc').addClass('a' + newValue); $input.val(newValue); newValue += newValue; }); if ($('.custom-file-container').length > 0) {
        var firstUpload = new FileUploadWithPreview('myFirstImage')
        var secondUpload = new FileUploadWithPreview('mySecondImage')
    }
    $('.counters').each(function () { var $this = $(this), countTo = $this.attr('data-count'); $({ countNum: $this.text() }).animate({ countNum: countTo }, { duration: 2000, easing: 'linear', step: function () { $this.text(Math.floor(this.countNum)); }, complete: function () { $this.text(this.countNum); } }); }); if ($('.toggle-password').length > 0) { $(document).on('click', '.toggle-password', function () { $(this).toggleClass("fa-eye fa-eye"); var input = $(".pass-input"); if (input.attr("type") == "text") { input.attr("type", "text"); } else { input.attr("type", "password"); } }); }
    if ($('.win-maximize').length > 0) { $('.win-maximize').on('click', function (e) { if (!document.fullscreenElement) { document.documentElement.requestFullscreen(); } else { if (document.exitFullscreen) { document.exitFullscreen(); } } }) }
    $(document).on('click', '#check_all', function () { $('.checkmail').click(); return false; }); if ($('.checkmail').length > 0) { $('.checkmail').each(function () { $(this).on('click', function () { if ($(this).closest('tr').hasClass('checked')) { $(this).closest('tr').removeClass('checked'); } else { $(this).closest('tr').addClass('checked'); } }); }); }
    if ($('.popover-list').length > 0) {
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) { return new bootstrap.Popover(popoverTriggerEl) })
    }
    if ($('.clipboard').length > 0) { var clipboard = new Clipboard('.btn'); }
    var chatAppTarget = $('.chat-window'); (function () {
        if ($(window).width() > 991)
            chatAppTarget.removeClass('chat-slide'); $(document).on("click", ".chat-window .chat-users-list a.media", function () {
                if ($(window).width() <= 991) { chatAppTarget.addClass('chat-slide'); }
                return false;
            }); $(document).on("click", "#back_user_list", function () {
                if ($(window).width() <= 991) { chatAppTarget.removeClass('chat-slide'); }
                return false;
            });
    })(); $(document).on('click', '.mail-important', function () { $(this).find('i.fa').toggleClass('fa-star').toggleClass('fa-star-o'); }); var selectAllItems = "#select-all"; var checkboxItem = ":checkbox"; $(selectAllItems).click(function () { if (this.checked) { $(checkboxItem).each(function () { this.checked = true; }); } else { $(checkboxItem).each(function () { this.checked = false; }); } }); if ($('[data-bs-toggle="tooltip"]').length > 0) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) { return new bootstrap.Tooltip(tooltipTriggerEl) })
    }
    var right_side_views = '<div class="right-side-views d-none">' +
        '<ul class="sticky-sidebar siderbar-view">' +
        '<li class="sidebar-icons">' +
        '<a class="toggle tipinfo open-layout open-siderbar" href="javascript:void(0);" data-toggle="tooltip" data-placement="left" data-bs-original-title="Tooltip on left">' +
        '<div class="tooltip-five ">' +
        '<img src="assets/img/icons/siderbar-icon2.svg" class="feather-five" alt="">' +
        '<span class="tooltiptext">Check Layout</span>' +
        '</div>' +
        '</a>' +
        '</li>' +
        '</ul>' +
        '</div>' +
        '<div class="sidebar-layout">' +
        '<div class="sidebar-content">' +
        '<div class="sidebar-top">' +
        '<div class="container-fluid">' +
        '<div class="row align-items-center">' +
        '<div class="col-xl-6 col-sm-6 col-12">' +
        '<div class="sidebar-logo">' +
        '<a href="index.html" class="logo">' +
        '<img src="assets/img/logo.png" alt="Logo" class="img-flex">' +
        '</a>' +
        '</div>' +
        '</div>' +
        '<div class="col-xl-6 col-sm-6 col-12">' +
        '<a class="btn-closed" href="javascript:void(0);"><img class="img-fliud" src="assets/img/icons/sidebar-delete-icon.svg" alt="demo"></a>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '<div class="container-fluid">' +
        '<div class="row align-items-center">' +
        '<h5 class="sidebar-title">Choose layout</h5>' +
        '<div class="col-xl-12 col-sm-6 col-12">' +
        '<div class="sidebar-image align-center">' +
        '<img class="img-fliud" src="assets/img/demo-one.png" alt="demo">' +
        '</div>' +
        '<div class="row">' +
        '<div class="col-lg-6 layout">' +
        '<h5 class="layout-title">Dark Mode</h5>' +
        '</div>' +
        '<div class="col-lg-6 layout dark-mode">' +
        '<label class="toggle-switch" for="notification_switch3">' +
        '<span>' +
        '<input type="checkbox" class="toggle-switch-input" id="notification_switch3">' +
        '<span class="toggle-switch-label ms-auto">' +
        '	<span class="toggle-switch-indicator"></span>' +
        '</span>' +
        '</span>' +
        ' </label>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>' +
        $("body").append(right_side_views); $('.open-layout').on("click", function (s) { s.preventDefault(); $('.sidebar-layout').addClass('show-layout'); $('.sidebar-settings').removeClass('show-settings'); }); $('.btn-closed').on("click", function (s) { s.preventDefault(); $('.sidebar-layout').removeClass('show-layout'); }); $('.open-settings').on("click", function (s) { s.preventDefault(); $('.sidebar-settings').addClass('show-settings'); $('.sidebar-layout').removeClass('show-layout'); }); $('.btn-closed').on("click", function (s) { s.preventDefault(); $('.sidebar-settings').removeClass('show-settings'); }); $('.open-siderbar').on("click", function (s) { s.preventDefault(); $('.siderbar-view').addClass('show-sidebar'); }); $('.btn-closed').on("click", function (s) { s.preventDefault(); $('.siderbar-view').removeClass('show-sidebar'); }); if ($('.toggle-switch').length > 0) {
            const toggleSwitch = document.querySelector('.toggle-switch input[type="checkbox"]'); const currentTheme = localStorage.getItem('theme'); var app = document.getElementsByTagName("BODY")[0]; if (currentTheme) { app.setAttribute('data-theme', currentTheme); if (currentTheme === 'dark') { toggleSwitch.checked = true; } }
            function switchTheme(e) {
                if (e.target.checked) { app.setAttribute('data-theme', 'dark'); localStorage.setItem('theme', 'dark'); }
                else { app.setAttribute('data-theme', 'light'); localStorage.setItem('theme', 'light'); }
            }
            toggleSwitch.addEventListener('change', switchTheme, false);
        }
    if (window.location.hash == "#LightMode") { localStorage.setItem('theme', 'dark'); }
    else { if (window.location.hash == "#DarkMode") { localStorage.setItem('theme', 'light'); } }
    $('ul.tabs li').click(function () { var $this = $(this); var $theTab = $(this).attr('id'); console.log($theTab); if ($this.hasClass('active')) { } else { $this.closest('.tabs_wrapper').find('ul.tabs li, .tabs_container .tab_content').removeClass('active'); $('.tabs_container .tab_content[data-tab="' + $theTab + '"], ul.tabs li[id="' + $theTab + '"]').addClass('active'); } });
});

function money(number, type = ',') {
    var amount = accounting.formatNumber(number);

    return trimOver(amount, type);
}


function trimOver(text = null, type = null) {
    if (text !== null) {
        if (type === null) {
            return text.replace(/ /g, '');
        }
        return text.replace(/,/g, ' ');
    }
    return 0;
}

$('.amount').on('input', function () {
    $(this).val(money($(this).val()));
});



(function () {
    "use strict";

    window.addEventListener("load", function () {
        var forms = document.getElementsByClassName("needs-validation");

        var validator = Array.prototype.filter.call(forms, function (form) {
            form.addEventListener("submit", function (event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    event.preventDefault();
                    event.stopPropagation();
                    submitForm();
                }
            }, false);
        });
    }, false);
})();

$(document).ready(function () {
   
    // Used to set alerts automatic dismissal
    $(() => {
        setTimeout(function () {
            $(".alert").alert('close');
        }, 5000);
    });

    $('form').attr('autocomplete', 'off');
    // $('form').sisyphus();

    $("#phone1, #phone2, #phonecode, #isocode, #code, #inst_com, #col_com, #plat_com, #part_com, #plancode, #per_rate, #cnpsnumb, #tax_rate, #login_attempt, #block_duration, #inactive_duration").prop("type", "number");
    $(".bene_reg, .limit").prop('type', 'number');
    $("input[type='number']").prop("min", "0");
    $("#per_rate, #tax_rate").prop("step", "0.01");

    $("input[type='number']").prop("oninput", "validity.valid ? this.save = value : value = this.save;");
    $("#per_rate").prop("oninput", "this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\\..*)\\./g, '$1');");

    $(".limit, .bene_reg, #per_rate, #tax_rate, #inst_com, #col_com, #plat_com, #part_com").prop("max", "100");

    $("input[type='date']").prop("data-date", "");
    $("input[type='date']").prop("data-date-format", "dd/mm/yyyy");
});

$(document).on("input", "input[type='text'], #name", function () {
    $(this).val($(this).val().toUpperCase());
});

$(document).on("input", "#dev_model", function () {
    $(this).val($(this).val().toLowerCase());
});

$('#home, .home').on('click', function () {
    $('#homePage').trigger('submit');
});

$('td button').on('click', function () {
    location.href = "#page-top";
});

function mySwal(title, text, no, yes, formUrl, icon = 'info') {
    swal({
        icon: icon,
        title: title,
        text: text,
        closeOnClickOutside: false,
        allowOutsideClick: false,
        closeOnEsc: false,
        buttons: {
            cancel: {
                text: " " + no,
                value: false,
                visible: true,
                closeModal: true,
                className: "btn bg-red fa fa-close"
            },
            confirm: {
                text: " " + yes,
                value: true,
                visible: true,
                closeModal: true,
                className: "btn bg-green fa fa-check"
            },
        },
    }).then(function (isConfirm) {
        if (isConfirm) {
            $(formUrl).submit();
        }
    });
}

function myOSwal(title, text, icon = 'info') {
    swal({
        icon: icon,
        title: title,
        text: text,
        closeOnClickOutside: false,
        allowOutsideClick: false,
        closeOnEsc: false,
        buttons: {
            confirm: {
                text: "OK",
                value: true,
                visible: true,
                closeModal: true,
                className: "btn bg-blue"
            },
        },
    });
}

function setDisabled(choice) {        
    $('.fillform :input').prop('disabled', choice);
    $('.fillform :input[type="checkbox"]').prop('disabled', choice);
    $('.fillform :input[type="radio"]').prop('disabled', choice);
    $('.fillform :input[type="button"]').prop('disabled', choice);
    $('.select2').prop('disabled', choice).select2();
}

function setReadOnly(choice) {        
    $('.fillform :input').prop('readonly', choice);
    $('.fillform :input[type="checkbox"]').prop('readonly', choice);
    $('.fillform :input[type="radio"]').prop('readonly', choice);
    $('.fillform :input[type="button"]').prop('readonly', choice);
    $('.select2').prop('readonly', choice).select2();
}


/**
 *
 * @param number
 * @param lang
 * @returns {string}
 */
function toWord(number, lang) {
    if (lang === 'fr')
        return writtenNumber(number, {lang: 'fr'}).toUpperCase();
    else
        return writtenNumber(number).toUpperCase();
}

/**
 *
 * @param text
 * @param size
 * @param type
 * @returns {string|*}
 */
function pad(text, size = 2, type = 'left') {
    var length = text.toString().length;
    var output = '';

    if (type === 'left') {
        for (var i = 0; i < (size - length); i++) {
            output += '0';
        }
        return output + '' + text;
    } else {
        output = text;
        for (var i = 0; i < (size - length); i++) {
            output += '0';
        }
        return output;
    }
}

/**
 *
 * @param userDate
 * @returns {string}
 */
function userDate(userDate) {
    var date = new Date(userDate);
    return Date.parse(date).toString('dd/MM/yyyy');
}

/**
 *
 * @param sysDate
 * @returns {string}
 */
function sysDate(sysDate) {
    var date = new Date(sysDate);
    return Date.parse(date).toString('yyyy-MM-dd');
}

/**
 *
 * @param days
 * @returns {string}
 */
function formDate(days) {
    var date = new Date();
    date = date.addDays(parseInt(days));
    return Date.parse(date).toString('yyyy-MM-dd');
}

function installment_date(grace, accdate) {
        // Split the date string into its components.
        const [year, month, day] = accdate.split("-");
      
        // Create a new JavaScript Date object from the components.
        let date = new Date(year, month - 1, day);
    
    if (grace === 'D') {
        date = date.addDays(1);
    } else if (grace === 'W') {
        date = date.addDays(7);
    } else if (grace === 'B') {
        date = date.addDays(15);
    } else if (grace === 'M') {
        date = date.addMonths(1);
    } else if (grace === 'T') {
        date = date.addMonths(3);
    } else if (grace === 'S') {
        date = date.addMonths(6);
    } else {
        date = date.addYears(1);
    }

    return Date.parse(date).toString('yyyy-MM-dd');
}

/**
 * Used to get Data
 * @param url
 * @returns {Promise<any>}
 */
async function getData(url) {
    const response = await fetch('/' + url);
    return response.json();
}

$.fn.verifNumber = function () {
    return this.bind("input paste keyup", function () {
        setTimeout($.proxy(function () {
            this.val(this.val().replace(/[^0-9]/g, ''));
        }, $(this)), 0);
    });
};

$.fn.number = function () {
    return this.bind("input paste keyup", function () {
        if (isNaN(this.val())) {
            return false;
        }
    });
};

$.fn.verifTax = function () {
    return this.bind("input paste", function () {
        setTimeout($.proxy(function () {
            this.val(parseFloat(this.val().replace(/[^0-9]/g, '')));
        }, $(this)), 0);
    });
};

/**
 * Sends a request to the specified url from a form. This will change the window location.
 * @param {string} path the path to send the post request to
 * @param {object} params the parameters to add to the url
 * @param {string} [method=post] the method to use on the form
 */
function post(path, params, method = 'post') {
    // The rest of this code assumes you are not using a library.
    // It can be made less wordy if you use one.
    const form = document.createElement('form');
    form.method = method;
    form.action = path;

    for (const key in params) {
        if (params.hasOwnProperty(key)) {
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = key;
            hiddenField.value = params[key];

            form.appendChild(hiddenField);
        }
    }

    document.body.appendChild(form);
    form.submit();
}
