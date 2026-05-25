<div id="sidebar"  class="nav-collapse ">
<!-- sidebar menu start-->
    <ul class="sidebar-menu" id="nav-accordion">
        <li>
            <a class="{{ 'dashboard' == request()->path() ? 'active' : '' }}" href="/dashboard">
                <i class="fa fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="{{ ( (request()->is('admin/executive*'))  ) ? 'active open' : '' }}">
                <i class="fa fa-user"></i>
                <span>About Us</span>
            </a>
            <ul class="sub">
                <li class="{{ 'admin/about' == request()->path() ? 'active' : '' }}"><a  href="{{ route('admin.about') }}" > <i class="fa fa-group"></i> Introduction </a></li>
            </ul>
        </li>
        
        <li class="sub-menu">
            <a href="javascript:;" class="{{ ( (request()->is('admin/gallery*'))  ) ? 'active open ' : '' }}">
                <i class="fa fa-video-camera"></i>
                <span>Media Center</span>
            </a>
            <ul class="sub">
                <li class="{{ 'admin/gallery' == request()->path() ? 'active' : '' }}"><a  href="{{ route('admin.gallery') }}" > <i class="fa fa-picture-o"></i> Gallery</a></li>
            </ul>
        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="{{ ( (request()->is('admin/clients*'))  ) ? 'active open ' : '' }}">
                <i class="fa fa-users"></i>
                <span>Clients</span>
            </a>
            <ul class="sub">
                <li class="{{ 'admin/clients' == request()->path() ? 'active' : '' }}"><a  href="{{ route('admin.clients') }}" > <i class="fa fa-users"></i> Clients</a></li>
            </ul>
        </li>

        <li>
            <a class="{{ 'admin/service' == request()->path() ? 'active' : '' }}" href="{{ route('admin.service') }}">
                <i class="fa fa-picture-o"></i>
                <span>Services</span>
            </a>
        </li>
        <li>
            <a class="{{ 'admin/slider' == request()->path() ? 'active' : '' }}" href="{{ route('admin.slider') }}">
                <i class="fa fa-picture-o"></i>
                <span>Slider</span>
            </a>
        </li>
        <li class="sub-menu ">
            <a href="javascript:;" class="{{ ((request()->is('admin/register*')) || (request()->is('admin/staff*')))  ? 'active open ' : '' }}">
                <i class="fa fa-users"></i>
                <span>Users</span>
            </a>
            <ul class="sub" >
                <li class="{{ 'admin/register' == request()->path() ? 'active' : '' }}"><a href="{{ route('admin.register') }}"><i class="fa fa-user"></i><span>Users</span></a></li>
            </ul>
        </li>
        <li>
            <a class="{{ 'admin/settings' == request()->path() ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                <i class="fa fa-gears"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
<!-- sidebar menu end-->
</div>
