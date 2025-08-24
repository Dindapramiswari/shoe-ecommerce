<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Shoe Game</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f5; margin:0; }
    .container { max-width: 900px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
    h1 { color: #111827; }
    nav a { margin-right: 20px; text-decoration: none; color: #3b82f6; font-weight: bold; }
    nav a:hover { text-decoration: underline; }
    section { margin-top: 30px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    th { background: #f0f0f0; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Halo, {{ $user->name }}</h1>

    <nav>
      <a href="#profil">Profil</a>
      <a href="#pesanan">Pesanan</a>
      <a href="#status">Status Pesanan</a>
      <a href="{{ route('logout') }}"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
         Logout
      </a>
    </nav>

    <section id="profil">
      <h2>Profil</h2>
      <p><strong>Nama:</strong> {{ $user->name }}</p>
      <p><strong>Email:</strong> {{ $user->email }}</p>
    </section>

    <section id="pesanan">
      <h2>Pesanan</h2>
      @if($pesanan->count() > 0)
        <table>
          <thead>
            <tr>
              <th>Produk</th>
              <th>Qty</th>
              <th>Harga</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pesanan as $p)
              <tr>
                <td>{{ $p->shoe->name ?? 'Produk tidak ditemukan' }}</td>
                <td>{{ $p->quantity }}</td>
                <td>{{ number_format($p->price, 0, ',', '.') }}</td>
                <td>{{ number_format($p->grand_total_amount, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p>Belum ada pesanan.</p>
      @endif
    </section>

    <section id="status">
      <h2>Status Pesanan</h2>
      @if($statusPesanan->count() > 0)
        <ul>
          @foreach($statusPesanan as $s)
            <li>{{ $s['pesanan'] }} - {{ $s['status'] }}</li>
          @endforeach
        </ul>
      @else
        <p>Status pesanan akan muncul di sini.</p>
      @endif
    </section>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
  </div>
</body>
</html>
