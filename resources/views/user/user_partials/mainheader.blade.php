<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="#"><span class="text-primary">Hospital</span>-Management System</a>

        <form action="#">
          <div class="input-group input-navbar">
            <div class="input-group-prepend">
              <span class="input-group-text" id="icon-addon1"><span class="mai-search"></span></span>
            </div>
            <input type="text" class="form-control" placeholder="Enter keyword.." aria-label="Username" aria-describedby="icon-addon1">
          </div>
        </form>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupport" aria-controls="navbarSupport" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupport">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
              <a class="nav-link" href="{{ route('user.index') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.html">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('user.doctor') }}">Doctors</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="blog.html">News</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact</a>
            </li>
             
            
            @if(Auth::check())
               <!-- Login User ke liye -->
                  <li class="nav-item" style="margin-right:15px;">
                      <a href="{{ route('appointment.create') }}">Appointment</a>
                  </li>
                   <li class="nav-item" style="margin-right:15px;">
                      <a href="{{ route('appointment.index') }}"> View Appointment</a>
                  </li>

                  <li class="nav-item">
                      <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <button type="submit" class="btn btn-link nav-link" style="padding:0;">
                              Log Out
                          </button>
                      </form>
                  </li>
              @else
                  <!-- Guest Users ke liye -->
                  <li class="nav-item" style="margin-right:15px;">
                      <a href="{{ route('login') }}">Login</a>
                  </li>
                  <li class="nav-item" style="margin-right:15px;">
                      <a href="{{ route('register') }}">Register</a>
                  </li>
              @endif

          </ul>
        </div> <!-- .navbar-collapse -->
      </div> <!-- .container -->
    </nav>