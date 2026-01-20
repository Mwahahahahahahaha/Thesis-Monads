<!DOCTYPE html>
<html lang="en">
<head>
   <title>Document</title>
   <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <nav class="bg-gray-100 px-8 py-4 text-gray-700 flex items-center justify-between">
        <span class="font-bold text-2xl">Peer Tutor Matcher</span>
        <span>{{ $section1 }} {{ $section2 }}</span>
    </nav>
    <section class="p-12 mx-auto max-w-6xl text-gray-800">
    {{ $content }}
    </section>
</body>
</html>
