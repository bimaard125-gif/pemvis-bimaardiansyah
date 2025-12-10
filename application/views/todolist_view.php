<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>To-Do List</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #fff8dc, #fff0b3, #ffe380);
      margin: 0;
      padding: 0;
      min-height: 100vh;
      color: #333;
    }

    header {
      background: linear-gradient(135deg, #f6c500, #ffb800);
      padding: 25px 40px;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    header h1 {
      font-size: 28px;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    header h1::before {
      content: "📝";
      font-size: 30px;
    }

    .add-btn {
      background: #fff;
      color: #f6c500;
      font-weight: 600;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(255,255,255,0.4);
    }

    .add-btn:hover {
      background: #fffae5;
      transform: translateY(-2px);
    }

    main {
      max-width: 800px;
      margin: 40px auto;
      padding: 0 20px;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      background: #ffffffb8;
      padding: 15px 20px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      backdrop-filter: blur(8px);
    }

    form input, form select {
      flex: 1;
      min-width: 150px;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background: #fffdf6;
    }

    form button {
      background: linear-gradient(135deg, #f6c500, #ffb800);
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    form button:hover {
      background: #ffd43b;
      transform: translateY(-2px);
    }

    .task {
      background: #ffffff;
      border-radius: 15px;
      padding: 18px 22px;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
    }

    .task:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }

    .task.done {
    background: #ffffff; 
    color: #333;
  }

    .task strong {
      font-size: 18px;
      display: block;
      margin-bottom: 5px;
      color: #333;
    }

    .task p {
      margin: 5px 0;
      font-size: 14px;
      line-height: 1.4;
    }

    .task-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }

    .check-btn {
      font-size: 20px;
      font-weight: bold;
      color: #ecf0dfff;
      cursor: pointer;
      padding: 4px 8px;
      border-radius: 8px;
      transition: 0.2s ease;
    }

    .check-btn:hover {
      background: #d4f8d4;
    }


    .check-btn.done {
      color: #4e5b50ff;
      cursor: default;
      background: #7dc624ff;
    }


    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      color: #fff;
      margin-right: 8px;
    }
    .kuliah { background: #007bff; }
    .kerja { background: #28a745; }
    .pribadi { background: #e83e8c; }

    .priority-high { background: #dc3545; }
    .priority-medium { background: #ffc107; color: #333; }
    .priority-low { background: #17a2b8; }

    .task a {
      text-decoration: none;
      color: #f6c500;
      font-weight: 600;
      margin-right: 10px;
      transition: color 0.2s ease;
    }

    .task a:hover {
      color: #ffb300;
    }


    footer {
      text-align: center;
      padding: 30px;
      font-size: 13px;
      color: #777;
    }
  </style>
  </head>
  <body>

  <header>
    <h1>My To-Do List</h1>
    <a href="<?= site_url('tasks/add') ?>" class="add-btn">+ Tambah Tugas</a>
  </header>

  <main>
    <form method="get" action="">
      <input type="text" name="q" placeholder="Cari tugas..." />
      <select name="category">
        <option value="">Semua Kategori</option>
        <option value="Kuliah">Kuliah</option>
        <option value="Kerja">Kerja</option>
        <option value="Pribadi">Pribadi</option>
      </select>
      <button type="submit">Cari</button>
    </form>

    <?php foreach($tasks as $task): ?>
    <div class="task <?= $task->status == 'Completed' ? 'done' : '' ?>">

    <div class="task-header">
      <strong><?= $task->title ?></strong>

      <?php if ($task->status != 'Completed'): ?>
        <span class="check-btn" onclick="confirmDone('<?= site_url('tasks/mark_done/'.$task->id) ?>')">✔</span>
      <?php else: ?>
        <span class="check-btn done">✔</span>
      <?php endif; ?>
    </div>


        <p>
          <?php if ($task->category == 'Kuliah'): ?>
            <span class="badge kuliah"><?= $task->category ?></span>
          <?php elseif ($task->category == 'Kerja'): ?>
            <span class="badge kerja"><?= $task->category ?></span>
          <?php else: ?>
            <span class="badge pribadi"><?= $task->category ?></span>
          <?php endif; ?>

          <?php if ($task->priority == 'High'): ?>
            <span class="badge priority-high"><?= $task->priority ?></span>
          <?php elseif ($task->priority == 'Medium'): ?>
            <span class="badge priority-medium"><?= $task->priority ?></span>
          <?php else: ?>
            <span class="badge priority-low"><?= $task->priority ?></span>
          <?php endif; ?>
        </p>

        <p><?= $task->description ?></p>
        <p>🕒 Deadline: <?= date('d M Y, H:i', strtotime($task->due_date)) ?></p>

        <div>
          <a href="#" onclick="confirmDone('<?= site_url('tasks/mark_done/'.$task->id) ?>')">✔ Selesai</a>
          <a href="<?= site_url('tasks/edit/'.$task->id) ?>">✏️ Edit</a> |
          <a href="#" onclick="confirmDelete('<?= site_url('tasks/delete/'.$task->id) ?>')">🗑 Hapus</a>

        </div>
      </div>
    <?php endforeach; ?>
  </main>

    <footer>
    © <?= date('Y') ?> To-Do List | Tetap semangat dan produktif.
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function confirmDone(url) {
      Swal.fire({
        title: "Tandai selesai?",
        text: "Apakah kamu yakin tugas ini sudah benar-benar selesai?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, selesai",
        cancelButtonText: "Batal",
        confirmButtonColor: "#f6c500",
        cancelButtonColor: "#888",
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    }

    function confirmDelete(url) {
      Swal.fire({
        title: "Hapus tugas?",
        text: "Tugas yang dihapus tidak bisa dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, hapus",
        cancelButtonText: "Batal",
        confirmButtonColor: "#d33",
        cancelButtonColor: "#888",
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    }
</script>
</body>
</html>
