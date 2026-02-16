
<!doctype html>
<html lang="en">
  <!--begin::Head-->
  @include('admin.admin_partials.css')
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        
        @include('admin.admin_partials.header')
        
      </nav>
      
      
      @include('admin.admin_partials.sidebar')
      
      
      <main class="app-main">
        
        
        
       @yield('content')
       
      </main>
      
      
      @include('admin.admin_partials.footer')
      
    </div>
    
    @include('admin.admin_partials.js')
    
  </body>
  
</html>
