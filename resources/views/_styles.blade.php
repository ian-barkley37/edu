{{-- resources/views/includes/styles.blade.php --}}

@if($config->use_custom_color_theme)
    <style type="text/css">
        header {
            background: linear-gradient(180deg, {{ $theme_skin['header_background_color1'] }} 0%, {{ $theme_skin['header_background_color2'] }} 100%);
            border-bottom: 1px solid {{ $theme_skin['header_border_bottom'] }};
        }
        #hero .btn{
            background: linear-gradient(180deg, {{ $theme_skin['hero_button_background_color1'] }} 0%, {{ $theme_skin['hero_button_background_color2'] }} 100%);
            color: {{ $theme_skin['hero_button_text_color'] }};
        }
        #hero .btn:hover {
            box-shadow: 0px 1px 19px {{ $theme_skin['hero_button_background_color_hover'] }};
        }
        #hero h1, #hero p {
            color: {{ $theme_skin['hero_home_text_color'] }};
        }
        footer {
            background: linear-gradient(180deg, {{ $theme_skin['footer_background_color1'] }} 0%, {{ $theme_skin['footer_background_color2'] }} 100%);
        }
        footer ul li, footer ul li a, footer p {
            color: {{ $theme_skin['footer_text_color'] }};
        }
        footer ul li a:hover {
            color: {{ $theme_skin['footer_text_color_hover'] }};
        }
        .btn-sign-up {
            background: {{ $theme_skin['btn_sign_up_background_color'] }};
            color: {{ $theme_skin['btn_sign_up_text_color'] }};
            border: 1px solid {{ $theme_skin['btn_sign_up_border_color'] }};
        }
        .btn-sign-up:hover, .btn-sign-up:active, .btn-sign-up:focus {
            background: {{ $theme_skin['btn_sign_up_background_color_hover'] }} !important;
            color: {{ $theme_skin['btn_sign_up_text_color_hover'] }} !important;
            border: 1px solid {{ $theme_skin['btn_sign_up_border_color_hover'] }} !important;
        }
        .btn-sign-in {
            background: {{ $theme_skin['btn_sign_in_background_color'] }};
            color: {{ $theme_skin['btn_sign_in_text_color'] }};
            border: 1px solid {{ $theme_skin['btn_sign_in_border_color'] }};
        }
        .btn-sign-in:hover, .btn-sign-in:active, .btn-sign-in:focus {
            background: {{ $theme_skin['btn_sign_in_background_color_hover'] }} !important;
            color: {{ $theme_skin['btn_sign_in_text_color_hover'] }} !important;
            border: 1px solid {{ $theme_skin['btn_sign_in_border_color_hover'] }} !important;
        }
        .primary-menu li a {
            color: {{ $theme_skin['header_menu_links_color'] }} !important;
        }
        .primary-menu li a:hover {
            color: {{ $theme_skin['header_menu_links_color_hover'] }} !important;
        }
        .primary-menu li a.nav-link-effect::before {
            background-color: {{ $theme_skin['header_menu_links_color_effect_hover'] }};
        }
        @if(isset($theme_skin['header_menu_links_dropdown_color']))
        .navbar-expand-lg .navbar-nav .dropdown-menu a {
            color: {{ $theme_skin['header_menu_links_dropdown_color'] }};
        }
        @endif
        #inner-page {
            background: {{ $theme_skin['header_inner_page_background_color'] }};
        }
        #inner-page h3, #inner-page h1 {
            color: {{ $theme_skin['header_inner_page_text_color'] }};
        }
        .offcanvas-custom {
            background: {{ $theme_skin['mobile_background_color'] }};
        }
        header .btn-close span, header .bi-list {
            color: {{ $theme_skin['mobile_btn_close_color'] }};
        }
        .btn-primary {
            background: {{ $theme_skin['btn_primary_background_color'] }};
            color: {{ $theme_skin['btn_primary_text_color'] }};
        }
        .btn-primary:hover, .btn-primary:active, .btn-primary:focus {
            background: {{ $theme_skin['btn_primary_background_color_hover'] }} !important;
            color: {{ $theme_skin['btn_primary_text_color_hover'] }} !important;
        }
    </style>
@endif

@if(!empty($config->custom_code_css))
    <style type="text/css">
        {{ $config->custom_code_css }}
    </style>
@endif

