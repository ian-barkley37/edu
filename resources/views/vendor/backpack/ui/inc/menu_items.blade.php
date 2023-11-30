{{-- This file is used for menu items by any Backpack v6 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<x-backpack::menu-item title="Users" icon="la la-question" :link="backpack_url('user')" />
<x-backpack::menu-item title="Badwords" icon="la la-question" :link="backpack_url('badword')" />
<x-backpack::menu-item title="Categories" icon="la la-question" :link="backpack_url('category')" />
<x-backpack::menu-item title="Creditspacks" icon="la la-question" :link="backpack_url('creditspack')" />
<x-backpack::menu-item title="Languages" icon="la la-question" :link="backpack_url('language')" />
<x-backpack::menu-item title="Menus" icon="la la-question" :link="backpack_url('menu')" />
<x-backpack::menu-item title="Pages" icon="la la-question" :link="backpack_url('page')" />
<x-backpack::menu-item title="Prompts" icon="la la-question" :link="backpack_url('prompt')" />
<x-backpack::menu-item title="Seos" icon="la la-question" :link="backpack_url('seo')" />
<x-backpack::menu-item title="Tags" icon="la la-question" :link="backpack_url('tag')" />
<x-backpack::menu-item title="Themes" icon="la la-question" :link="backpack_url('theme')" />
<x-backpack::menu-item title="Settings" icon="la la-question" :link="backpack_url('setting')" />
<x-backpack::menu-item title="Posts" icon="la la-question" :link="backpack_url('post')" />
<x-backpack::menu-item title="Customers" icon="la la-question" :link="backpack_url('customer')" />
<x-backpack::menu-dropdown title="Add-ons" icon="la la-puzzle-piece">
    <x-backpack::menu-dropdown-header title="Authentication" />
    <x-backpack::menu-dropdown-item title="Users" icon="la la-user" :link="backpack_url('user')" />
    <x-backpack::menu-dropdown-item title="Roles" icon="la la-group" :link="backpack_url('role')" />
    <x-backpack::menu-dropdown-item title="Permissions" icon="la la-key" :link="backpack_url('permission')" />
</x-backpack::menu-dropdown>
