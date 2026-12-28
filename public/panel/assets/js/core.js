/*
--------------------------------------------------------------
Template Name: Orbiter - Responsive Admin Dashboard Template
File: Core JS File (Fixed Version)
--------------------------------------------------------------
*/
"use strict";

$(document).ready(function () {

    /* -- Menu js -- */
    if ($.sidebarMenu) {
        $.sidebarMenu($('.vertical-menu'));
    }

    (function () {
        var url = window.location;
        var element = $(".vertical-menu a").filter(function () {
            return this.href == url;
        }).addClass("active").parent().addClass("active");

        while (true) {
            if (!element.is("li")) break;
            element = element.parent().addClass("in").parent().addClass("active");
        }
    })();


    /* -- Infobar Setting Sidebar -- */
    $("#infobar-settings-open").on("click", function (e) {
        e.preventDefault();
        $(".infobar-settings-sidebar-overlay").css({
            background: "rgba(0,0,0,0.4)",
            position: "fixed"
        });
        $("#infobar-settings-sidebar").addClass("sidebarshow");
    });

    $("#infobar-settings-close").on("click", function (e) {
        e.preventDefault();
        $(".infobar-settings-sidebar-overlay").css({
            background: "transparent",
            position: "initial"
        });
        $("#infobar-settings-sidebar").removeClass("sidebarshow");
    });


    /* -- Menu Hamburger -- */
    $(".menu-hamburger").on("click", function (e) {
        e.preventDefault();
        $("body").toggleClass("toggle-menu");
        $(".menu-hamburger img").toggle();
    });


    /* -- Menu Topbar Hamburger -- */
    $(".topbar-toggle-hamburger").on("click", function (e) {
        e.preventDefault();
        $("body").toggleClass("topbar-toggle-menu");
        $(".topbar-toggle-hamburger img").toggle();
    });


    /* -- Media Size -- */
    function mediaSize() {
        if (window.matchMedia('(max-width: 767px)').matches) {
            $("body").removeClass("toggle-menu");
            $(".menu-hamburger img.menu-hamburger-close").hide();
            $(".menu-hamburger img.menu-hamburger-collapse").show();
        }
    }

    mediaSize();
    window.addEventListener('resize', mediaSize, false);


    /* -- Switchery (SAFE INIT) -- */
    function initSwitchery(selector) {
        var element = document.querySelector(selector);
        if (element) {
            new Switchery(element, {
                color: '#0080ff',
                size: 'small'
            });
        }
    }

    initSwitchery('.js-switch-setting-first');
    initSwitchery('.js-switch-setting-second');
    initSwitchery('.js-switch-setting-third');
    initSwitchery('.js-switch-setting-fourth');
    initSwitchery('.js-switch-setting-fifth');
    initSwitchery('.js-switch-setting-sixth');
    initSwitchery('.js-switch-setting-seventh');
    initSwitchery('.js-switch-setting-eightth');


    /* -- Bootstrap Popover -- */
    if ($('[data-toggle="popover"]').length) {
        $('[data-toggle="popover"]').popover();
    }

    /* -- Bootstrap Tooltip -- */
    if ($('[data-toggle="tooltip"]').length) {
        $('[data-toggle="tooltip"]').tooltip();
    }

});
