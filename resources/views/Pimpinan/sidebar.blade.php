<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Beranda - Monitoring Limbah B3</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
   @yield('css')
  
 
</head>
<body>
    <div class="sidebar">
        <h2>MONITORING LIMBAH B3</h2>
        <ul class="menu">
          <li><a href="/pimpinan/Dashboard"><i class="fas fa-home"></i> Beranda</a></li>
          <li><a href="/pimpinan/Pengangkutan"><i class="fas fa-truck"></i> Pengangkutan</a></li>
          <li><a href="/pimpinan/laporan"><i class="fas fa-file-alt"></i> Laporan</a></li>
      
          <li>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
              @csrf
              <button type="submit" style="background: none; border: none; color: white; padding: 8px; border-radius: 6px; display: flex; align-items: center; gap: 10px; width: 100%; text-align: left; font-size: 1em; cursor: pointer;">
                <i class="fas fa-sign-out-alt"></i> Logout
              </button>
            </form>
          </li>
          
        </ul>
      </div>

    @yield('content')

  </body>
  </html>
  