<div class="container">
  <h1><?= out($headline) ?></h1>

  <table class="table">
    <tr>
      <th style="width: 200px;">Document Name</th>
      <td><?= out($doc_name) ?></td>
    </tr>
    <tr>
      <th>File Name</th>
      <td><code><?= out($file_name) ?></code></td>
    </tr>
    <tr>
      <th>File Size</th>
      <td><?= number_format($file_size) ?> bytes</td>
    </tr>
    <tr>
      <th>File Type</th>
      <td><?= out($file_type) ?></td>
    </tr>
  </table>

  <div class="form-group">
    <a href="<?= BASE_URL ?>file_manager/download/<?= $update_id ?>"
       class="btn btn-success">
      <i class="fa-solid fa-download"></i> Download File
    </a>
    <a href="<?= BASE_URL ?>file_manager/confirm_delete/<?= $update_id ?>"
       class="btn btn-danger">
      <i class="fa-solid fa-trash"></i> Delete
    </a>
    <a href="<?= out($back_url) ?>" class="btn btn-default">
      <i class="fa-solid fa-arrow-left"></i> Back
    </a>
  </div>
</div>
