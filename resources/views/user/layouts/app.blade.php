<!DOCTYPE html>
<html lang="en">
    @include('user.user_partials.css')
    <body>

        <!-- Back to top button -->
        <div class="back-to-top"></div>

        <header>
            @include('user.user_partials.miniheader')

            @include('user.user_partials.mainheader')

        </header>

        @yield('content')

        @include('user.user_partials.footer')
        @include('user.user_partials.js')


    
    </body>
</html>