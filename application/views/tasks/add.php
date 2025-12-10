<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✨ Tambah Tugas Baru</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fff8dc, #ffd54d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
        }

        .popup {
            animation: fadeIn 0.8s ease forwards;
        }

        h1 {
            text-align: center;
            color: #2f3b52;
            margin-bottom: 25px;
            font-size: 24px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }

        input[type="text"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
            margin-bottom: 15px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #e8e516ff;
            box-shadow: 0 0 5px rgba(85, 99, 222, 0.4);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        button {
            background-color: #5563DE;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover {
            background-color: #4350c6;
        }

        a {
            text-decoration: none;
            color: #5563DE;
            font-weight: 600;
            transition: 0.3s;
        }

        a:hover {
            color: #2f3b52;
        }
    </style>
    </head>
    <body>

    <div class="container popup">
        <h1>✨ Tambah Tugas Baru</h1>

        <form method="post" action="<?= site_url('tasks/add') ?>">
            <label>Judul:</label>
            <input type="text" name="title" required>

            <label>Deskripsi:</label>
            <textarea name="description"></textarea>

            <label>Kategori:</label>
            <select name="category">
                <option value="Kuliah">Kuliah</option>
                <option value="Kerja">Kerja</option>
                <option value="Pribadi">Pribadi</option>
            </select>

            <label>Deadline:</label>
            <input type="datetime-local" name="due_date">

            <label>Prioritas:</label>
            <select name="priority">
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
            </select>

            <div class="button-group">
                <button type="submit">💾 Simpan</button>
                <a href="<?= site_url('tasks') ?>">Batal</a>
            </div>
        </form>
    </div>

    </body>
    </html>
