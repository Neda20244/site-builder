<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Posts Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow p-6 mb-10">
        <h1 class="text-2xl font-bold text-gray-800">📄 Generated Posts Dashboard</h1>
        <p class="text-gray-600 mt-1">
            Posts generated through n8n and received via API are displayed here.
        </p>
    </header>

    <main class="max-w-6xl mx-auto px-4">
        <div class="bg-white shadow rounded-xl overflow-hidden">

            <!-- Table -->
            <table class="w-full table-auto">
                <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Title</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Slug</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Created At</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">View</th>
                </tr>
                </thead>

                <tbody>
                @foreach($posts as $post)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-800">{{ $post->title }}</td>

                        <td class="px-6 py-4 text-gray-600 font-mono">{{ $post->slug }}</td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $post->created_at->format('Y-m-d H:i') }}
                        </td>

                        <td class="px-6 py-4">
                            <a href="/posts/{{ $post->id }}"
                               class="inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                                Open
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $posts->links('pagination::tailwind') }}
        </div>
    </main>

</body>
</html>
