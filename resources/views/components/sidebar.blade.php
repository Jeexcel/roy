<div class="flex h-[100vh]">
    <div x-data
         x-show="$store.sidebar.open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform -translate-x-full"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform -translate-x-full"
         class="w-64 bg-gray-800 text-white flex-shrink-0 h-[calc(100vh-4rem)] sticky top-16"
         style="transition: all 0.5s ease;">
         
        <div class="p-4">
            <h2 class="text-xl font-semibold">Menu</h2>
            <ul class="mt-4 space-y-2">
                <li>
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                        <i class="mr-2 fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                
                <li class="mt-8">
                    <h3 class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</h3>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('articles.index') }}" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                                <i class="mr-2 fas fa-file-alt"></i> Articles
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                                <i class="mr-2 fas fa-user-cog"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('guest.notifications') }}" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                                <i class="mr-2 fas fa-bell"></i> Notifications
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.security') }}" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                                <i class="mr-2 fas fa-shield-alt"></i> Security
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('preferences.index') }}" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                                <i class="mr-2 fas fa-cog"></i> Preferences
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="p-4">
            <a href="https://mp1digital.com" target="_blank" class="block px-4 py-2 text-sm hover:bg-gray-700 rounded">
                <i class="mr-2 fas fa-envelope"></i> Contact Us
            </a>
        </div>
    </div>

  
</div>