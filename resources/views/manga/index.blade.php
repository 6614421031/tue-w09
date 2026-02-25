<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>รายการมังงะ</title>

  <style>
    :root{
      --bg:#f6f7fb;
      --card:#ffffff;
      --text:#111827;
      --muted:#6b7280;
      --line:#e5e7eb;

      --primary:#2563eb;
      --primary-hover:#1d4ed8;

      --warning:#f59e0b;
      --warning-hover:#d97706;

      --danger:#ef4444;
      --danger-hover:#dc2626;

      --success-bg:#ecfdf5;
      --success-text:#065f46;
      --success-border:#a7f3d0;
    }

    *{ box-sizing:border-box; }
    body{
      margin:0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Noto Sans Thai", sans-serif;
      background:var(--bg);
      color:var(--text);
      padding:32px 16px;
    }

    .container{ max-width: 980px; margin: 0 auto; }

    .card{
      background:var(--card);
      border:1px solid var(--line);
      border-radius:14px;
      padding:20px;
      box-shadow: 0 10px 30px rgba(0,0,0,.06);
    }

    .header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      margin-bottom:14px;
    }

    h1{
      font-size:24px;
      margin:0;
      letter-spacing:.2px;
    }

    .sub{
      margin:6px 0 0;
      color:var(--muted);
      font-size:13px;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      padding:10px 14px;
      border-radius:10px;
      border:1px solid transparent;
      text-decoration:none;
      font-weight:600;
      cursor:pointer;
      transition:.15s ease;
      font-size:14px;
      white-space:nowrap;
    }

    .btn-primary{
      background:var(--primary);
      color:#fff;
    }
    .btn-primary:hover{ background:var(--primary-hover); }

    .btn-warning{
      background:#fff;
      color:var(--warning-hover);
      border-color: rgba(245,158,11,.35);
    }
    .btn-warning:hover{ background: rgba(245,158,11,.08); }

    .btn-danger{
      background:#fff;
      color:var(--danger-hover);
      border-color: rgba(239,68,68,.35);
    }
    .btn-danger:hover{ background: rgba(239,68,68,.08); }

    .alert{
      padding:10px 12px;
      border-radius:10px;
      border:1px solid var(--success-border);
      background:var(--success-bg);
      color:var(--success-text);
      margin:12px 0 16px;
      font-size:14px;
    }

    .table-wrap{
      border:1px solid var(--line);
      border-radius:12px;
      overflow:hidden;
      background:#fff;
    }

    table{
      width:100%;
      border-collapse:collapse;
      font-size:14px;
    }

    thead th{
      background:#f9fafb;
      text-align:left;
      font-weight:700;
      padding:12px 10px;
      border-bottom:1px solid var(--line);
      color:#111827;
    }

    tbody td{
      padding:12px 10px;
      border-bottom:1px solid var(--line);
      vertical-align:top;
    }

    tbody tr:hover{
      background:#fafafa;
    }

    .actions{
      display:flex;
      gap:8px;
      align-items:center;
    }

    .pill{
      display:inline-block;
      padding:4px 10px;
      border-radius:999px;
      background:#f3f4f6;
      color:#374151;
      font-size:12px;
      font-weight:600;
    }

    .muted{ color:var(--muted); }

    @media (max-width: 720px){
      .header{ flex-direction:column; align-items:flex-start; }
      .actions{ flex-direction:column; align-items:stretch; }
      .btn{ width:100%; }
      thead{ display:none; }
      table, tbody, tr, td{ display:block; width:100%; }
      tbody tr{ border-bottom:1px solid var(--line); padding:12px 10px; }
      tbody td{ border:none; padding:6px 0; }
      tbody td::before{
        content: attr(data-label);
        display:block;
        font-size:12px;
        color:var(--muted);
        margin-bottom:2px;
        font-weight:600;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card">
      <div class="header">
        <div>
          <h1>รายการมังงะ</h1>
          <p class="sub">จัดการข้อมูลมังงะ (เพิ่ม / แก้ไข / ลบ)</p>
        </div>

        <a class="btn btn-primary" href="{{ route('manga.create') }}">+ เพิ่มมังงะ</a>
      </div>

      @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
      @endif

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th style="width:70px">ID</th>
              <th>ชื่อมังงะ</th>
              <th style="width:90px">เล่ม</th>
              <th style="width:110px">ราคา</th>
              <th style="width:90px">ปี</th>
              <th style="width:160px">สำนักพิมพ์</th>
              <th style="width:190px">จัดการ</th>
            </tr>
          </thead>

          <tbody>
            @foreach($mangas as $m)
              <tr>
                <td data-label="ID"><span class="pill">#{{ $m->id }}</span></td>
                <td data-label="ชื่อมังงะ">{{ $m->mng_name_th }}</td>
                <td data-label="เล่ม">{{ $m->mng_volume }}</td>
                <td data-label="ราคา">{{ number_format($m->mng_price) }}</td>
                <td data-label="ปี">{{ $m->mng_year }}</td>
                <td data-label="สำนักพิมพ์">{{ $m->publisher->pbl_name ?? '-' }}</td>
                <td data-label="จัดการ">
                  <div class="actions">
                    <a class="btn btn-warning" href="{{ route('manga.edit', $m->id) }}">แก้ไข</a>

                    <form action="{{ route('manga.destroy', $m->id) }}" method="POST" style="margin:0">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger" type="submit"
                        onclick="return confirm('ยืนยันลบข้อมูลนี้ใช่ไหม?')">ลบ</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach

            @if($mangas->count() === 0)
              <tr>
                <td colspan="7" class="muted" style="padding:16px;">ยังไม่มีข้อมูล</td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>

    </div>
  </div>
</body>
</html>
