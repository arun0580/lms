<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="bootstrap admin template">
    <meta name="author" content="">

    <title>Dashboard | {{config('app.name')}}</title>

    <link rel="apple-touch-icon" href="{{ url('/') }}/assets/assets/images/favicon.png">
    <link rel="shortcut icon" href="{{ url('/') }}/assets/assets/images/favicon.png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/css/bootstrap.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/css/bootstrap-extend.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/assets/css/site.min599c.css?v4.0.2">

    <!-- Plugins -->
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/animsition/animsition.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/asscrollable/asScrollable.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/switchery/switchery.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/intro-js/introjs.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/slidepanel/slidePanel.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/vendor/flag-icon-css/flag-icon.min599c.css?v4.0.2">

    @yield('pageStyle')
    <link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/advanced/alertify.min599c.css?v4.0.2">

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/fonts/web-icons/web-icons.min599c.css?v4.0.2">
    <link rel="stylesheet" href="{{ url('/') }}/assets/global/fonts/brand-icons/brand-icons.min599c.css?v4.0.2">
    <link rel='stylesheet' href="{{ url('/') }}/assets/fonts/cssade9.css?family=Roboto:300,400,500,300italic">

    <link rel="stylesheet" href="{{ url('/') }}/assets/global/fonts/weather-icons/weather-icons.min599c.css?v4.0.2">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="{{ url('/') }}/assets/global/vendor/breakpoints/breakpoints.min599c.js?v4.0.2"></script>
    <script>
        Breakpoints();
    </script>
</head>

<body class="page-aside-fixed page-aside-left animsition dashboard">
    <nav class="site-navbar navbar navbar-default navbar-inverse navbar-fixed-top navbar-mega" role="navigation">

        <div class="navbar-header">
            <button type="button" class="navbar-toggler hamburger hamburger-close navbar-toggler-left hided" data-toggle="menubar">
                <span class="sr-only">Toggle navigation</span>
                <span class="hamburger-bar"></span>
            </button>
            <button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-collapse" data-toggle="collapse">
                <i class="icon wb-more-horizontal" aria-hidden="true"></i>
            </button>
            <div class="navbar-brand navbar-brand-center site-gridmenu-toggle" data-toggle="gridmenu">
                <img class="navbar-brand-logo" src="{{ url('/') }}/assets/assets/images/hfc-text-logo.png" title="HFC">
            </div>
        </div>

        <div class="navbar-container container-fluid">
            <!-- Navbar Collapse -->
            <div class="collapse navbar-collapse navbar-collapse-toolbar" id="site-navbar-collapse">
                <!-- Navbar Toolbar -->
                <ul class="nav navbar-toolbar">
                    <li class="nav-item hidden-float" id="toggleMenubar">
                        <a class="nav-link" data-toggle="menubar" href="#" role="button">
                            <i class="icon hamburger hamburger-arrow-left">
                                <span class="sr-only">Toggle menubar</span>
                                <span class="hamburger-bar"></span>
                            </i>
                        </a>
                    </li>
                </ul>
                <!-- End Navbar Toolbar -->

                <!-- Navbar Toolbar Right -->
                <ul class="nav navbar-toolbar navbar-right navbar-toolbar-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link navbar-avatar" data-toggle="dropdown" href="#" aria-expanded="false" data-animation="scale-up" role="button">
						<span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                            <span class="mx-10 avatar avatar-online">
                                <img src="{{ url('/') }}/assets/global/portraits/userimg.jpg" alt="...">
                                <i></i>

                            </span>
							
                        </a>
                        <div class="dropdown-menu" role="menu">
                            <a class="dropdown-item" href="{{route('profile')}}" role="menuitem"><i class="icon wb-user" aria-hidden="true"></i> Profile</a>
                            <!--<a class="dropdown-item" href="javascript:void(0)" role="menuitem"><i class="icon wb-payment" aria-hidden="true"></i> Billing</a>
                            <a class="dropdown-item" href="javascript:void(0)" role="menuitem"><i class="icon wb-settings" aria-hidden="true"></i> Settings</a>
                            <div class="dropdown-divider" role="presentation"></div>-->
                            <a class="dropdown-item" href="{{ route('logout') }}"onclick="event.preventDefault();document.getElementById('logout-form').submit();" role="menuitem"><i class="icon wb-power" aria-hidden="true"></i> Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </div>
                    </li>
                    <?php
                    use App\Models\Notification;
                    use Illuminate\Support\Facades\Auth;

                    $notifications = Notification::where('user_id',Auth::user()->id)->where('is_read',0)->get();
                    $notificationCount = $notifications->count();
                    ?>
                     <!--<li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)" title="Notifications" aria-expanded="false" data-animation="scale-up" role="button">
                            <i class="icon wb-bell" aria-hidden="true"></i>
                            @if($notificationCount>0)<span class="badge badge-pill badge-danger up">{{$notificationCount}}</span>@endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-media" role="menu">
                            <div class="dropdown-menu-header">
                                <h5>NOTIFICATIONS</h5>
                                @if($notificationCount>0)<span class="badge badge-round badge-danger">New {{$notificationCount}}</span>@endif
                            </div>

                            <div class="list-group">
                                <div data-role="container">
                                    <div data-role="content">
                                        @forelse($notifications as $notification)
                                        <a class="list-group-item dropdown-item" href="{{route('admin.notification_url',$notification->id)}}" role="menuitem">
                                            <div class="media">
                                                <div class="pr-10">
                                                    <i class="icon {{$notification->icon}} white icon-circle" aria-hidden="true"></i>
                                                </div>
                                                <div class="media-body">
                                                    <h6 class="media-heading">{{$notification->name}}</h6>
                                                    <time class="media-meta" datetime="2018-06-12T20:50:48+08:00">{{$notification->created_at}}</time>
                                                </div>
                                            </div>
                                        </a>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-menu-footer">
                                <a class="dropdown-menu-footer-btn" href="javascript:void(0)" role="button">
                                    <i class="icon wb-settings" aria-hidden="true"></i>
                                </a>
                                <a class="dropdown-item" href="javascript:void(0)" role="menuitem">
                                    All notifications
                                </a>
                            </div>
                        </div>
                    </li>-->
                    
                </ul>
                <!-- End Navbar Toolbar Right -->

                <div class="navbar-brand navbar-brand-left">
                    <a href="{{route('admin.dashboard')}}">
                       <img class="navbar-brand-logo navbar-brand-logo-normal" src="{{ url('/') }}/assets/assets/images/hfc-text-logo.png" title="HFC">
                    </a>
                </div>
            </div>
            <!-- End Navbar Collapse -->
        </div>
    </nav>
    <div class="site-menubar">
        <div class="site-menubar-header">
		
		     <div class="cover overlay">
                <img class="cover-image" src="{{ url('/') }}/assets/assets/examples/images/dashboard-header.jpg" alt="...">
                <div class="overlay-panel vertical-align overlay-background">
                    <div class="vertical-align-middle">
                        <a class="avatar avatar-lg" href="javascript:void(0)">
                            <img src="{{ url('/') }}/assets/global/portraits/userimg.jpg" alt="">
                        </a>
                        <div class="site-menubar-info">
                            <h5 class="site-menubar-user">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h5>
                              <p class="site-menubar-role">@if(Auth::user()->role == 'admin')
									Administrator
								@else
									{{ Auth::user()->role }}
								@endif
								</p>
                        </div>
                    </div>
                </div>
            </div>
           </div>


        <div class="site-menubar-body">
            <div>
                <div>
                    <ul class="site-menu" data-plugin="menu">
                        <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.index','admin.dashboard'))) active @endif">
                            <a href="{{ route('dashboard') }}">
                                <i class="site-menu-icon wb-dashboard" aria-hidden="true"></i>
                                <span class="site-menu-title">Dashboard</span>
                                <!-- <span class="badge badge-pill badge-success">3</span> -->
                            </a>
                        </li>
                        <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.store.index','admin.store.create'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon fa-solid fa-shop" aria-hidden="true"></i>
                                <span class="site-menu-title">Store</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.store.index') active @endif">
                                    <a href="{{route('admin.store.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.store.create') active @endif">
                                    <a href="{{route('admin.store.create')}}">
                                        <span class="site-menu-title">Create</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.trainer.index','admin.trainer.create'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon fa-solid fa-person-chalkboard " aria-hidden="true"></i>
                                <span class="site-menu-title">Trainer</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.trainer.index') active @endif">
                                    <a href="{{route('admin.trainer.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.trainer.create') active @endif">
                                    <a href="{{route('admin.trainer.create')}}">
                                        <span class="site-menu-title">Create</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.trainee.index','admin.trainee.create'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon fa-solid fa-chalkboard-user " aria-hidden="true"></i>
                                <span class="site-menu-title">Trainee</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.trainee.index') active @endif">
                                    <a href="{{route('admin.trainee.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.trainee.create') active @endif">
                                    <a href="{{route('admin.trainee.create')}}">
                                        <span class="site-menu-title">Create</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.course.index','admin.course.create'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon fa-solid fa-chalkboard " aria-hidden="true"></i>
                                <span class="site-menu-title">Course</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.course.index') active @endif">
                                    <a href="{{route('admin.course.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.course.create') active @endif">
                                    <a href="{{route('admin.course.create')}}">
                                        <span class="site-menu-title">Create</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!--<li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.training-request.index'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon wb-dashboard" aria-hidden="true"></i>
                                <span class="site-menu-title">Training Request</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.training-request.index') active @endif">
                                    <a href="{{route('admin.training-request.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                            </ul>
                        </li>-->
                        <!-- <li class="site-menu-item has-sub @if(in_array(Route::currentRouteName(),array('admin.question.index','admin.question.create'))) active open @endif">
                            <a href="javascript:void(0)">
                                <i class="site-menu-icon wb-dashboard" aria-hidden="true"></i>
                                <span class="site-menu-title">Questions</span>
                                <span class="site-menu-arrow"></span>
                            </a>
                            <ul class="site-menu-sub">
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.question.index') active @endif">
                                    <a href="{{route('admin.question.index')}}">
                                        <span class="site-menu-title">List</span>
                                    </a>
                                </li>
                                <li class="site-menu-item @if(Route::currentRouteName() == 'admin.question.create') active @endif">
                                    <a href="{{route('admin.question.create')}}">
                                        <span class="site-menu-title">Create</span>
                                    </a>
                                </li> -->
                            </ul>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @yield('content')


    <!-- Footer -->
    <footer class="site-footer">
        <div class="site-footer-legal">© {{date('Y')}} <a href="/">{{config('app.name')}}</a></div>
        <div class="site-footer-right">
            <!--Crafted by <a href="#">Nfonics</a> -->
        </div>
    </footer>

    <!-- Core  -->
    <script data-cfasync="false" src="{{ url('/') }}/assets/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="{{ url('/') }}/assets/global/vendor/babel-external-helpers/babel-external-helpers599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/jquery/jquery.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/popper-js/umd/popper.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/bootstrap/bootstrap.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/animsition/animsition.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/mousewheel/jquery.mousewheel599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/asscrollbar/jquery-asScrollbar.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/asscrollable/jquery-asScrollable.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/ashoverscroll/jquery-asHoverScroll.min599c.js?v4.0.2"></script>

    <!-- Plugins -->
    <script src="{{ url('/') }}/assets/global/vendor/switchery/switchery.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/intro-js/intro.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/screenfull/screenfull599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/slidepanel/jquery-slidePanel.min599c.js?v4.0.2"></script>

    <!-- Plugins For This Page -->
    <script src="{{ url('/') }}/assets/global/vendor/alertify/alertify599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/vendor/notie/notie.min599c.js?v4.0.2"></script>

    <!-- Scripts -->
    <script src="{{ url('/') }}/assets/global/js/Component.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Plugin.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Base.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Config.min599c.js?v4.0.2"></script>

    <script src="{{ url('/') }}/assets/assets/js/Section/Menubar.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/assets/js/Section/Sidebar.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/assets/js/Section/PageAside.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/assets/js/Plugin/menu.min599c.js?v4.0.2"></script>

    <!-- Config -->
    <script src="{{ url('/') }}/assets/global/js/config/colors.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/assets/js/config/tour.min599c.js?v4.0.2"></script>

    @yield('pageScripts')

    <script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Plugin/alertify.min599c.js?v4.0.2"></script>
    <script src="{{ url('/') }}/assets/global/js/Plugin/notie-js.min599c.js?v4.0.2"></script>
    <script>
        $(document).ready(function() {
            @if(Session::has('success'))
            alertify.success(`{{Session::get('success')}}`);
            @endif

            @if(Session::has('error'))
            alertify.error(`{{Session::get('error')}}`);
            @endif

            @foreach ($errors->all() as $error)
                alertify.error(`{{ $error }}`);
            @endforeach
        });
    </script>

</body>

</html>
