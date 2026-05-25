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
            <ul class="sub">
                <li class="<?php echo e('admin/president_message' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.president_message')); ?>" > <i class="fa fa-check"></i> President Message</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/executive' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.executive')); ?>" > <i class="fa fa-group"></i>  Executive Committee</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/president' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.president')); ?>" > <i class="fa fa-male"></i>  Past Presidents</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/executive' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.young_forum')); ?>" > <i class="fa fa-list-alt"></i>Young Business Forum</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/secretariat' == request()->path() ? 'active' : ''); ?>"><a  href="#" > <i class="fa fa-user"></i>  Secretariat </a></li>
            </ul>

            
            

        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/report*'))  ) ? 'active open ' : ''); ?>">
                <i class="fa fa-book"></i>
                <span>Publication</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/report' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.report')); ?>" > <i class="fa fa-file-text"></i>  Reports</a></li>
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
            <ul class="sub">
                <li class="<?php echo e('admin/press-release' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.press-release')); ?>" > <i class="fa fa-file-text"></i> Press Release</a></li>
            </ul>
        </li>

        
        <li>
            <a class="<?php echo e('admin/slider' == request()->path() ? 'active' : ''); ?>" href="<?php echo e(route('admin.slider')); ?>">
                <i class="fa fa-picture-o"></i>
                <span>Slider</span>
            </a>
        </li>
        


        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/member_database*'))  ) ? 'active open ' : ''); ?>">
                <i class="fa fa-bars"></i>
                <span>Member</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/member_database' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.member_database')); ?>" >  <i class="fa fa-table"></i> Member Database</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/committee' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.committee')); ?>" > <i class="fa fa-file-text"></i> Committee </a></li>
            </ul>
        </li>
        
        <li>
            <a class="<?php echo e('admin/event' == request()->path() ? 'active' : ''); ?>" href="<?php echo e(route('admin.event')); ?>">
                <i class="fa fa-calendar"></i>
                <span>Events</span>
            </a>
        </li>
        <li class="sub-menu">
            <a href="javascript:;" class="<?php echo e(( (request()->is('admin/directives*'))  ) ? 'active open ' : ''); ?>">
                <i class="fa fa-bars"></i>
                <span>Resource Center</span>
            </a>
            <ul class="sub">
                <li class="<?php echo e('admin/treaties' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.treaties')); ?>" >  <i class="fa fa-table"></i> Treaties & Agreements</a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/acts' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.acts')); ?>" > <i class="fa fa-file-text"></i> Acts </a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/laws' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.laws')); ?>" > <i class="fa fa-file-text"></i> By Laws </a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/regulations' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.regulations')); ?>" > <i class="fa fa-file-text"></i> Regulations </a></li>
            </ul>
            <ul class="sub">
                <li class="<?php echo e('admin/directives' == request()->path() ? 'active' : ''); ?>"><a  href="<?php echo e(route('admin.directives')); ?>" > <i class="fa fa-file-text"></i> Regulations </a></li>
            </ul>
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
