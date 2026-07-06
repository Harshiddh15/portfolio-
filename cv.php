<?php
require_once 'includes/config.php';
$cv_path = 'assets/cv/Harshiddh_Rana_CV.pdf';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Viewer - <?= htmlspecialchars($config['name']) ?></title>
  <style>
    :root {
      --bg: #0f172a;
      --text: #f8fafc;
      --accent: #6366f1;
      --accent-hover: #4f46e5;
    }
    body {
      margin: 0;
      padding: 0;
      background: var(--bg);
      color: var(--text);
      font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      flex-direction: column;
      height: 100vh;
      overflow: hidden;
    }
    .header {
      padding: 1rem 2rem;
      background: #1e293b;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #334155;
      flex-shrink: 0;
    }
    .header h1 {
      margin: 0;
      font-size: 1.2rem;
      font-weight: 600;
    }
    .actions {
      display: flex;
      gap: 1rem;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    .btn-outline {
      border: 1px solid #475569;
      color: #e2e8f0;
    }
    .btn-outline:hover {
      background: #334155;
    }
    .btn-primary {
      background: var(--accent);
      color: #fff;
    }
    .btn-primary:hover {
      background: var(--accent-hover);
    }
    .viewer-container {
      flex-grow: 1;
      width: 100%;
      background: #334155;
    }
    iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>📄 <?= htmlspecialchars($config['name']) ?> - CV</h1>
    <div class="actions">
      <a href="index.php" class="btn btn-outline">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Back to Portfolio
      </a>
      <a href="<?= htmlspecialchars($cv_path) ?>" download="Harshiddh_Rana_CV.pdf" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
        Download PDF
      </a>
    </div>
  </div>

  <div class="viewer-container">
    <iframe src="<?= htmlspecialchars($cv_path) ?>#toolbar=0" title="CV Viewer"></iframe>
  </div>

</body>
</html>
