<!DOCTYPE html>
<html lang="en">
    @include('layout.head')

    <body id="page-top">
        <!-- Page Wrapper -->
        <div id="wrapper">

            @include('layout.header')

            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content" class="container-fluid mt-4">
                    @yield('content')
                </div>
                <!-- End of Main Content -->

                @include('layout.footer')

            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->
    </body>
</html>
