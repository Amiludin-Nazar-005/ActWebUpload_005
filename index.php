<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Upload</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            background: linear-gradient(135deg,#0f172a,#1e293b,#334155);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .container{
            width:100%;
            max-width:1000px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:25px;
            padding:35px;
            box-shadow:0 10px 40px rgba(0,0,0,0.4);
            color:white;
        }

        .title{
            text-align:center;
            margin-bottom:30px;
        }

        .title h1{
            font-size:38px;
            font-weight:600;
            margin-bottom:10px;
        }

        .title p{
            color:#cbd5e1;
            font-size:15px;
        }

        .upload-box{
            background:rgba(255,255,255,0.05);
            border:2px dashed rgba(255,255,255,0.2);
            padding:30px;
            border-radius:20px;
            text-align:center;
            margin-bottom:30px;
        }

        input[type=file]{
            margin-bottom:20px;
            color:white;
        }

        .btn-upload{
            background:linear-gradient(135deg,#3b82f6,#6366f1);
            border:none;
            padding:12px 28px;
            color:white;
            border-radius:12px;
            cursor:pointer;
            font-size:15px;
            transition:0.3s;
            font-weight:500;
        }

        .btn-upload:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(59,130,246,0.4);
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:15px;
        }

        th{
            background:rgba(255,255,255,0.12);
            padding:16px;
            font-weight:500;
        }

        td{
            padding:18px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.08);
        }

        tr:hover{
            background:rgba(255,255,255,0.04);
            transition:0.3s;
        }

        img{
            width:120px;
            height:90px;
            object-fit:cover;
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }

        .no-preview{
            color:#94a3b8;
            font-size:14px;
        }

        .actions{
            display:flex;
            justify-content:center;
            gap:10px;
        }

        .btn{
            padding:10px 18px;
            border-radius:10px;
            text-decoration:none;
            color:white;
            font-size:14px;
            transition:0.3s;
            font-weight:500;
        }

        .download{
            background:linear-gradient(135deg,#10b981,#059669);
        }

        .download:hover{
            transform:scale(1.05);
        }

        .delete{
            background:linear-gradient(135deg,#ef4444,#dc2626);
        }

        .delete:hover{
            transform:scale(1.05);
        }

        .empty{
            text-align:center;
            padding:40px;
            color:#cbd5e1;
        }

        @media(max-width:768px){

            table{
                font-size:12px;
            }

            img{
                width:80px;
                height:60px;
            }

            .actions{
                flex-direction:column;
            }

            .title h1{
                font-size:28px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <div class="title">
        <h1>☁ Web Upload</h1>
        <p>Upload, preview, download, and manage your files easily</p>
    </div>

    <div class="upload-box">

        <form action="upload.php" method="post" enctype="multipart/form-data">

            <input type="file" name="fileToUpload" required>

            <br>

            <button type="submit" class="btn-upload">
                Upload File
            </button>

        </form>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Preview</th>
            <th>File Name</th>
            <th>Action</th>
        </tr>

        <?php

        $folder = "uploads/";

        $files = array_diff(scandir($folder), array('.', '..'));

        if(count($files) > 0){

            $no = 1;

            foreach($files as $file){

                $path = $folder . $file;

                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                echo "<tr>";

                echo "<td>$no</td>";

                echo "<td>";

                if(in_array($ext,['jpg','jpeg','png','gif','webp'])){

                    echo "<img src='$path'>";
                }
                else{

                    echo "<span class='no-preview'>No Preview</span>";
                }

                echo "</td>";

                echo "<td>$file</td>";

                echo "<td>

                        <div class='actions'>

                            <a class='btn download'
                            href='download.php?file=$file'>
                            Download
                            </a>

                            <a class='btn delete'
                            href='delete.php?file=$file'>
                            Delete
                            </a>

                        </div>

                    </td>";

                echo "</tr>";

                $no++;
            }

        } else {

            echo "
            <tr>
                <td colspan='4' class='empty'>
                    Belum ada file yang diupload
                </td>
            </tr>
            ";
        }

        ?>

    </table>

</div>

</body>
</html>