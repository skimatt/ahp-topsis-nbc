<!DOCTYPE html>
<html>

<head>
  <title>Login - SPK Prioritas Topik Skripsi</title>
</head>

<body>
  <div style="margin: 100px auto; width: 300px; padding: 20px; border: 1px solid #ccc;">
    <h3>Login SPK Skripsi</h3>
    <?= $this->session->flashdata('message'); ?>
    <form action="<?= base_url('auth'); ?>" method="post">
      <div>
        <label>Username</label><br>
        <input type="text" name="username" required>
      </div>
      <br>
      <div>
        <label>Password</label><br>
        <input type="password" name="password" required>
      </div>
      <br>
      <button type="submit">Login</button>
    </form>
  </div>
</body>

</html>