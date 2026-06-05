<!DOCTYPE html>
<html lang="en-US">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8">

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('meta')
  <link rel="stylesheet" href="style.css">
    <meta name="robots" content="max-image-preview:large">
    <link rel="icon" type="image/png" sizes="144x144" href="{{ asset('assets/favicon.webp') }}">
    <link href="{{ asset('assets/favicon.webp') }}" rel="apple-touch-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>img:is([sizes="auto" i], [sizes^="auto," i]) { contain-intrinsic-size: 3000px 1500px }</style>

    <link rel="stylesheet" id="wp-block-library-css"
        href="{{ asset('assets/wp-includes/css/dist/block-library/style.min0899.css') }}" media="all">

    <style id="classic-theme-styles-inline-css">
        .wp-block-button__link {
            color: #fff;
            background-color: #32373c;
            border-radius: 9999px;
            box-shadow: none;
            text-decoration: none;
            padding: calc(.667em + 2px) calc(1.333em + 2px);
            font-size: 1.125em
        }

        .wp-block-file__button {
            background: #32373c;
            color: #fff;
            text-decoration: none
        }
    </style>

    <style id="global-styles-inline-css">
        :root {
            --wp--preset--aspect-ratio--square: 1;
            --wp--preset--aspect-ratio--4-3: 4/3;
            --wp--preset--aspect-ratio--3-4: 3/4;
            --wp--preset--aspect-ratio--3-2: 3/2;
            --wp--preset--aspect-ratio--2-3: 2/3;
            --wp--preset--aspect-ratio--16-9: 16/9;
            --wp--preset--aspect-ratio--9-16: 9/16;
            --wp--preset--color--black: #000000;
            --wp--preset--color--cyan-bluish-gray: #abb8c3;
            --wp--preset--color--white: #ffffff;
            --wp--preset--color--pale-pink: #f78da7;
            --wp--preset--color--vivid-red: #cf2e2e;
            --wp--preset--color--luminous-vivid-orange: #ff6900;
            --wp--preset--color--luminous-vivid-amber: #fcb900;
            --wp--preset--color--light-green-cyan: #7bdcb5;
            --wp--preset--color--vivid-green-cyan: #00d084;
            --wp--preset--color--pale-cyan-blue: #8ed1fc;
            --wp--preset--color--vivid-cyan-blue: #0693e3;
            --wp--preset--color--vivid-purple: #9b51e0;
            --wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
            --wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
            --wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
            --wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
            --wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
            --wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
            --wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
            --wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
            --wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
            --wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
            --wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
            --wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
            --wp--preset--font-size--small: 13px;
            --wp--preset--font-size--medium: 20px;
            --wp--preset--font-size--large: 36px;
            --wp--preset--font-size--x-large: 42px;
            --wp--preset--spacing--20: 0.44rem;
            --wp--preset--spacing--30: 0.67rem;
            --wp--preset--spacing--40: 1rem;
            --wp--preset--spacing--50: 1.5rem;
            --wp--preset--spacing--60: 2.25rem;
            --wp--preset--spacing--70: 3.38rem;
            --wp--preset--spacing--80: 5.06rem;
            --wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
            --wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
            --wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
        }

        :where(.is-layout-flex) {
            gap: 0.5em;
        }

        :where(.is-layout-grid) {
            gap: 0.5em;
        }

        body .is-layout-flex {
            display: flex;
        }

        .is-layout-flex {
            flex-wrap: wrap;
            align-items: center;
        }

        .is-layout-flex> :is(*, div) {
            margin: 0;
        }

        body .is-layout-grid {
            display: grid;
        }

        .is-layout-grid> :is(*, div) {
            margin: 0;
        }

        :where(.wp-block-columns.is-layout-flex) {
            gap: 2em;
        }

        :where(.wp-block-columns.is-layout-grid) {
            gap: 2em;
        }

        :where(.wp-block-post-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-grid) {
            gap: 1.25em;
        }

        .has-black-color {
            color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-color {
            color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-color {
            color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-color {
            color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-color {
            color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-color {
            color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-color {
            color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-color {
            color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-color {
            color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-color {
            color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-color {
            color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-color {
            color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-background-color {
            background-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-background-color {
            background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-background-color {
            background-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-background-color {
            background-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-background-color {
            background-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-background-color {
            background-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-background-color {
            background-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-background-color {
            background-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-background-color {
            background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-background-color {
            background-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-border-color {
            border-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-border-color {
            border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-border-color {
            border-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-border-color {
            border-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-border-color {
            border-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-border-color {
            border-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-border-color {
            border-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-border-color {
            border-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-border-color {
            border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-border-color {
            border-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-vivid-cyan-blue-to-vivid-purple-gradient-background {
            background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
        }

        .has-light-green-cyan-to-vivid-green-cyan-gradient-background {
            background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
        }

        .has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-orange-to-vivid-red-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
        }

        .has-very-light-gray-to-cyan-bluish-gray-gradient-background {
            background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
        }

        .has-cool-to-warm-spectrum-gradient-background {
            background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
        }

        .has-blush-light-purple-gradient-background {
            background: var(--wp--preset--gradient--blush-light-purple) !important;
        }

        .has-blush-bordeaux-gradient-background {
            background: var(--wp--preset--gradient--blush-bordeaux) !important;
        }

        .has-luminous-dusk-gradient-background {
            background: var(--wp--preset--gradient--luminous-dusk) !important;
        }

        .has-pale-ocean-gradient-background {
            background: var(--wp--preset--gradient--pale-ocean) !important;
        }

        .has-electric-grass-gradient-background {
            background: var(--wp--preset--gradient--electric-grass) !important;
        }

        .has-midnight-gradient-background {
            background: var(--wp--preset--gradient--midnight) !important;
        }

        .has-small-font-size {
            font-size: var(--wp--preset--font-size--small) !important;
        }

        .has-medium-font-size {
            font-size: var(--wp--preset--font-size--medium) !important;
        }

        .has-large-font-size {
            font-size: var(--wp--preset--font-size--large) !important;
        }

        .has-x-large-font-size {
            font-size: var(--wp--preset--font-size--x-large) !important;
        }

        :where(.wp-block-post-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-grid) {
            gap: 1.25em;
        }

        :where(.wp-block-columns.is-layout-flex) {
            gap: 2em;
        }

        :where(.wp-block-columns.is-layout-grid) {
            gap: 2em;
        }

        :root :where(.wp-block-pullquote) {
            font-size: 1.5em;
            line-height: 1.6;
        }
    </style>

    <link rel="stylesheet" id="extra-feature-css-css"
        href="{{ asset('assets/wp-content/plugins/common_utility/css/extra.features4963.css') }}" media="all">
    <link rel="stylesheet" id="contact-form-7-css"
        href="{{ asset('assets/wp-content/plugins/contact-form-7/includes/css/styles9dff.css') }}" media="all">
    <link rel="stylesheet" id="parichay-login-css-css"
        href="{{asset('assets/wp-content/plugins/parichay-sso/css/login4963.css')}}" media="all">
    <link rel="stylesheet" id="base-css-css" href="{{ asset('assets/wp-content/themes/sdo-theme/css/base0899.css') }}"
        media="all">

    <link rel="stylesheet" id="sliderhelper-css-css"
        href="{{ asset('assets/wp-content/themes/sdo-theme/css/addons/sliderhelper0899.css') }}" media="all">
    <link rel="stylesheet" id="main-css-css" href="{{ asset('assets/wp-content/themes/sdo-theme/style0899.css') }}"
        media="all">
    <link rel="stylesheet" id="js_composer_front-css"
        href="{{ asset('assets/wp-content/plugins/js_composer/assets/css/js_composer.min9b2d.css') }}" media="all">
    <link rel="stylesheet" id="font-awesome-css"
        href="{{ asset('assets/wp-content/plugins/awaas-accessibility/css/font-awesome0899.css') }}" media="all">
    
    <noscript>
        <style>
            #topBar #accessibility ul li .goiSearch,
            #topBar1 #accessibility ul li .goiSearch {
                visibility: visible;
            }

            #topBar #accessibility ul li .socialIcons ul,
            #topBar1 #accessibility ul li .socialIcons ul {
                background: #fff !important;
            }

            #topBar #accessibility ul li .goiSearch,
            #topBar1 #accessibility ul li .goiSearch {
                right: 0;
                left: inherit;
            }

            .nav li a:focus>ul {
                left: 0;
                opacity: 0.99;
            }

            a:focus,
            button:focus,
            .carasoleflex-wrap .flexslider .slides>li a:focus,
            .flexslider .slides>li a:focus {
                outline: 3px solid #ff8c00 !important;
            }

            .flexslider .slides>li {
                display: block !important;
            }

            .flexslider .slides img {
                width: auto !important;
            }

            .nav li.active>a,
            .nav li>a:hover,
            .nav li>a:focus,
            .nav ul li a:hover,
            .nav li:hover>a {
                border-top: none;
                color: #ffffff;
            }

            .nav li.active>a {
                border: 0;
            }

            .nav ul {
                opacity: 1;
                left: 0;
                position: static !important;
                width: auto;
                border: 0;
            }

            .nav li {
                position: static !important;
                display: block;
                float: none;
                border: 0 !important;
            }

            .nav li>a {
                float: none;
                display: block;
                background-color: #ff9f08 !important;
                color: #ffffff;
                margin: 0;
                padding: 0px 15px;
                border-radius: 0;
                border-bottom: 1px solid #ffffff !important;
                position: static !important;
                border-top: 0;
                font-size: 14px !important;
            }

            .nav ul.sub-menu li>a {
                background-color: #464141 !important;
                font-size: 12px !important;
                padding: 0 25px;
            }

            .style-1 .menuWrapper,
            .style-2 .menuWrapper,
            .style-6 .menuWrapper,
            .style-5 .menuWrapper {
                background: #e1e1e1 !important;
            }

            .style-1 .nav li>a,
            .style-1 .nav li>a:hover {
                background-color: #875506 !important;
            }

            .style-1 .nav ul.sub-menu li>a,
            .style-1 .nav ul.sub-menu li>a:hover {
                background-color: #3e2908 !important;
            }

            .style-2 .nav li>a,
            .style-2 .nav li>a:hover {
                background-color: #11372a !important;
            }

            .style-2 .nav ul.sub-menu li>a,
            .style-2 .nav ul.sub-menu li>a:hover {
                background-color: #677314 !important;
            }

            .style-6 .nav li>a,
            .style-6 .nav li>a:hover {
                background-color: #f65a64 !important;
            }

            .style-6 .nav ul.sub-menu li>a:hover {
                background-color: #fff !important;
            }

            .style-6 .nav ul.sub-menu li>a {
                background-color: transparent !important;
            }

            .style-6 .menuWrapper .nav li ul li {
                border-bottom: 1px solid transparent !important;
            }

            .style-6 .menuWrapper .nav li a {
                border-radius: 0 !important;
                color: #fff !important;
            }

            .style-6 .menuWrapper .nav li a:hover {
                color: #000 !important;
            }

            .style-5 .nav li>a,
            .style-5 .nav li>a:hover {
                background-color: #fd9c29 !important;
                color: #ffffff !important;
            }

            .style-5 .nav ul.sub-menu li>a,
            .style-5 .nav ul.sub-menu li>a:hover {
                background-color: #464141 !important;
                color: #ffffff !important;
            }

            .style-6 .menuWrapper .nav li ul li a {
                margin: 0;
                padding: 7px 15px;
            }

            ul li .socialIcons {
                visibility: visible !important;
            }
        </style>
    </noscript>
    <style data-type="vc_shortcodes-custom-css">
        .vc_custom_1647923478853 {
            margin-top: 15px !important;
            margin-right: 0px !important;
            margin-left: 0px !important;
            padding-right: 15px !important;
            padding-left: 15px !important;
        }

        .vc_custom_1649834069555 {
            margin-top: 30px !important;
            margin-right: 0px !important;
            margin-left: 15px !important;
            padding-bottom: 25px !important;
            padding-left: 10px !important;
        }

        .vc_custom_1649833967764 {
            margin-top: 0px !important;
            margin-bottom: 25px !important;
            margin-left: 0px !important;
        }

        .vc_custom_1648122825712 {
            margin-right: 0px !important;
            margin-bottom: 10px !important;
            margin-left: 0px !important;
            padding-top: 35px !important;
        }

        .vc_custom_1572839845724 {
            padding-top: 0px !important;
            padding-bottom: 0px !important;
        }

        .vc_custom_1647923995214 {
            margin-left: -10px !important;
        }

        .vc_custom_1756715234650 {
            margin-bottom: 0px !important;
            padding-left: 0px !important;
        }

        .vc_custom_1703742747097 {
            border-top-width: 0px !important;
            border-right-width: 0px !important;
            border-bottom-width: 0px !important;
            border-left-width: 0px !important;
            padding-top: 0px !important;
            border-left-color: #d1d1d1 !important;
            border-left-style: solid !important;
            border-right-color: #d1d1d1 !important;
            border-right-style: solid !important;
            border-top-color: #d1d1d1 !important;
            border-top-style: solid !important;
            border-bottom-color: #d1d1d1 !important;
            border-bottom-style: solid !important;
        }

        .vc_custom_1703742766457 {
            border-top-width: 0px !important;
            border-right-width: 0px !important;
            border-bottom-width: 0px !important;
            border-left-width: 0px !important;
            padding-top: 15px !important;
            border-left-color: #d1d1d1 !important;
            border-left-style: solid !important;
            border-right-color: #d1d1d1 !important;
            border-right-style: solid !important;
            border-top-color: #d1d1d1 !important;
            border-top-style: solid !important;
            border-bottom-color: #d1d1d1 !important;
            border-bottom-style: solid !important;
        }

        .vc_custom_1703743411940 {
            border-top-width: 0px !important;
            border-right-width: 0px !important;
            border-bottom-width: 0px !important;
            border-left-width: 0px !important;
            padding-top: 15px !important;
            border-left-color: #d1d1d1 !important;
            border-left-style: solid !important;
            border-right-color: #d1d1d1 !important;
            border-right-style: solid !important;
            border-top-color: #d1d1d1 !important;
            border-top-style: solid !important;
            border-bottom-color: #d1d1d1 !important;
            border-bottom-style: solid !important;
        }

        .vc_custom_1575455456864 {
            padding-top: 0px !important;
        }
    </style>
    <noscript>
        <style>
            .wpb_animate_when_almost_visible {
                opacity: 1;
            }
        </style>
    </noscript>

    <style type="text/css">
        .fancybox-margin {
            margin-right: 15px;
        }
    </style>

    <style>
        :root {
            --edu-primary: #1a73e8;
            /* Education Blue */
            --edu-secondary: #2fb344;
            /* Education Green */
            --edu-accent: #0ea5e9;
            /* Sky Accent */
            --edu-soft-bg: #f0f7ff;
            /* Light blue background */
            --edu-text-dark: #111827;
        }

        .apply-gif {
            width: 20%;
            height: 30px;
        }

        .edu-heading {
            color: var(--edu-primary);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .menu ul li.active a {
            background-color: rgb(251, 172, 27);
        }

        .edu-title {
            font-weight: 900;
            color: var(--edu-primary);
            letter-spacing: -0.4px;
        }

        .edu-title span {
            background: linear-gradient(90deg,
                    var(--edu-primary),
                    var(--edu-secondary),
                    var(--edu-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .edu-subtitle {
            font-size: 15px;
            color: #6b7280;
            margin-top: 6px;
        }

        /* Underline using logo colors */
        .edu-underline {
            display: block;
            width: 120px;
            height: 4px;
            margin: 12px auto 0;
            border-radius: 50px;
            background: linear-gradient(90deg,
                    var(--edu-primary),
                    var(--edu-secondary));
        }


        @media (max-width: 576px) {
            .main-title {
                font-size: 22px;
                line-height: 1.3;
            }

            .sub-title {
                font-size: 14px;
            }
        }

        .applynow {
            float: right;
            margin-top: -50px;
            display: block;
            border-radius: 40px;
            padding: 10px 26px;
            background: #ff6600;
        }

        @media (max-width: 768px) {
            .applynow {
                margin-right: 5rem;
                margin-top: 0px;
            }
        }


        .footer-nav-area {
            width: 100%;
            padding: 1.1rem 0;
            display: none;
        }

        #mobile-top {
            padding-top: 10px;
        }

        @media (max-width: 1200px) {
            .footer-nav-area {
                position: fixed;
                z-index: 1000;
                width: 100%;
                left: 0;
                bottom: 0;
                -webkit-box-shadow: 0px 0px 0.5rem 0px rgba(15, 15, 15, 0.15);
                box-shadow: 0px 0px 0.5rem 0px rgba(15, 15, 15, 0.15);
                background-color: #ffffff;
                display: -webkit-box;
                display: -ms-flexbox;
                display: flex;
                -webkit-box-pack: center;
                -ms-flex-pack: center;
                justify-content: center;
            }

            #mobile-top {
                padding-bottom: 57px;
                padding-top: 10px;
            }
        }

        .footer-nav {
            -webkit-transition-duration: 500ms;
            transition-duration: 500ms;
            height: 3.5rem;
            width: 80%;
        }

        .footer-nav ul {
            width: 100%;
            margin-top: 5px;
        }

        .footer-nav ul li {
            -webkit-box-flex: 1;
            position: relative;
            z-index: 1;
        }

        ul li {
            list-style: none;
            text-decoration: none;
        }

        .footer-nav ul li a {
            position: relative;
            text-align: center;
            font-size: 1.2rem;
            color: #000000;
            font-weight: 600;
            font-family: sans-serif;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
        }

        .footer-nav ul li a span {
            font-size: 1.3rem;
            margin-bottom: 10px;
            display: block;
        }

        .footer-nav ul li a:hover {
            color: #0d00ff;
        }

        .edu-marquee {
            color: rgb(0, 0, 0);
            overflow: hidden;
            padding: .5rem 0;
            margin: .6rem 0;
            font-weight: 600;
        }

        .edu-marquee-track {
            display: flex;
            width: max-content;
            animation: scroll-left 20s linear infinite;
            gap: 3rem;
        }

        .edu-marquee-track span {
            white-space: nowrap;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(95%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        @media (max-width: 768px) {
            .edu-marquee {
                font-size: 1.4rem;
                padding: 1.5rem 0;
            }
        }

        .carousel-item {
            height: 70vh;
        }

        .carousel-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .carousel-item {
                height: 40vh;
            }
        }

        .sticky-wrapper {
            position: fixed;
            top: 50%;
            right: 0;
            z-index: 9999;
            box-shadow: 70 70 10px rgba(0, 0, 0, 0.2);
        }

        .menu-toggle {
            width: 45px;
            height: 50px;
            background: rgb(251, 172, 27);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            border-radius: 8px 0 0 8px;
        }

        .menu-toggle span {
            width: 20px;
            height: 2px;
            background: rgb(0, 0, 0);
            margin: 3px 0;
        }

        .sticky-menu {
            position: absolute;
            right: 50px;
            top: 0;
            height: 50px;
            width: 50px;
            border-radius: 8px 0 0 8px;
            background: #ffffff;
            border: 1px solid #000000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            transform: translateY(120%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.5s ease;
        }

        .sticky-wrapper:hover .sticky-menu {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .sticky-menu a {
            display: block;
            padding: 12px;
            color: #000000;
            text-decoration: none;
            font-weight: 500;
        }

        body {
            background: #f5f7fa;
        }

        .widget-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            min-height: 400px;
        }

        .applynow {
            font-weight: bold;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


</head>

<body
    class="wp-singular page-template-default page page-id-7036 wp-theme-sdo-theme lang-en style-1 home-8 wpb-js-composer js-comp-ver-6.1 vc_responsive"
    style="font-size: 14px;">

    <header id="mainHeader">
        <div style="background-color: #e5e2db;">
            <div class="container">
                <div class="row ">
                    <div class="col-xs-10 mx-auto">

                        <div class="edu-marquee">
                            <div class="edu-marquee-track">
                                @php

                                    $announancement = \App\Models\DocAnnounancement::where('status', 'active')
                                        ->where('title', '!=', '')
                                        ->where('title', '!=', null)
                                        ->get();
                                    $count = $announancement->count();
                                @endphp
                                @if (!empty($announancement) && $announancement->count())
                                    @foreach ($announancement as $item)
                                        @if ($item)
                                            <a href="{{ $item->url  ?? '#' }}" style="text-decoration:none;color:#000;">
                                                {{ $item->title }}
                                            </a>

                                            @if (!empty($item->gif))
                                                <img src="{{ asset('uploads/doc/gif/' . $item->gif) }}"
                                                    alt="{{ $item->title }}" class="apply-gif" loading="lazy"
                                                    style="width:60px; margin-left:-30px; margin-top:-5px;">
                                            @endif

                                            @if (!$loop->last)
                                                |
                                            @endif
                                        @endif
                                    @endforeach
                                @endif

                                

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="header-wrapper">
            <div class="container">

                @php
                    $headlogo = \App\Models\TopHead::where('status', 'active')
                        ->where('logo', '!=', '')
                        ->latest()
                        ->first();
                @endphp

                <div class="d-flex justify-content-between align-items-center py-3">
                    <a href="{{ url('/') }}" title="ejcet logo">
                        @if (!empty($headlogo->logo))
                            <img class="sw-logo" src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                                alt="EducationJi Logo" loading="lazy" style="width:120px;">
                        @else
                            <span>No Logo</span>
                        @endif
                    </a>

                    @php
                        $headButton = \App\Models\TopHead::where('status', 'active')
                            ->where('head_btn', '!=', '')
                            ->first();
                    @endphp

                    <div style="margin-top:-10px;">
                        <a href="{{ url('registration') }}" class="applynow btn btn-primary mt-0 text-black"
                            style="box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;">
                            {{ $headButton->head_btn ?? 'Apply Now' }}
                        </a>

                    </div>
                </div>

                <a class="menuToggle" href="javascript:void(0);" style="text-decoration: none;"> <span
                        class="icon-menu" aria-hidden="true"></span>
                    <span class="menu-text">Menu Toggle</span> </a>

            </div>

        </div>

        <div class="menuWrapper">
            <div class="menuMoreText hide">More</div>
            <div class="container">
                <nav class="menu">

                    @php
                        $menu = \App\Models\TopHead::whereNotNull('navbar')
                            ->where('navbar', '!=', '')
                            ->where('navbar_order', '>', 0)
                            ->orderBy('navbar_order', 'asc')
                            ->get();
                    @endphp

                    <ul id="menu-header-en" class="nav clearfix">
                        <li id="menu-item-6561"
                            class="menu-item {{ request()->is('/') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-6561 ">
                            <a href="{{ url('/') }}">{{ $menu[0]->navbar ?? '' }}</a>
                        </li>
                        <li id="menu-item-6562"
                            class="menu-item {{ request()->is('about-us') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6562 has-sub">
                            <a href="{{ url('about-us') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[1]->navbar ?? '' }}</a>
                        </li>
                        <li id="menu-item-6563"
                            class="menu-item {{ request()->is('course') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6563 has-sub">
                            <a href="{{ url('course') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[2]->navbar ?? '' }}</a>

                        </li>
                        <li id="menu-item-6563"
                            class="menu-item {{ request()->is('syllabus-pattern') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6563 has-sub">
                            <a href="{{ url('syllabus-pattern') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[3]->navbar ?? '' }}</a>

                        </li>
                        <li id="menu-item-6563"
                            class="menu-item {{ request()->is('scholrship') ? 'active' : '' }}  menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6563 has-sub">
                            <a href="{{ url('scholrship') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[4]->navbar ?? '' }}</a>

                        </li>
                        <li id="menu-item-6563"
                            class="menu-item {{ request()->is('participating-institute') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6563 has-sub">
                            <a href="{{ url('participating-institute') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[5]->navbar ?? '' }}</a>

                        </li>

                        <li id="menu-item-6563"
                            class="menu-item {{ request()->is('info-bulletin') ? 'active' : '' }} menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-6563 has-sub">
                            <a href="{{ url('info-bulletin') }}" aria-haspopup="true"
                                aria-expanded="false">{{ $menu[6]->navbar ?? '' }}</a>

                        </li>
                        <li id="menu-item-6576"
                            class="menu-item {{ request()->is('contact-us') ? 'active' : '' }} menu-item-type-post_type menu-item-object-page menu-item-6576">
                            <a href="{{ url('contact-us') }}">{{ $menu[7]->navbar ?? '' }}</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div id="overflowMenu">
            <div class="ofMenu">
                <ul></ul>
            </div>
            <a href="#" title="Close" class="closeMenu"><span class="icon-close" aria-hidden="true"></span>
                Close</a>
        </div>
    </header>

    @yield('content')


    <div class="sticky-wrapper">

        <div class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="sticky-menu">
            <a href="{{ url('enquiry') }}"><i class="fa fa-comments fa-2x" aria-hidden="true"></i></a>
        </div>

    </div>

    <footer id="mainFooter" class="no-print">
        <div class="footer-top">
            <div class="container">
                <div class="col-xs-12 text-center">
                </div>
            </div>
        </div>
        <div style="background-color: #0c0c0c; color: #ffffff; " id="mobile-top">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center">
                        <div class="copyRights">
                            <div class="copyRightsText">

                                <div class="mr-none ">
                                    <a href="{{ url('faq') }}" style="color:#ffffff !important;">FAQ</a> |
                                    <a href="{{ url('privacy-policy') }}" style="color:#ffffff !important;">Privacy
                                        Policy</a> |
                                    <a href="{{ url('term-condition') }}" style="color:#ffffff !important;">Terms &
                                        Conditions</a> |
                                    <a href="{{ url('copyright-policy') }}"
                                        style="color:#ffffff !important;">Copyright
                                        Policy</a> |
                                    <a href="{{ url('refund') }}" style="color:#ffffff !important;">Refund
                                        & Cancellation
                                        Policy</a> |
                                    <a href="{{ url('disclaimer') }}"
                                        style="color:#ffffff !important;">Disclaimer</a>
                                </div>
                                <br>


                                <h5 class="mr-none">
                                    Copyright ©  <script>
                                        document.write(new Date().getFullYear());
                                    </script> Ejcet. All Rights Reserved
                                    <h5>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-mobile">
            <div class="footer-nav-area">
                <div class="footer-nav">
                    <ul class="d-flex align-items-center justify-content-between">
                        <li>
                            <a href="{{ url('/') }}">
                                <i class="fa fa-home fa-2x" style="color: #196bad; line-height: 1;">
                                </i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li><a href="{{ url('course') }}"><i class="fa fa-graduation-cap fa-2x"
                                    style="color: #196bad; line-height: 1;"></i>
                                <span>Course</span></a>
                        </li>

                        <li><a href="{{ url('askai') }}">
                                <i class="fa fa-cogs fa-2x" style="color: #196bad; line-height: 1;"></i>
                                <span>Ask Ej AI</span></a></li>
                        <li><a href="{{ url('registration') }}"><i class="fa fa-pencil-square-o fa-2x"
                                    style="color: #196bad; line-height: 1;"></i>
                                <span>Apply Now</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

    </footer>

    <script>
        jQuery(document).ready(function($) {
            jQuery('body').find('a.flex-pause').attr('href', "javascript:void(0)");
            $('.flex-direction-nav a.flex-prev').attr({
                'title': 'Previous',
                'aria-label': 'Previous'
            });
            $('.flex-pauseplay a.flex-pause').attr({
                'title': 'Play/Pause',
                'aria-label': 'Play/Pause'
            });
            $('.flex-direction-nav a.flex-next').attr({
                'title': 'Next',
                'aria-label': 'Next'
            });
        })
    </script>

    <script>
        document.querySelectorAll('.accordion-header').forEach(button => {
            button.addEventListener('click', () => {

                const body = button.nextElementSibling;

                // Close all other accordions
                document.querySelectorAll('.accordion-body').forEach(item => {
                    if (item !== body) {
                        item.style.display = 'none';
                    }
                });

                // Toggle current accordion
                body.style.display = body.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <link rel='stylesheet' id='news-ticker-style-css'
        href="{{ asset('assets/wp-content/plugins/awas-shortcode/assets/css/news-ticker0899.css') }}"
        media='all' />
    <link rel='stylesheet' id='flexslider-css'
        href="{{ asset('assets/wp-content/plugins/js_composer/assets/lib/bower/flexslider/flexslider.min9b2d.css') }}"
        media='all' />
    <link rel='stylesheet' id='footer-style-css'
        href="{{ asset('assets/wp-content/plugins/awas-shortcode/assets/css/footer-logo-carousel0899.css') }}"
        media='all' />

    <script type="text/javascript" src="{{ asset('assets/wp-content/themes/sdo-theme/js/jquery.flexslider4963.js') }}"
        id="jquery-flexslider-js-js"></script>
    <script type="text/javascript" src="{{ asset('assets/wp-content/themes/sdo-theme/js/easyResponsiveTabs4963.js') }}"
        id="jseasyResponsiveTabs-js"></script>

    <script type="text/javascript" src="{{ asset('assets/wp-content/themes/sdo-theme/js/menu4963.js') }}" id="menujs-js">
    </script>
    <script type="text/javascript" src="{{ asset('assets/wp-content/themes/sdo-theme/js/table.min4963.js') }}"
        id="tablejs-js"></script>
    
    <script type="text/javascript" src="{{ asset('assets/wp-content/themes/sdo-theme/js/extra4963.js') }}" id="extrajs-js">
    </script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-707YDWPKMF');
    </script>

    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
          
          
              <script type="text/javascript">
        window.addEventListener('load', (event) => {
            var params = (new URL(window.location.href)).searchParams;
            var excludsIfUrlFound = ["www.extraaedge.com", "tel:", "mailto:", "javascript:", "file:", "ftp:",
                "#respond"
            ]
            var allLinks = document.querySelectorAll('a[href]:not([href="#"]):not([href=""])');
            if (allLinks.length && !!params.get("utm_source") || !!params.get("utm_campaign") || !!params.get(
                    "utm_medium")) {
                //if any once UTM paramter found in URL
                allLinks.forEach(myLink => {
                    if (!!myLink.getAttribute("href") && (myLink.getAttribute("href")).indexOf("#") !== 0) {
                        var isExcludeConditionFound = false;
                        isExcludeConditionFound = excludsIfUrlFound.find(item => {
                            return (myLink.getAttribute("href")).indexOf(item) >= 0;
                        });
                        if (!isExcludeConditionFound) {
                            var myURL = new URL(myLink.getAttribute("href"));
                            var my_search_params = myURL.searchParams;
                            if (!!params.get("utm_source")) {
                                my_search_params.set('utm_source', params.get("utm_source"));
                            }
                            if (!!params.get("utm_campaign")) {
                                my_search_params.set('utm_campaign', params.get("utm_campaign"));
                            }
                            if (!!params.get("utm_medium")) {
                                my_search_params.set('utm_medium', params.get("utm_medium"));
                            }
                            myURL.search = my_search_params.toString();
                            myLink.setAttribute("href", myURL);
                        }
                    }
                });
            }
        });
    </script>




</body>

</html>
