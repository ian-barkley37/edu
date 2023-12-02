<ul class="white-card user-panel-options p-0">
    <li>
        <a href="{{ url('/panel') }}" class="{{ request()->is('panel') ? 'active' : '' }}">
            <i class="bi bi-files"></i> {{ __('menu_my_chats') }}
        </a>
    </li>
    <li>
        <a href="{{ url('/panel/my-account') }}" class="{{ request()->is('panel/my-account') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> {{ __('menu_my_account') }}
        </a>
    </li>
    <li>
        <a href="{{ url('/panel/my-invites') }}" class="{{ request()->is('panel/my-invites') ? 'active' : '' }}">
            <i class="bi bi-envelope"></i> {{ __('My Invites') }}
        </a>
    </li>
    <li>
        <a href="{{ url('/panel/my-purchases') }}" class="{{ request()->is('panel/my-purchases') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> {{ __('menu_my_purchases') }}
        </a>
    </li>
    <li>
        <a href="{{ url('/logout') }}">
            <i class="bi bi-box-arrow-left"></i> {{ __('menu_logout') }}
        </a>
    </li>
</ul>
