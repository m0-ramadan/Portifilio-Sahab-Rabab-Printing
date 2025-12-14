<!DOCTYPE html>
<html dir="rtl" lang="ar">

@yield('head')

<body itemtype='https://schema.org/WebPage' itemscope='itemscope'
    class="rtl home wp-singular page-template-default page page-id-59 wp-custom-logo wp-theme-astra ehf-template-astra ehf-stylesheet-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.11.10 ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-31 elementor-page elementor-page-59">

    {{-- <!-- GTM Container placement set to automatic -->
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KX8RRWCQ" height="0" width="0"
            style="display:none;visibility:hidden" aria-hidden="true"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) --> --}}
    <a class="skip-link screen-reader-text" href="index.html#content" title="تخطي إلى المحتوى">
        تخطي إلى المحتوى</a>

    <div class="hfeed site" id="page">
        @include('layout.header')
        @yield('body')
        @include('layout.footer')

    </div><!-- #page -->
    <script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/*"},{"not":{"href_matches":["\/wp-*.php","\/wp-admin\/*","\/wp-content\/uploads\/*","\/wp-content\/*","\/wp-content\/plugins\/*","\/wp-content\/themes\/astra\/*","\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>

    <div id="ast-scroll-top" tabindex="0" class="ast-scroll-top-icon ast-scroll-to-top-right" data-on-devices="both">
        <span class="ast-icon icon-arrow"><svg class="ast-arrow-svg" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" width="26px"
                height="16.043px" viewBox="57 35.171 26 16.043" enable-background="new 57 35.171 26 16.043"
                xml:space="preserve">
                <path d="M57.5,38.193l12.5,12.5l12.5-12.5l-2.5-2.5l-10,10l-10-10L57.5,38.193z" />
            </svg></span> <span class="screen-reader-text">Scroll to Top</span>
    </div>

    <div class="joinchat joinchat--right joinchat--btn"
        data-settings='{"telephone":"966578804681","mobile_only":false,"button_delay":2,"whatsapp_web":false,"qr":false,"message_views":2,"message_delay":10,"message_badge":false,"message_send":"","message_hash":""}'
        hidden aria-hidden="false">
        <div class="joinchat__button" role="button" tabindex="0">
        </div>
    </div>
    <script>
        const lazyloadRunObserver = () => {
            const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
            const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        let lazyloadBackground = entry.target;
                        if (lazyloadBackground) {
                            lazyloadBackground.classList.add('e-lazyloaded');
                        }
                        lazyloadBackgroundObserver.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '200px 0px 200px 0px'
            });
            lazyloadBackgrounds.forEach((lazyloadBackground) => {
                lazyloadBackgroundObserver.observe(lazyloadBackground);
            });
        };
        const events = [
            'DOMContentLoaded',
            'elementor/lazyload/observe',
        ];
        events.forEach((event) => {
            document.addEventListener(event, lazyloadRunObserver);
        });
    </script>
    <script type="text/javascript">
        (function(n, t, c, d) {
            if (t.getElementById(d)) {
                return
            }
            var o = t.createElement('script');
            o.id = d;
            (o.async = !0), (o.src = 'https://cdn.buttonizer.io/embed.js'), (o.onload = function() {
                window.Buttonizer ? window.Buttonizer.init(c) : window.addEventListener('buttonizer_script_loaded',
                    () => window.Buttonizer.init(c))
            }), t.head.appendChild(o)
        })(window, document, '81037a7c-abf7-4bb7-b513-47e522fb5f45', 'buttonizer_script')
    </script>
    <link rel='stylesheet' id='widget-icon-list-css'
        href='wp-content/plugins/elementor/assets/css/widget-icon-list-rtl.min.css%3Fver=3.31.2.css' media='all' />
    <link rel='stylesheet' id='fluentform-elementor-widget-css'
        href='wp-content/plugins/fluentform/assets/css/fluent-forms-elementor-widget.css%3Fver=6.0.4.css'
        media='all' />
    <link rel='stylesheet' id='joinchat-css'
        href='wp-content/plugins/creame-whatsapp-me/public/css/joinchat-btn.min.css%3Fver=6.0.6.css' media='all' />
    <link rel='stylesheet' id='fluent-form-styles-css'
        href='wp-content/plugins/fluentform/assets/css/fluent-forms-public-rtl.css%3Fver=6.0.4.css' media='all' />
    <link rel='stylesheet' id='fluentform-public-default-css'
        href='wp-content/plugins/fluentform/assets/css/fluentform-public-default-rtl.css%3Fver=6.0.4.css'
        media='all' />
    <link rel='stylesheet' id='elementor-icons-ekiticons-css'
        href='wp-content/plugins/elementskit-lite/modules/elementskit-icon-pack/assets/css/ekiticons.css%3Fver=3.6.1.css'
        media='all' />
    <script id="astra-theme-js-js-extra">
        var astra = {
            "break_point": "921",
            "isRtl": "1",
            "is_scroll_to_id": "1",
            "is_scroll_to_top": "1",
            "is_header_footer_builder_active": "1",
            "responsive_cart_click": "flyout",
            "is_dark_palette": ""
        };
    </script>
    <script src="wp-content/themes/astra/assets/js/minified/frontend.min.js%3Fver=4.11.10" id="astra-theme-js-js"></script>
    <script src="wp-content/plugins/elementor/assets/js/webpack.runtime.min.js%3Fver=3.31.2"
        id="elementor-webpack-runtime-js"></script>
    <script src="wp-content/plugins/elementor/assets/js/frontend-modules.min.js%3Fver=3.31.2"
        id="elementor-frontend-modules-js"></script>
    <script src="wp-includes/js/jquery/ui/core.min.js%3Fver=1.13.3" id="jquery-ui-core-js"></script>
    <script id="elementor-frontend-js-before">
        var elementorFrontendConfig = {
            "environmentMode": {
                "edit": false,
                "wpPreview": false,
                "isScriptDebug": false
            },
            "i18n": {
                "shareOnFacebook": "\u0634\u0627\u0631\u0643 \u0639\u0644\u0649 \u0641\u064a\u0633\u0628\u0648\u0643",
                "shareOnTwitter": "\u0634\u0627\u0631\u0643 \u0639\u0644\u0649 \u062a\u0648\u064a\u062a\u0631",
                "pinIt": "\u062b\u0628\u062a\u0647\u0627 ",
                "download": "\u062a\u062d\u0645\u064a\u0644",
                "downloadImage": "\u062a\u0646\u0632\u064a\u0644 \u0627\u0644\u0635\u0648\u0631\u0629",
                "fullscreen": "\u0639\u0631\u0636 \u0634\u0627\u0634\u0629 \u0643\u0627\u0645\u0644\u0629",
                "zoom": "\u062a\u0643\u0628\u064a\u0631",
                "share": "\u0645\u0634\u0627\u0631\u0643\u0629",
                "playVideo": "\u062a\u0634\u063a\u064a\u0644 \u0627\u0644\u0641\u064a\u062f\u064a\u0648",
                "previous": "\u0627\u0644\u0633\u0627\u0628\u0642",
                "next": "\u0627\u0644\u062a\u0627\u0644\u064a",
                "close": "\u0625\u063a\u0644\u0627\u0642",
                "a11yCarouselPrevSlideMessage": "Previous slide",
                "a11yCarouselNextSlideMessage": "Next slide",
                "a11yCarouselFirstSlideMessage": "This is the first slide",
                "a11yCarouselLastSlideMessage": "This is the last slide",
                "a11yCarouselPaginationBulletMessage": "Go to slide"
            },
            "is_rtl": true,
            "breakpoints": {
                "xs": 0,
                "sm": 480,
                "md": 768,
                "lg": 1025,
                "xl": 1440,
                "xxl": 1600
            },
            "responsive": {
                "breakpoints": {
                    "mobile": {
                        "label": "Mobile Portrait",
                        "value": 767,
                        "default_value": 767,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "mobile_extra": {
                        "label": "Mobile Landscape",
                        "value": 880,
                        "default_value": 880,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "tablet": {
                        "label": "Tablet Portrait",
                        "value": 1024,
                        "default_value": 1024,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "tablet_extra": {
                        "label": "Tablet Landscape",
                        "value": 1200,
                        "default_value": 1200,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "laptop": {
                        "label": "\u062d\u0627\u0633\u0648\u0628 \u0645\u062d\u0645\u0648\u0644",
                        "value": 1366,
                        "default_value": 1366,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "widescreen": {
                        "label": "\u0627\u0644\u0634\u0627\u0634\u0629 \u0627\u0644\u0639\u0631\u064a\u0636\u0629",
                        "value": 2400,
                        "default_value": 2400,
                        "direction": "min",
                        "is_enabled": false
                    }
                },
                "hasCustomBreakpoints": false
            },
            "version": "3.31.2",
            "is_static": false,
            "experimentalFeatures": {
                "e_font_icon_svg": true,
                "additional_custom_breakpoints": true,
                "container": true,
                "nested-elements": true,
                "e_element_cache": true,
                "home_screen": true,
                "global_classes_should_enforce_capabilities": true,
                "e_variables": true,
                "cloud-library": true,
                "e_opt_in_v4_page": true
            },
            "urls": {
                "assets": "https:\/\/wahajaltamauyz.com\/wp-content\/plugins\/elementor\/assets\/",
                "ajaxurl": "https:\/\/wahajaltamauyz.com\/wp-admin\/admin-ajax.php",
                "uploadUrl": "http:\/\/wahajaltamauyz.com\/wp-content\/uploads"
            },
            "nonces": {
                "floatingButtonsClickTracking": "ca4d23d943"
            },
            "swiperClass": "swiper",
            "settings": {
                "page": [],
                "editorPreferences": []
            },
            "kit": {
                "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
                "global_image_lightbox": "yes",
                "lightbox_enable_counter": "yes",
                "lightbox_enable_fullscreen": "yes",
                "lightbox_enable_zoom": "yes",
                "lightbox_enable_share": "yes",
                "lightbox_title_src": "title",
                "lightbox_description_src": "description"
            },
            "post": {
                "id": 59,
                "title": "%D8%A7%D9%84%D8%B1%D8%A6%D9%8A%D8%B3%D9%8A%D8%A9%20-%20%D9%85%D8%B7%D8%A8%D8%B9%D8%A9%20%D9%88%D9%87%D8%AC%20%D8%A7%D9%84%D8%AA%D9%85%D9%8A%D8%B2",
                "excerpt": "",
                "featuredImage": false
            }
        };
    </script>
    <script src="wp-content/plugins/elementor/assets/js/frontend.min.js%3Fver=3.31.2" id="elementor-frontend-js"></script>
    <script src="wp-content/plugins/elementskit-lite/libs/framework/assets/js/frontend-script.js%3Fver=3.6.1"
        id="elementskit-framework-js-frontend-js"></script>
    <script id="elementskit-framework-js-frontend-js-after">
        var elementskit = {
            resturl: 'https://wahajaltamauyz.com/wp-json/elementskit/v1/',
        }
    </script>
    <script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/widget-scripts.js%3Fver=3.6.1"
        id="ekit-widget-scripts-js"></script>
    <script src="wp-content/plugins/creame-whatsapp-me/public/js/joinchat.min.js%3Fver=6.0.6" id="joinchat-js" defer
        data-wp-strategy="defer"></script>
    <script src="https://app.clixtell.com/scripts/dynamicphones.js?ver=6.8.2" id="clixtell-dynamic-phones-js"></script>
    <script src="https://scripts.clixtell.com/track.js?ver=6.8.2" id="clixtell-tracking-js"></script>
    <script src="wp-content/plugins/header-footer-elementor/inc/js/frontend.js%3Fver=2.4.9" id="hfe-frontend-js-js">
    </script>
    <script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/animate-circle.min.js%3Fver=3.6.1"
        id="animate-circle-js"></script>
    <script id="elementskit-elementor-js-extra">
        var ekit_config = {
            "ajaxurl": "https:\/\/wahajaltamauyz.com\/wp-admin\/admin-ajax.php",
            "nonce": "15bd787e89"
        };
    </script>
    <script src="wp-content/plugins/elementskit-lite/widgets/init/assets/js/elementor.js%3Fver=3.6.1"
        id="elementskit-elementor-js"></script>
    <script>
        /(trident|msie)/i.test(navigator.userAgent) && document.getElementById && window.addEventListener && window
            .addEventListener("hashchange", function() {
                var t, e = location.hash.substring(1);
                /^[A-z0-9_-]+$/.test(e) && (t = document.getElementById(e)) && (/^(?:a|select|input|button|textarea)$/i
                    .test(t.tagName) || (t.tabIndex = -1), t.focus())
            }, !1);
    </script>
</body>

</html>
