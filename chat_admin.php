<?php 
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Live Chat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }

        .chat-card {
            max-width: 600px;
            margin: auto;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .chat-header {
            background:rgb(5, 99, 36);
            color: white;
            padding: 15px 15px;
            position: relative;
        }

        .chat-header .close-btn {
            position: absolute;
            right: 15px;
            top: 10px;
            color: white;
            font-size: 20px;
            text-decoration: none;
        }

        #chat-box {
            height: 400px;
            overflow-y: auto;
            padding: 15px;
            background: #f7f7f7;
        }

        .message {
            padding: 10px 15px;
            border-radius: 20px;
            margin-bottom: 10px;
            max-width: 75%;
        }

        .konsumen {
            background-color: #d1f5d3;
            align-self: flex-end;
            margin-left: auto;
            text-align: right;
        }

        .admin {
            background-color: #ffffff;
            align-self: flex-start;
            margin-right: auto;
        }

        .chat-footer {
            padding: 10px;
            background: #fff;
        }

        .tanggal-badge {
            text-align: center;
            margin: 15px 0;
        }


        @media (max-width: 767.98px) {
        .chat-card {
            width: 95%;
            max-width: 100%;
            border-radius: 10px;
        }

        #chat-box {
            height: 58vh;
            padding: 10px;
        }

        .chat-footer .input-group {
            flex-direction: row;         
            gap: 10px;                  
            align-items: center;
        }

        .chat-footer input.form-control {
            margin-bottom: 0;
            width: 60%;
            flex: 1 1 auto;             
        }

        .chat-footer button {
            flex: 0 0 auto;             
            white-space: nowrap;
        }
    }
    </style>
</head>
<body class="py-5">

<!--Kolom Pencarian Nama Konsumen-->
<div class="container mb-4" style="max-width: 600px;">
    <form id="select-konsumen-form" class="mb-3">
        <select name="id_konsumen" class="form-select" id="id_konsumen" required>
            <option value="">-- Pilih Konsumen --</option>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM tb_konsumen");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id_konsumen']}' data-nama='{$row['nama_lengkap']}'>{$row['nama_lengkap']}</option>";
            }
            ?>
        </select>
    </form>
</div>
<!--Batas Kolom Pencarian Nama Konsumen-->

<!--Nama Konsumen yang Dipilih-->
<div class="chat-card d-none" id="chat-container">
    <div class="chat-header">
        <strong id="chat-nama-konsumen">Konsumen</strong>
        <a href="dashboard.php" class="close-btn" onclick="document.querySelector('.chat-card').classList.add('d-none');">&times;</a>
    </div>
<!--Batas Nama Konsumen yang Dipilih-->

    <div id="chat-box" class="d-flex flex-column"></div>

<!--Form Chat Admin-->
    <form id="chat-form" class="chat-footer border-top">
        <input type="hidden" name="pengirim" value="admin">
        <input type="hidden" name="id_konsumen" id="admin_id_konsumen">
        <div class="input-group">
            <input type="text" name="pesan" class="form-control" placeholder="Balas pesan..." required>
            <button type="submit" class="btn btn-success">Kirim</button>
        </div>
    </form>
</div>
<!--Batas Form Chat Admin-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let chatInterval;

    function loadChat() {
        const id = $('#id_konsumen').val();
        if (id) {
            $.get("ambil_chat.php?id_konsumen=" + id, function(data) {
                $('#chat-box').html(data);
                $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
            });
        }
    }

    $('#id_konsumen').change(function () {
        const selected = $(this).find('option:selected');
        const id = selected.val();
        const nama = selected.data('nama');

        if (id) {
            $('#admin_id_konsumen').val(id);
            $('#chat-nama-konsumen').text(nama);
            $('#chat-container').removeClass('d-none');
            loadChat();
            clearInterval(chatInterval);
            chatInterval = setInterval(loadChat, 3000);
        } else {
            $('#chat-container').addClass('d-none');
            $('#chat-box').html('');
            clearInterval(chatInterval);
        }
    });

    $('#chat-form').submit(function(e) {
        e.preventDefault();
        $.post('simpan_chat.php', $(this).serialize(), function() {
            $('input[name=pesan]').val('');
            loadChat();
        });
    });
</script>
</body>
</html>
