<?php
$files = glob("*.*");
$audios = [];
$videos = [];
$others = [];

foreach($files as $file){
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if($ext == "mp3") $audios[] = $file;
    elseif($ext == "mp4") $videos[] = $file;
    else $others["txt"] = $file;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Media</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #1e1e2f;
      color: #fff;
      text-align: center;
      padding: 30px;
    }
    h1 { color: #ff6f61; }
    h2 { margin-top: 40px; color: #4caf50; }
    .file {
      margin: 15px auto;
      padding: 20px;
      max-width: 500px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .audio { background: #ff6f61; }
    .video { background: #4caf50; }
    .other { background: #2196f3; }
    .file:hover { transform: scale(1.05); box-shadow: 0 6px 12px rgba(0,0,0,0.5); }
    audio, video { width: 100%; margin-top: 10px; border-radius: 8px; }
    a { text-decoration: none; color: #fff; font-weight: bold; }
    a:hover { color: #ffeb3b; }
  </style>
</head>
<body>
  <h1>My Media Library</h1>

  <?php if(!empty($audios)): ?>
    <h2>Audio</h2>
    <?php foreach($audios as $file): ?>
      <div class="file audio">
        <strong><?php echo $file; ?></strong><br>
        <audio controls>
          <source src="<?php echo rawurlencode($file); ?>" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if(!empty($videos)): ?>
    <h2>Videos</h2>
    <?php foreach($videos as $file): ?>
      <div class="file video">
        <strong><?php echo $file; ?></strong><br>
        <video controls>
          <source src="<?php echo rawurlencode($file); ?>" type="video/mp4">
          Your browser does not support video.
        </video>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if(!empty($others)): ?>
    <h2>Other Files</h2>
    <?php foreach($others as $file): ?>
      <div class="file other">
        <strong><?php echo $file; ?></strong><br>
        <a href="<?php echo rawurlencode($file); ?>" download>Download</a>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
