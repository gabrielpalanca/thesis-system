<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <script>
        window.location.href = "{{ route('login') }}";
    </script>
</head>
<body>
    <p class="text-center mt-10">Redirecting to unified login page...</p>
    <p class="text-center"><a href="{{ route('login') }}" class="text-blue-500">Click here if not redirected</a></p>
</body>
</html>