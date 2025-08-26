@include('layout.header')
    <h3>Dashboard</h3>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>
@include('layout.footer')