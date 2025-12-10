<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Tugas</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #fff8dc, #ffe999, #ffd54d);
      min-height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow-x: hidden;
    }

    
    .wrapper {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      width: 440px;
      padding: 35px 40px;
      animation: fadeIn 0.8s ease forwards;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .header {
      text-align: center;
      margin-bottom: 25px;
    }
    .header h1 {
      font-size: 26px;
      color: #333;
      margin-bottom: 5px;
    }
    .header p {
      font-size: 14px;
      color: #666;
    }

    form label {
      display: block;
      text-align: left;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }

    input, textarea, select {
      width: 100%;
      padding: 11px 12px;
      margin-bottom: 15px;
      border-radius: 10px;
      border: 1px solid #ccc;
      background: #fffdf6;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    input:focus, textarea:focus, select:focus {
      outline: none;
      border-color: #f6c500;
      box-shadow: 0 0 7px rgba(246, 197, 0, 0.4);
      background: #fffbea;
    }

    textarea {
      resize: vertical;
      min-height: 90px;
    }


    .btn-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
    }

    button {
      background: linear-gradient(135deg, #f6c500, #ffb800);
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      color: #fff;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 10px rgba(246, 197, 0, 0.4);
      transition: all 0.3s ease;
    }

    button:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #ffdb4d, #ffc107);
      box-shadow: 0 6px 15px rgba(255, 217, 0, 0.45);
    }

    a {
      text-decoration: none;
      color: #555;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    a:hover {
      color: #000;
      text-decoration: underline;
    }

    .circle {
      position: absolute;
      border-radius: 50%;
      filter: blur(50px);
      opacity: 0.5;
      z-index: -1;
    }
    .circle.one {
      width: 150px; height: 150px;
      background: #ffe066;
      top: 10%; left: 20%;
    }
    .circle.two {
      width: 200px; height: 200px;
      background: #ffcc00;
      bottom: 10%; right: 20%;
    }
  </style>
  </head>
  <body>

  <div class="circle one"></div>
  <div class="circle two"></div>

  <div class="wrapper">
    <div class="header">
      <h1>✏️ Edit Tugas</h1>
      <p>Perbarui detail tugasmu dengan mudah</p>
    </div>

    <form method="post" action="<?= site_url('tasks/edit/'.$task->id) ?>">
      <label>Judul</label>
      <input type="text" name="title" value="<?= $task->title ?>" required>

      <label>Deskripsi</label>
      <textarea name="description"><?= $task->description ?></textarea>

      <label>Kategori</label>
      <select name="category">
        <option value="Kuliah" <?= $task->category == 'Kuliah' ? 'selected' : '' ?>>Kuliah</option>
        <option value="Kerja" <?= $task->category == 'Kerja' ? 'selected' : '' ?>>Kerja</option>
        <option value="Pribadi" <?= $task->category == 'Pribadi' ? 'selected' : '' ?>>Pribadi</option>
      </select>

      <label>Deadline</label>
      <input type="datetime-local" name="due_date" 
      value="<?= date('Y-m-d\TH:i', strtotime($task->due_date)) ?>">

      <label>Prioritas</label>
      <select name="priority">
        <option value="High" <?= $task->priority == 'High' ? 'selected' : '' ?>>High</option>
        <option value="Medium" <?= $task->priority == 'Medium' ? 'selected' : '' ?>>Medium</option>
        <option value="Low" <?= $task->priority == 'Low' ? 'selected' : '' ?>>Low</option>
      </select>

      <label>Status</label>
      <select name="status">
        <option value="Pending" <?= $task->status == 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Completed" <?= $task->status == 'Completed' ? 'selected' : '' ?>>Completed</option>
      </select>

      <div class="btn-container">
        <button type="submit">💾 Simpan</button>
        <a href="<?= site_url('tasks') ?>">Batal</a>
      </div>
    </form>
  </div>
  </body>
  </html>
