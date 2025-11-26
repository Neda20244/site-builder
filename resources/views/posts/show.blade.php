<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen py-10 px-4">

    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
        
        <!-- Title -->
        <h1 class="text-3xl font-bold text-gray-900 mb-4">
            {{ $post->title }}
        </h1>

        <!-- Meta -->
        <div class="space-y-1 text-gray-600 mb-6">
            <p><span class="font-semibold">Slug:</span> {{ $post->slug }}</p>
            <p><span class="font-semibold">Meta Title:</span> {{ $post->meta_title }}</p>
            <p><span class="font-semibold">Meta Description:</span> {{ $post->meta_description }}</p>
        </div>

        <hr class="my-6">

        <!-- Content -->
        <h2 class="text-xl font-semibold text-gray-800 mb-3">Post Content</h2>
        <div class="prose max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($post->body)) !!}
        </div>

        <hr class="my-6">

        <!-- LSI Keywords -->
        <h2 class="text-xl font-semibold text-gray-800 mb-3">LSI Keywords</h2>
        <pre class="bg-gray-100 p-4 rounded-lg text-gray-700 text-sm overflow-x-auto">
{{ print_r($post->lsi_keywords, true) }}
        </pre>

        <hr class="my-6">

        <!-- Schema -->
        <h2 class="text-xl font-semibold text-gray-800 mb-3">Schema (JSON-LD)</h2>
        <pre class="bg-gray-100 p-4 rounded-lg text-gray-700 text-sm overflow-x-auto">
{{ json_encode($post->schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
        </pre>

        <hr class="my-6">

        <!-- OG Image -->
        <h2 class="text-xl font-semibold text-gray-800 mb-3">OG Image</h2>
        @if($post->og_image)
            <img src="{{ $post->og_image }}" class="rounded-lg shadow-md w-72">
        @else
            <p class="text-gray-500">No OG image available.</p>
        @endif

        <!-- Back button -->
        <div class="mt-8">
            <a href="/posts"
               class="inline-block px-5 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
                ← Back to Posts
            </a>
        </div>

    </div>

</body>
</html>
