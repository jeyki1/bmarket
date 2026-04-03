<?php
include "components/core.php";

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $link->query("DELETE FROM products WHERE id = '$id'");
    header("Location: admin.php");
}

if (isset($_POST['add'])) {
    $name      = $_POST['name'];
    $price     = $_POST['price'];
    $bpm       = $_POST['bpm'];
    $beat_key  = $_POST['beat_key'];
    $artist_id = $_POST['artist_id'];
    $type_id   = $_POST['type_id'];

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/images/" . $image);
    }

    $audio = '';
    if (!empty($_FILES['audio']['name'])) {
        $audio = $_FILES['audio']['name'];
        move_uploaded_file($_FILES['audio']['tmp_name'], "uploads/audio/" . $audio);
    }

    $link->query("INSERT INTO products (name, price, bpm, beat_key, image, audio, artist_id, type_id)
        VALUES ('$name','$price','$bpm','$beat_key','$image','$audio','$artist_id','$type_id')");
    header("Location: admin.php");
}

if (isset($_POST['update'])) {
    $id        = $_POST['id'];
    $name      = $_POST['name'];
    $price     = $_POST['price'];
    $bpm       = $_POST['bpm'];
    $beat_key  = $_POST['beat_key'];
    $artist_id = $_POST['artist_id'];
    $type_id   = $_POST['type_id'];

    $cur   = $link->query("SELECT image, audio FROM products WHERE id = '$id'")->fetch_assoc();
    $image = $cur['image'];
    $audio = $cur['audio'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/images/" . $image);
    }

    if (!empty($_FILES['audio']['name'])) {
        $audio = $_FILES['audio']['name'];
        move_uploaded_file($_FILES['audio']['tmp_name'], "uploads/audio/" . $audio);
    }

    $link->query("UPDATE products SET name='$name', price='$price', bpm='$bpm', beat_key='$beat_key',
        image='$image', audio='$audio', artist_id='$artist_id', type_id='$type_id' WHERE id='$id'");
    header("Location: admin.php");
}

$products     = $link->query("SELECT products.*, artists.artist, types.type FROM products
    LEFT JOIN artists ON products.artist_id = artists.id
    LEFT JOIN types ON products.type_id = types.id");
$artists_list = $link->query("SELECT * FROM artists")->fetch_all(MYSQLI_ASSOC);
$types_list   = $link->query("SELECT * FROM types")->fetch_all(MYSQLI_ASSOC);
$contacts     = $link->query("SELECT * FROM contact");

include "components/header.php";
?>

<main class="cont">
    <h2 style="margin: 30px 0 20px;">Admin Panel</h2>
    <div class="license-cont">
        <div class="license-card">

    <h3 style="margin-bottom: 10px;">Add New Beat</h3>
    <form method="POST" enctype="multipart/form-data" style="margin-bottom:30px;display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
        <input type="text" name="name" placeholder="Beat name" required>
        <input type="number" name="price" step="0.01" placeholder="Price ($)" required>
        <input type="number" name="bpm" placeholder="BPM" style="width:90px;">
        <input type="text" name="beat_key" placeholder="Key (e.g. Am)" style="width:100px;">

        <select name="artist_id" style="height:36px;background:#333;color:white;border:1px solid #555;border-radius:4px;padding:0 8px;">
            <option value="0">— Artist —</option>
            <?php foreach ($artists_list as $a): ?>
                <option value="<?= $a['id'] ?>"><?= $a['artist'] ?></option>
            <?php endforeach; ?>
        </select>

        <select name="type_id" style="height:36px;background:#333;color:white;border:1px solid #555;border-radius:4px;padding:0 8px;">
            <option value="0">— Type —</option>
            <?php foreach ($types_list as $t): ?>
                <option value="<?= $t['id'] ?>"><?= $t['type'] ?></option>
            <?php endforeach; ?>
        </select>

        <label style="color:#aaa;font-size:12px;">Cover:<br>
            <input type="file" name="image" accept="image/*">
        </label>
        <label style="color:#aaa;font-size:12px;">Audio:<br>
            <input type="file" name="audio" accept="audio/*">
        </label>

        <button class="but-oth" type="submit" name="add">Add Beat</button>
    </form>
    </div>
</div>
<div class="license-cont">
    <div class="license-card">
    <h3 >Manage Beats</h3>
        <?php while ($prod = $products->fetch_assoc()): ?>
        <form method="POST" enctype="multipart/form-data" class="form-group">
            <input type="hidden" name="id" value="<?= $prod['id'] ?>">
            <div><input type="text" name="name" value="<?= $prod['name'] ?>" required></div>
            <div><input type="number" step="0.01" name="price" value="<?= $prod['price'] ?>"></div>
            <div><input type="number" name="bpm" value="<?= $prod['bpm'] ?>"></div>
            <div><input type="text" name="beat_key" value="<?= $prod['beat_key'] ?>"></div>
            <div>
                <select name="artist_id">
                    <option value="0">—</option>
                    <?php foreach ($artists_list as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= $a['id'] == $prod['artist_id'] ? 'selected' : '' ?>>
                            <?= $a['artist'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <select name="type_id">
                    <option value="0">—</option>
                    <?php foreach ($types_list as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $t['id'] == $prod['type_id'] ? 'selected' : '' ?>>
                            <?= $t['type'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="center">
                <?php if (!empty($prod['image'])): ?>
                    <img src="uploads/images/<?= $prod['image'] ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;margin-bottom:5px;display:block;">
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="center">
                <?php if (!empty($prod['audio'])): ?>
                    <audio controls style="width:100%;margin-bottom:5px;">
                        <source src="uploads/audio/<?= $prod['audio'] ?>">
                    </audio>
                <?php endif; ?>
                <input type="file" name="audio" accept="audio/*">
            </div>
            <div class="actions">
                <button class="but-oth" name="update">Save</button>
                <button class="but-oth" name="delete" class="delete" onclick="return confirm('Delete?')">Delete</button>
            </div>
        </form>
        <?php endwhile; ?>
    </div>
    </div>
</div>


    <div class="license-cont">
        <div class="license-card">

    <h3>User Messages</h3>
    <?php while ($msg = $contacts->fetch_assoc()): ?>
        <div style="background:#333;padding:10px;margin-bottom:5px;border-radius:5px;">
            <strong><?= $msg['name'] ?></strong> (<?= $msg['email'] ?>):<br>
            <?= $msg['message'] ?>
        </div>
    <?php endwhile; ?>
    </div>
</div>
</main>