{{-- resources/views/includes/footer.blade.php --}}

@if(session()->has('action'))
    @php session()->forget('action') @endphp
@endif
@if(session()->has('action_message'))
    @php session()->forget('action_message') @endphp
@endif

@if(!isset($no_footer))
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <h5 class="h1 text-white"><strong>{{ __('messages.footer_title') }}</strong></h5>
                    <p>{{ __('messages.footer_resume') }}</p>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6">
                    <h5>{{ __('messages.footer_title_col1') }}</h5>
                    <ul class="list-unstyled text-muted">
                        @foreach($menus->getListPosition("Footer Col1") as $showMenu)
                            <li>
                                <a href="{{ $showMenu->slug }}" {{ $showMenu->target_blank == 1 ? 'target="_blank"' : '' }}>
                                    {{ $showMenu->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>{{ __('messages.footer_title_col2') }}</h5>
                    <ul class="list-unstyled text-muted">
                        @foreach($menus->getListPosition("Footer Col2") as $showMenu)
                            <li>
                                <a href="{{ $showMenu->slug }}" {{ $showMenu->target_blank == 1 ? 'target="_blank"' : '' }}>
                                    {{ $showMenu->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-1 col-md-6 text-end">
                    <img onclick="backToTop();" src="{{ asset('/img/icon-top.svg') }}" alt="{{ __('messages.back_to_top') }}" title="{{ __('messages.back_to_top') }}">
                </div>
            </div>
        </div>
    </footer>
@endif

<!-- JavaScript Libraries -->
<script src="{{ asset('/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
<script src="{{ asset('/js/toastr.min.js') }}"></script>
@if(isset($loadAI) && $loadAI)
    <script src="{{ asset('/js/highlight.min.js') }}"></script>
    <script src="{{ asset('/js/sse.js') }}"></script>
    <script src="{{ asset('/js/vfs_fonts.js') }}"></script>
    <script src="{{ asset('/js/purify.min.js') }}"></script>
@endif
@if(isset($blog) && $blog)
    <script src="{{ asset('/js/sharer.min.js') }}"></script>
@endif

<!-- Main script -->
<script src="{{ asset('/js/main.js') }}?v{{ $config->js_version }}"></script>
@include('_footer-scripts')

@if ($config->display_cookies_alert)
    <div class="alert-dismissible fade show fixed-bottom container" id="cookie-banner" role="alert" style="display:none">
        <p class="mb-2">{{ __('messages.cookie_message') }}</p>
        <div>
            <button type="button" class="btn btn-secondary btn-sm me-2" id="deny-button">{{ __('messages.cookie_decline_btn') }}</button>
            <button type="button" class="btn btn-primary btn-sm" id="accept-button">{{ __('messages.cookie_accept_btn') }}</button>
        </div>
    </div>
@endif
