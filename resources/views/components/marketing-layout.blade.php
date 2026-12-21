@props(['title' => 'Short links, made useful'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Create memorable short links, share them as QR codes, and understand every click with LinkForge.">
    <title>{{ $title }} · LinkForge</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#f4f5f2] antialiased">
    {{ $slot }}
</body>
</html>
