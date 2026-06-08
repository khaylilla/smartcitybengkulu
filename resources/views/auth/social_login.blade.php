<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <style>button{padding:8px 14px;margin:6px}</style>
    </head>
<body>
    <h2>Login dengan</h2>
    <a href="{{ route('social.redirect', 'google') }}"><button>Login dengan Google</button></a>
    <a href="{{ route('social.redirect', 'facebook') }}"><button>Login dengan Facebook</button></a>
</body>
</html>
