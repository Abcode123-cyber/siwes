<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invalid Link</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f0f4f8;font-family:'Segoe UI',system-ui,sans-serif">
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center">
  <div style="text-align:center;padding:40px;max-width:400px">
    <div style="width:80px;height:80px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#991b1b" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    </div>
    <h4 style="color:#991b1b">Link Invalid</h4>
    <p style="color:#64748b"><?= esc($message) ?></p>
    <p style="color:#94a3b8;font-size:.82rem">If you need a new link, contact the person who sent you this.</p>
  </div>
</div>
</body>
</html>