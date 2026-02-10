<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <title>Edit Book</title>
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
            max-width: 600px;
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
        
        .form-wrapper {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .form-element {
            margin-bottom: 20px;
        }
        
        .form-control, select {
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        select option {
            background: #1a2a3a;
            color: #fff;
        }
        
        .btn-submit {
            background: #003d82;
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 61, 130, 0.3);
            cursor: pointer;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 61, 130, 0.5);
            color: white;
            background: #002952;
        }
        
        .form-element label {
            font-weight: 600;
            color: #fff;
            margin-bottom: 8px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="bi bi-pencil-square"></i> Edit Book</h1>
            <a href="index.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back</a>
        </header>
        
        <div class="form-wrapper">
            <?php
                if(isset($_GET["id"])){
                    $id = $_GET["id"];
                    include("connect.php");
                    $sql = "SELECT * FROM books WHERE id=$id";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_array($result);

                    ?>
                    <form action="process.php" method="POST">
                        <div class="form-element">
                            <label><i class="bi bi-book"></i> Book Title</label>
                            <input type="text" name="title" value="<?php echo htmlspecialchars($row["title"]); ?>" placeholder="Enter book title" required class="form-control">
                        </div>
                        <div class="form-element">
                            <label><i class="bi bi-person"></i> Author Name</label>
                            <input type="text" name="author" value="<?php echo htmlspecialchars($row["author"]);?>" placeholder="Enter author name" required class="form-control">
                        </div>
                        <div class="form-element">
                            <label><i class="bi bi-tag"></i> Book Type</label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Book Type</option>
                                <option value="Adventure" <?php if($row['type']=="Adventure"){echo "selected";} ?>>Adventure</option>
                                <option value="Technology" <?php if($row['type']=="Technology"){echo "selected";} ?>>Technology</option>
                                <option value="Education" <?php if($row['type']=="Education"){echo "selected";} ?>>Education</option>
                                <option value="Fantasy" <?php if($row['type']=="Fantasy"){echo "selected";} ?>>Fantasy</option>
                                <option value="Horror" <?php if($row['type']=="Horror"){echo "selected";} ?>>Horror</option>
                                <option value="Other" <?php if($row['type']=="Other"){echo "selected";} ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-element">
                            <label><i class="bi bi-file-text"></i> Description</label>
                            <input type="text" name="description" value="<?php echo htmlspecialchars($row["description"]); ?>" placeholder="Enter book description" required class="form-control">
                        </div>
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn-submit" name="edit" value="Edit Book"><i class="bi bi-check-circle"></i> Update Book</button>
                    </form>
                    <?php
                }
            ?>
        </div>
    </div>
</body>
</html>