<div id="sidebar"  class="nav-collapse ">
<!-- sidebar menu start-->
    <ul class="sidebar-menu" id="nav-accordion">
        <li>
            <a class="<?php echo e('dashboard' == request()->path() ? 'active' : ''); ?>" href="/dashboard">
                <i class="fa fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/executive*'))  ) ? 'active open' : ''); ?>">
                <i class="fa fa-user"></i>
                <span>About Us</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/about' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.about')); ?>" > <i class="fa fa-group"></i> Introduction </a></li>
            </ul>
        </li>
        
        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/gallery*'))  ) ? 'active open ' : ''); ?>">
                <i class="fa fa-video-camera"></i>
                <span>Media Center</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/gallery' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.gallery')); ?>" > <i class="fa fa-picture-o"></i> Gallery</a></li>
            </ul>
        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/clients*'))  ) ? 'active open ' : ''); ?>">
                <i class="fa fa-users"></i>
                <span>Clients</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/clients' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.clients')); ?>" > <i class="fa fa-users"></i> Clients</a></li>
            </ul>
        </li>

        <li>
            <a class="<?php echo e('admin/service' == request()->path() ? 'active' : ''); ?>" href="<?php echo e(route('admin.service')); ?>">
                <i class="fa fa-picture-o"></i>
                <span>Services</span>
            </a>
        </li>
        <li>
            <a class="<?php echo e('admin/slider' == request()->path() ? 'active' : ''); ?>" href="<?php echo e(route('admin.slider')); ?>">
                <i class="fa fa-picture-o"></i>
                <span>Slider</span>
            </a>
        </li>
        <li class="sub-menu ">
            <a href="javascript:;" class="<?php echo e(((request()->is('admin/register*')) || (request()->is('admin/staff*')))  ? 'active open ' : ''); ?>">
                <i class="fa fa-users"></i>
                <span>Users</span>
            </a>
            <ul class="sub" >
                <li class="<?php echo e('admin/register' == request()->path() ? 'active' : ''); ?>"><a href="<?php echo e(route('admin.register')); ?>"><i class="fa fa-user"></i><span>Users</span></a></li>
            </ul>
        </li>
        <li>
            <a class="<?php echo e('admin/settings' == request()->path() ? 'active' : ''); ?>" href="<?php echo e(route('admin.settings')); ?>">
                <i class="fa fa-gears"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
<!-- sidebar menu end-->
</div>
