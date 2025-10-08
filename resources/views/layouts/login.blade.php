<!DOCTYPE html>
<html class="no-js css-menubar" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="description" content="bootstrap admin template">
  <meta name="author" content="">

  <title>Login | {{config('app.name')}}</title>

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

  <!-- Page -->
  <link rel="stylesheet" href="{{ url('/') }}/assets/assets/examples/css/pages/login.min599c.css?v4.0.2">

  <!-- Fonts -->
  <link rel="stylesheet" href="{{ url('/') }}/assets/global/fonts/web-icons/web-icons.min599c.css?v4.0.2">
  <link rel="stylesheet" href="{{ url('/') }}/assets/global/fonts/brand-icons/brand-icons.min599c.css?v4.0.2">
  <link rel='stylesheet' href="{{ url('/') }}/fonts/cssade9.css?family=Roboto:300,400,500,300italic">


  <!-- Scripts -->
  <script src="{{ url('/') }}/assets/global/vendor/breakpoints/breakpoints.min599c.js?v4.0.2"></script>
  <script>
    Breakpoints();
  </script>
</head>

<body class="animsition page-login layout-full page-dark">
  @yield('content')
  <!-- Core  -->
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
  <script src="{{ url('/') }}/assets/global/vendor/jquery-placeholder/jquery.placeholder599c.js?v4.0.2"></script>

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

  <!-- Page -->
  <script src="{{ url('/') }}/assets/assets/js/Site.min599c.js?v4.0.2"></script>
  <script src="{{ url('/') }}/assets/global/js/Plugin/asscrollable.min599c.js?v4.0.2"></script>
  <script src="{{ url('/') }}/assets/global/js/Plugin/slidepanel.min599c.js?v4.0.2"></script>
  <script src="{{ url('/') }}/assets/global/js/Plugin/switchery.min599c.js?v4.0.2"></script>
  <script src="{{ url('/') }}/assets/global/js/Plugin/jquery-placeholder.min599c.js?v4.0.2"></script>


  <script>
    (function(document, window, $) {
      'use strict';

      var Site = window.Site;
      $(document).ready(function() {
        Site.run();
      });
    })(document, window, jQuery);
  </script>
</body>

</html>
