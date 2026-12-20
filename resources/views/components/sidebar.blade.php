<div class="sidebar bg-gray-800 text-white w-64 space-y-6 py-7 px-2">
    <a href="{{ route('admin.dashboard') }}" class="text-white text-2xl font-semibold block px-2 py-2">Dashboard</a>
    <nav>
        <a href="{{ route('admin.pasiens.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Pasiens</a>
        <a href="{{ route('admin.psikologs.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Psikologs</a>
        <a href="{{ route('admin.jadwal_psikologs.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Jadwal Psikologs</a>
        <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Users</a>
        <a href="{{ route('admin.konsultasis.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Konsultasis</a>
        <a href="{{ route('admin.ratings.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Ratings</a>
        <a href="{{ route('admin.payments.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white">Payments</a>
    </nav>
</div>