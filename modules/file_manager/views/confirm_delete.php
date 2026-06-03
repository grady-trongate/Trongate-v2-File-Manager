<div class="container">
  <h1><?= out($headline) ?></h1>

  <p>Are you sure you want to permanently delete the following file?</p>

  <table class="table">
    <tr>
      <th style="width: 200px;">Document Name</th>
      <td><?= out($doc_name) ?></td>
    </tr>
    <tr>
      <th>File Name</th>
      <td><code><?= out($file_name) ?></code></td>
    </tr>
  </table>

  <div class="alert alert-danger">
    <strong>Warning:</strong> This action is irreversible.
    The file will be permanently removed from both the database
    and the server filesystem.
  </div>

  <?= form_open($form_location) ?>
    <div class="form-group">
      <button type="submit" class="btn btn-danger">
        <i class="fa-solid fa-trash"></i> Yes, Delete This File
      </button>
      <a href="<?= out($cancel_url) ?>" class="btn btn-default">
        Cancel
      </a>
    </div>
  <?= form_close() ?>
</div>
