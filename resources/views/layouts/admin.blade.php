<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - GadgetHub</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100">

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow hidden md:block">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-red-500">GadgetHub</h1>
            <p class="text-sm text-gray-500">Admin Panel</p>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="/admin/dashboard" class="block py-2 px-3 rounded hover:bg-red-100">🏠 Dashboard</a>
            <a href="/admin/products" class="block py-2 px-3 rounded hover:bg-red-100">📦 Products</a>
            <a href="/admin/orders" class="block py-2 px-3 rounded hover:bg-red-100">📋 Orders</a>
            <a href="/admin/users" class="block py-2 px-3 rounded hover:bg-red-100">👥 Users</a>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="pt-4">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-red-100 text-red-600 font-medium">
                    🚪 <span class="ml-2">Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <header class="bg-white shadow px-6 py-4 flex justify-between">
            <div class="text-lg font-semibold">Admin Dashboard</div>
            <div>👤 {{ auth()->user()->name }}</div>
        </header>

        <section class="p-6">
            @yield('content')
        </section>
    </main>
</div>

</body>
</html>
