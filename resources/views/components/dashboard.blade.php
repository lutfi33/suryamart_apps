<div class="bg-slate-50 text-slate-800 antialiased" x-data="{ mobileMenuOpen: false }">
    <div class="flex h-screen overflow-hidden">

        <x-sidebar />

        <main class="flex-1 flex flex-col min-w-0 bg-slate-50 overflow-hidden">

            <x-navigation-menu />

            <div class="flex-1 overflow-y-auto p-4 md:p-8">
                
                {{ $slot }}
            </div>

            <footer
                class="bg-white border-t border-slate-200 px-8 py-4 text-sm text-slate-500 flex justify-between items-center shrink-0">
                <p>&copy; {{ date('Y') }} Suryamart</p>
                <p>v1.0.0</p>
            </footer>

        </main>
    </div>
</div>
