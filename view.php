<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <title>Book Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #1a2a3a;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
            color: #fff;
        }
        
        .container {
            max-width: 800px;
        }
        
        header {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 30px 35px !important;
            margin: 0 0 30px 0 !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        header h1 {
            color: #fff;
            font-weight: 700;
            margin: 0;
        }
        
        .btn-back {
            background: #003d82;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 61, 130, 0.3);
            color: white;
        }
        
        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 61, 130, 0.5);
            color: white;
            background: #002952;
        }
        
        .book-details {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            padding: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .book-details h2 {
            color: #64b5f6;
            font-weight: 700;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
        }
        
        .book-details h2 i {
            margin-right: 10px;
            color: #64b5f6;
        }
        
        .book-details p {
            color: #ccc;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 15px;
            padding-left: 30px;
        }
        
        .book-details h2:first-child {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="bi bi-book-open"></i> Book Details</h1>
            <a href="index.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back</a>
        </header>
        <div class="book-details">
            <?php
                if(isset($_GET["id"])) {
                    $id = $_GET["id"];
                    include("connect.php");
                    $sql = "SELECT * FROM books WHERE id=$id";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_array($result);
                    ?>
                    <h2><i class="bi bi-bookmark"></i> Title</h2>
                    <p><?php echo htmlspecialchars($row["title"]); ?></p>
                    <h2><i class="bi bi-file-text"></i> Description</h2>
                    <p><?php echo htmlspecialchars($row["description"]); ?></p>
                    <h2><i class="bi bi-tag"></i> Type</h2>
                    <p>
                        <span class="badge" style="background: #003d82; color: white; font-size: 0.95rem; padding: 8px 15px; border-radius: 20px;">
                            <?php echo htmlspecialchars($row["type"]); ?>
                        </span>
                    </p>
                    <h2><i class="bi bi-person"></i> Author</h2>
                    <p><?php echo htmlspecialchars($row["author"]); ?></p>
                    <?php
                }
            ?>
        </div>
    </div>
</body>
</html>