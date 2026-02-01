<nav>
    <a href="{{ route('dashboard') }}">Dashboard</a>

    @if(auth()->user()->role === 'pegawai')
        <a href="{{ route('cuti.index') }}">Data Cuti</a>
        <a href="{{ route('cuti.create') }}">Ajukan Cuti</a>
    @endif

    @if(auth()->user()->role === 'pimpinan')
        <a href="{{ route('approval.index') }}">Approval Cuti</a>
    @endif

    @if(auth()->user()->role === 'admin')
        <a href="#">Data Pegawai</a>
        <a href="#">Jenis Cuti</a>
    @endif

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
        Logout
    </a>

    <form id="logout-form" method="POST" action="{{ route('logout') }}">
        @csrf
    </form>
</nav>
