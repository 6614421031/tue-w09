<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>แก้ไขมังงะ</title>

  <style>
    :root{
      --bg:#f6f8fc;
      --card:#ffffff;
      --text:#0f172a;
      --muted:#64748b;
      --border:#e5e7eb;
      --primary:#f59e0b;
      --danger:#ef4444;
      --shadow:0 20px 40px rgba(2,6,23,.08);
      --radius:18px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans Thai", sans-serif;
      background: radial-gradient(1200px 600px at 80% -10%, rgba(245,158,11,.15), transparent 60%),
                  radial-gradient(900px 500px at 10% 0%, rgba(37,99,235,.10), transparent 55%),
                  var(--bg);
      color:var(--text);
    }
    .wrap{max-width:980px;margin:40px auto;padding:0 18px;}
    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:hidden;
    }
    .header{
      padding:22px 24px;
      border-bottom:1px solid var(--border);
      display:flex;align-items:center;justify-content:space-between;gap:14px;
    }
    .title{margin:0;font-size:28px;letter-spacing:.2px;}
    .subtitle{margin:6px 0 0;color:var(--muted);font-size:14px}
    .content{padding:22px 24px 26px;}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    @media (max-width:720px){.grid{grid-template-columns:1fr}}
    label{display:block;font-weight:700;margin:0 0 8px;font-size:14px}
    .input, select{
      width:100%;
      padding:12px 14px;
      border:1px solid var(--border);
      border-radius:12px;
      outline:none;
      background:#fff;
      font-size:14px;
    }
    .input:focus, select:focus{
      border-color: rgba(245,158,11,.75);
      box-shadow: 0 0 0 4px rgba(245,158,11,.14);
    }
    .actions{
      margin-top:18px;
      display:flex;gap:10px;flex-wrap:wrap;
      justify-content:flex-end;
    }
    .btn{
      border:1px solid var(--border);
      background:#fff;
      padding:10px 14px;
      border-radius:12px;
      cursor:pointer;
      font-weight:700;
      font-size:14px;
      text-decoration:none;
      display:inline-flex;align-items:center;gap:8px;
    }
    .btn-primary{
      background:var(--primary);
      border-color:var(--primary);
      color:#111827;
    }
    .btn-primary:hover{filter:brightness(.97)}
    .btn-ghost:hover{background:#f1f5f9}
    .alert{
      border:1px solid #fecaca;
      background:#fff1f2;
      color:#991b1b;
      padding:12px 14px;
      border-radius:14px;
      margin-bottom:16px;
    }
    .alert ul{margin:8px 0 0;padding-left:18px}
    .pill{
      font-size:12px;color:#111827;background:rgba(245,158,11,.95);
      padding:6px 10px;border-radius:999px;font-weight:800;
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div class="card">
      <div class="header">
        <div>
          <h1 class="title">แก้ไขมังงะ</h1>
          <p class="subtitle">ปรับข้อมูลแล้วกดบันทึกการแก้ไข</p>
        </div>
        <span class="pill">EDIT #{{ $manga->id }}</span>
      </div>

      <div class="content">
        @if ($errors->any())
          <div class="alert">
            <b>บันทึกไม่สำเร็จ</b> กรุณาตรวจสอบข้อมูลอีกครั้ง
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('manga.update', $manga->id) }}">
          @csrf
          @method('PUT')

          <div class="grid">
            <div>
              <label>ชื่อมังงะ</label>
              <input class="input" name="mng_name_th" value="{{ old('mng_name_th', $manga->mng_name_th) }}">
            </div>

            <div>
              <label>สำนักพิมพ์</label>
              <select name="mng_pbl_id">
                @foreach($publishers as $p)
                  <option value="{{ $p->id }}" @selected($p->id == $manga->mng_pbl_id)>
                    {{ $p->pbl_name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div>
              <label>เล่ม</label>
              <input class="input" type="number" name="mng_volume" value="{{ old('mng_volume', $manga->mng_volume) }}">
            </div>

            <div>
              <label>ราคา</label>
              <input class="input" type="number" name="mng_price" value="{{ old('mng_price', $manga->mng_price) }}">
            </div>

            <div>
              <label>ปี</label>
              <input class="input" type="number" name="mng_year" value="{{ old('mng_year', $manga->mng_year) }}">
            </div>
          </div>

          <div class="actions">
            <a class="btn btn-ghost" href="{{ route('manga.index') }}">← กลับ</a>
            <button class="btn btn-primary" type="submit">✔ บันทึกการแก้ไข</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
