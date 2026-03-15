<div class="side-menu sidebar-inverse">
    <nav class="navbar navbar-default" role="navigation">
        <div class="side-menu-container">
            <div class="navbar-header">
                <a class="navbar-brand" href="{{ route('voyager.dashboard') }}">
                    <div class="logo-icon-container">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo image">
                    </div>
                    <div class="title">{{Voyager::setting('admin.title', 'PRODUCTOR')}}</div>
                </a>
            </div><!-- .navbar-header -->
        </div>
        <div id="sidebarmenu">
            <sidebar-menu items="{{ menu('vue_admin', '_json') }}"></sidebar-menu>
        </div>
        {{--        <div id="adminmenu">--}}
        {{--            <admin-menu :items="{{ menu('admin', '_json') }}"></admin-menu>--}}
        {{--        </div>--}}
    </nav>
</div>
