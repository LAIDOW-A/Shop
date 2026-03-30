<?php
session_start();
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/../../includes/db.php';

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AURA Admin</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='25' fill='%23f5c518'/><text x='50' y='54' font-family='Arial, sans-serif' font-weight='bold' font-size='70' fill='%23060e2a' dominant-baseline='middle' text-anchor='middle'>A</text></svg>">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .font-display { font-family: 'Outfit', sans-serif; }
        .sidebar { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="text-gray-800 antialiased overflow-x-hidden">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#060e2a] text-white flex flex-col hidden md:flex flex-shrink-0 relative z-20 shadow-xl border-r border-white/10">
        <div class="h-20 flex items-center px-6 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#f5c518] to-[#d4a843] flex items-center justify-center mr-3 shadow-lg">
                <span class="text-[#060e2a] font-display font-black text-lg">A</span>
            </div>
            <span class="font-display font-bold text-2xl tracking-tight text-white">AURA<span class="text-[#f5c518]">.</span></span>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <span class="block px-3 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Management</span>
            
            <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all <?= $currentPage === 'index.php' ? 'bg-[#f5c518]/10 text-[#f5c518]' : 'text-gray-300 hover:bg-white/5 hover:text-white' ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="products.php" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all <?= in_array($currentPage, ['products.php', 'product_form.php']) ? 'bg-[#f5c518]/10 text-[#f5c518]' : 'text-gray-300 hover:bg-white/5 hover:text-white' ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>
            <a href="categories.php" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all <?= $currentPage === 'categories.php' ? 'bg-[#f5c518]/10 text-[#f5c518]' : 'text-gray-300 hover:bg-white/5 hover:text-white' ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Categories
            </a>
            <a href="orders.php" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all <?= $currentPage === 'orders.php' ? 'bg-[#f5c518]/10 text-[#f5c518]' : 'text-gray-300 hover:bg-white/5 hover:text-white' ?>">
                 <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>
        </nav>
        
        <div class="p-6 border-t border-white/10">
            <p class="text-xs text-gray-500 mb-4">Logged in as <br><span class="font-bold text-white"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span></p>
            <a href="logout.php" class="flex items-center text-sm font-medium text-red-400 hover:text-red-300 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col w-0 overflow-hidden">
        <!-- Top Navigation -->
        <header class="h-20 bg-white shadow-sm border-b border-gray-100 flex items-center justify-between px-6 lg:px-10 z-10 shrink-0">
            <h2 class="font-display font-bold text-xl text-navy-900 hidden sm:block">Control Panel</h2>
            <div class="flex items-center gap-4 ml-auto">
                <a href="../index.php" target="_blank" class="px-4 py-2 bg-gray-50 border border-gray-200 text-sm font-medium rounded-xl text-gray-600 hover:bg-gray-100 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Store Frontend
                </a>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 relative overflow-y-auto bg-gray-50 focus:outline-none px-6 lg:px-10 py-8">
