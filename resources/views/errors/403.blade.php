<!DOCTYPE html>
<html>
    <head>
        <title>403</title>
        <meta http-equiv="content-type" content="text/html;charset=utf-8" />
        <link
            href="{{asset('css/style.css')}}"
            type="text/css"
            rel="stylesheet"
        />
    </head>
    <body>
        <h1>403</h1>
        <p>You are not authorised to view this page</p>
        <a href="{{ url('/login') }}" 
               class="mt-6 inline-block bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
               Sign In
            </a>
    </body>
</html>