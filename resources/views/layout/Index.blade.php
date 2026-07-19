<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.Head')
</head>
<body>

    {{-- LOADER --}}
    @include('components.Preloader')

    <div id="main-wrapper">

        {{-- HEADER --}}
        @include('components.Header')

        {{-- SIDEBAR --}}
        @include('components.Sidebar')

        {{-- MAIN CONTENT --}}
        <main class="content-body">
            @yield('content')
        </main>
        
        @include('components.Footer')

    </div>
     @include('components.Script')

</body>
</html>
